<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('connection/connect.php');

$reference = $_GET['reference'] ?? null;

if (!$reference) {
    header("Location: checkout.php?error=" . urlencode("No secure verification transaction reference token supplied."));
    exit;
}

/* VERIFY PAYMENT INTEGRITY SECURELY VIA PAYSTACK API */
$curl = curl_init();

curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.paystack.co/transaction/verify/" . rawurlencode($reference),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer sk_test_3a62c204ee866c5dc449a6096d5cf964a269d6d8"
    ],
]);

$response = curl_exec($curl);
curl_close($curl);

$result = json_decode($response, true);

if (!$result['status'] || $result['data']['status'] !== 'success') {
    header("Location: checkout.php?error=" . urlencode("Gateway authorization authentication signature validation failed."));
    exit;
}

/* HARVEST LOCAL CACHED SECURITY SESSIONS */
$data = $_SESSION['checkout_data'] ?? null;
$session_id = $_SESSION['cart_id'] ?? null;

if (!$data || !$session_id) {
    header("Location: checkout.php?error=" . urlencode("Transaction verification window timed out or session expired."));
    exit;
}

/* GRAB SYSTEM USER PROCESSING LOGS FROM CART SCHEMA */
$stmt = $db->prepare("
    SELECT c.*, b.name, b.price
    FROM cart c
    JOIN books b ON c.book_id = b.id
    WHERE c.session_id = ?
");

$stmt->bind_param("s", $session_id);
$stmt->execute();
$cart = $stmt->get_result();

if ($cart->num_rows < 1) {
    header("Location: checkout.php?error=" . urlencode("No outstanding item profiles located inside execution queue limits."));
    exit;
}

/* DEPLOY DATA AGGREGATION COLLECTION ARRAYS */
$book_ids = [];
$quantities = [];
$prices = [];
$total = 0;

while ($row = $cart->fetch_assoc()) {
    $book_ids[]   = $row['book_id'];
    $quantities[] = $row['quantity'];
    $prices[]     = $row['price'];

    // Dynamically calculate individual lines to compute aggregate totals safely
    $line_total   = $row['price'] * $row['quantity'];
    $total       += $line_total;
}

/* CONVERT MULTIPLE ARRAY NODES TO STRING CHARACTER STRINGS FOR RECORD INJECTION */
$book_ids_str   = implode(",", $book_ids);
$quantities_str = implode(",", $quantities);
$prices_str     = implode(",", $prices);
$gateway_name   = "Paystack";

/* COMMIT COMPLETED AND TRANSACTIONALLY CLEAR ORDER RECORD TO DATA STORAGE SCHEMA */
$order = $db->prepare("
    INSERT INTO orders
    (session_id, fullname, email, phone, book_id, quantity, price, total, payment_reference, payment_method, payment_status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'success')
");

// FIX: Matched exactly 10 parameters to 10 types ("ssssssssss") matching the 10 placeholders (?)
$order->bind_param(
    "ssssssssss",
    $session_id,
    $data['fullname'],
    $data['email'],
    $data['phone'],
    $book_ids_str,
    $quantities_str,
    $prices_str,
    $total,
    $reference,
    $gateway_name
);

$order->execute();

/* EXPUNGE ALREADY PURCHASED LOGS FROM USER TRANSIENT CART INDEX */
$clear = $db->prepare("DELETE FROM cart WHERE session_id = ?");
$clear->bind_param("s", $session_id);
$clear->execute();

/* FLUSH CHECKOUT DATA */
unset($_SESSION['checkout_data']);

/* REDIRECT DIRECTLY TO THE UNLOCKED BOOK DETAILS PAGE */
$redirect_id = !empty($book_ids) ? base64_encode($book_ids[0]) : '';

header("Location: book-details?id=" . $redirect_id . "&success=" . urlencode("Payment verified successfully! Your instant download access is now unlocked below."));
exit;
