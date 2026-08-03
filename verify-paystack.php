<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('connection/connect.php');

// 1. Structural Guard: Ensure all essential parameters are present
if (!isset($_GET['reference']) || !isset($_GET['sys_id'])) {
    die("Error: Invalid transaction token parameters.");
}

$reference = trim($_GET['reference']);
$system_id = base64_decode($_GET['sys_id']);

// Determine the email attached to this verification run
$buyer_email = isset($_SESSION['user_email']) ? $_SESSION['user_email'] : 'guest_checkout@marketedge.com';

// 2. Paystack API Server-Side Verification Routine via cURL
$curl = curl_init();
curl_setopt_array($curl, array(
    CURLOPT_URL => "https://api.paystack.co/transaction/verify/" . rawurlencode($reference),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => "",
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => "GET",
    CURLOPT_HTTPHEADER => array(
        // Replace with your actual live secret key when deploying to production
        "Authorization: Bearer sk_test_3a62c204ee866c5dc449a6096d5cf964a269d6d8",
        "Cache-Control: no-cache",
    ),
));

$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

if ($err) {
    die("Paystack API connection failure. Error details: " . $err);
}

$tranx = json_decode($response, true);

// 3. Status Evaluation Gatekeeper
if (!$tranx['status']) {
    die("Transaction validation failed: " . htmlspecialchars($tranx['message']));
}

if ('success' === $tranx['data']['status']) {

    // Extract values returned from the gateway payment record
    $paystack_system_id = isset($tranx['data']['metadata']['system_id']) ? $tranx['data']['metadata']['system_id'] : null;
    $amount_paid_kobo = $tranx['data']['amount']; // Value in kobo
    $payer_email = $tranx['data']['customer']['email'];
    $currency = isset($tranx['data']['currency']) ? $tranx['data']['currency'] : 'NGN';

    // Cross-verify system context to ensure integrity against payload tampering
    if ($paystack_system_id != $system_id) {
        die("Security Alert: System identifier verification mismatch.");
    }

    // 4. Check if this reference transaction has already been logged (Corrected to your table: system_payments)
    $checkDuplicate = $db->prepare("SELECT transaction_id FROM system_payments WHERE transaction_id = ? LIMIT 1");
    $checkDuplicate->bind_param("s", $reference);
    $checkDuplicate->execute();
    $duplicateResult = $checkDuplicate->get_result();

    if ($duplicateResult->num_rows > 0) {
        $checkDuplicate->close();
        // Item is already logged, forward straight to download interface safely
        header("Location: system-details.php?id=" . base64_encode($system_id));
        exit();
    }
    $checkDuplicate->close();

    // 5. Database Commit Step: Log the successful purchase record into system_payments
    $payment_status = "COMPLETED";
    $payment_method = "Paystack";
    $amount_converted = $amount_paid_kobo / 100; // Convert back from kobo to regular units

    // Aligned strictly with fields: transaction_id, system_id, payer_email, amount, currency, payment_method, payment_status
    $insertStmt = $db->prepare("
        INSERT INTO system_payments (transaction_id, system_id, payer_email, amount, currency, payment_method, payment_status) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    // Types: s = string, i = integer, d = double/decimal
    $insertStmt->bind_param("sisdsss", $reference, $system_id, $payer_email, $amount_converted, $currency, $payment_method, $payment_status);

    if ($insertStmt->execute()) {
        $insertStmt->close();

        // Dynamic User Synchronization: Align session if guest entered an email
        if (!isset($_SESSION['user_email'])) {
            $_SESSION['user_email'] = $payer_email;
        }

        // Redirect directly back to the item details screen with ownership cleared
        header("Location: system-details.php?id=" . base64_encode($system_id));
        exit();
    } else {
        die("Database Engine Failure: Execution failed while writing payment distribution tracking ledger record.");
    }
} else {
    die("Transaction execution failed or remains uncompleted by vendor network.");
}
