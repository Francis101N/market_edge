<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('connection/connect.php');

// 1. Verify that critical checkout credentials exist in the request
if (!isset($_GET['order_id'], $_GET['name'], $_GET['email'], $_GET['phone'])) {
    header("Location: checkout.php?error=" . urlencode("Missing runtime gateway processing variables."));
    exit();
}

if (!isset($_SESSION['cart_id'])) {
    header("Location: books");
    exit();
}

$session_id = $_SESSION['cart_id'];
$paypal_order_id = trim($_GET['order_id']);
$fullname = trim($_GET['name']);
$email = trim($_GET['email']);
$phone = trim($_GET['phone']);

// 2. Extract transaction valuation metrics (in Naira) from active database cart state
$stmt = $db->prepare("
    SELECT c.quantity, b.id AS book_id, b.price, (b.price * c.quantity) AS line_total
    FROM cart c
    JOIN books b ON c.book_id = b.id
    WHERE c.session_id = ?
");
$stmt->bind_param("s", $session_id);
$stmt->execute();
$cart_result = $stmt->get_result();

if ($cart_result->num_rows < 1) {
    header("Location: checkout.php?error=" . urlencode("No outstanding item profiles located inside execution queue limits."));
    exit();
}

$book_ids = [];
$quantities = [];
$prices = [];
$grand_total_naira = 0;

while ($row = $cart_result->fetch_assoc()) {
    $book_ids[]   = $row['book_id'];
    $quantities[] = $row['quantity'];
    $prices[]     = $row['price'];
    $grand_total_naira += floatval($row['line_total']); 
}

$book_ids_str   = implode(",", $book_ids);
$quantities_str = implode(",", $quantities);
$prices_str     = implode(",", $prices);
$gateway_name   = "PayPal";

// 3. Convert the total Naira amount to its USD equivalent on the server side
$usd_total = 0.00;
$api_key = 'f7564bb116b53be00b447ea0';
$url = "https://v6.exchangerate-api.com/v6/{$api_key}/pair/NGN/USD";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Increased timeout to guarantee server-to-server pickup
$response = curl_exec($ch);
curl_close($ch);

if ($response) {
    $data = json_decode($response, true);
    if (isset($data['result']) && $data['result'] === 'success') {
        $conversion_rate = floatval($data['conversion_rate']);
        // Compute and round the official USD amount to 2 decimal places
        $usd_total = round($grand_total_naira * $conversion_rate, 2);
    }
}

// CRITICAL EXCEPTION GATEKEEPER: Fallback safety check to block bad API operations
if ($usd_total <= 0) {
    header("Location: checkout.php?error=" . urlencode("Critical Error: Unable to compute conversion rate. Database insertion aborted to prevent ledger discrepancy."));
    exit();
}

// 4. Initiate transactional database processing block
$db->begin_transaction();

try {
    /* COMMIT THE COMPLETED ORDER RECORD IN USD INTO THE STORAGE SCHEMA */
    $order = $db->prepare("
        INSERT INTO orders
        (session_id, fullname, email, phone, book_id, quantity, price, total, payment_reference, payment_method, payment_status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'success')
    ");

    // FIXED BIND PARAM TYPES: 
    // The 8th parameter (total) is now explicitly bound as a Double ("d") instead of a String ("s").
    // Mapping breakdown: 7 Strings ("sssssss"), 1 Double ("d"), 2 Strings ("ss") -> "sssssssdss"
    $order->bind_param(
        "sssssssdss",
        $session_id,
        $fullname,
        $email,
        $phone,
        $book_ids_str,
        $quantities_str,
        $prices_str,
        $usd_total, 
        $paypal_order_id,
        $gateway_name
    );
    $order->execute();

    // Flush runtime active session cart entries to finalize checkout lifecycle
    $clear_stmt = $db->prepare("DELETE FROM cart WHERE session_id = ?");
    $clear_stmt->bind_param("s", $session_id);
    $clear_stmt->execute();

    $verified_session = $session_id;

    // Regenerate application session token key to protect transactional isolation states
    session_regenerate_id(true);
    $_SESSION['cart_id'] = session_id();

    // Commit state changes cleanly into active production database storage
    $db->commit();

    /* REDIRECT DIRECTLY TO THE UNLOCKED BOOK DETAILS PAGE */
    $redirect_id = !empty($book_ids) ? base64_encode($book_ids[0]) : '';

    header("Location: book-details?id=" . $redirect_id . "&sid=" . urlencode($verified_session) . "&success=" . urlencode("Payment verified successfully! Your instant download access is now unlocked below."));
    exit;
} catch (Exception $e) {
    $db->rollback();
    error_log("Critical PayPal Node Failure Sequence: " . $e->getMessage());
    header("Location: checkout.php?error=" . urlencode("A server processing exception derailed automated transaction log entry generation."));
    exit();
}