<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('connection/connect.php');

error_reporting(E_ALL);
ini_set('display_errors', 1);

/* Ensure cart session identity */
if (!isset($_SESSION['cart_id'])) {
    $_SESSION['cart_id'] = session_id();
}

$session_id = $_SESSION['cart_id'];

/* Only allow standard secure POST submission paths */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: checkout.php");
    exit;
}

/* SAFE INPUT PARSING */
$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');

/* VALIDATION REGIMEN */
if (empty($fullname) || empty($email) || empty($phone)) {
    header("Location: checkout.php?error=" . urlencode("All registration fields are required to process instant download keys."));
    exit;
}

/* GET CART TOTAL (Using a join fallback check or standard aggregate calculation) */
$stmt = $db->prepare("
    SELECT SUM(b.price * c.quantity) AS grand_total
    FROM cart c
    JOIN books b ON c.book_id = b.id
    WHERE c.session_id = ?
");

$stmt->bind_param("s", $session_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

$grand_total = (float) ($result['grand_total'] ?? 0);

if ($grand_total <= 0) {
    header("Location: checkout.php?error=" . urlencode("Your operational checkout queue is currently empty."));
    exit;
}

/* PAYSTACK AMOUNT PARAMETER SETUP (Converted cleanly to Kobo) */
$amount = $grand_total * 100;

/* STORE UNBIASED SESSION LOGISTICS FOR DOWNSTREAM VERIFICATION STEP */
$_SESSION['checkout_data'] = [
    'fullname' => $fullname,
    'email'    => $email,
    'phone'    => $phone,
    'amount'   => $amount
];

/* GENERATE TRANSACTI0N REFERENCE LOG */
$reference = 'MKEDG_' . time() . rand(1000, 9999);
$_SESSION['reference'] = $reference;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connecting to Secure Gateway Router...</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=400;600;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #020617;
            color: #ffffff;
        }

        .card-glass {
            background: rgba(30, 41, 59, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(8px);
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-screen">

    <div class="text-center card-glass p-8 rounded-2xl max-w-sm mx-auto shadow-2xl border border-white/5">
        <div class="w-12 h-12 border-4 border-blue-500 border-t-transparent rounded-full animate-spin mx-auto mb-4"></div>
        <h3 class="text-base font-bold text-white tracking-tight">Initializing Checkout...</h3>
        <p class="text-xs text-gray-400 mt-1 highway-leading">
            Please wait while we establish your immediate access pipeline to the payment module.
        </p>
    </div>

    <script src="https://js.paystack.co/v1/inline.js"></script>
    <script>
        function payWithPaystack() {
            let handler = PaystackPop.setup({
                key: "pk_test_b4420607ea19baf0380926bc03821a89221fa269",
                email: "<?= addslashes($email) ?>",
                amount: <?= $amount ?>,
                currency: "NGN",
                ref: "<?= addslashes($reference) ?>",

                callback: function(response) {
                    // Add the missing .php extension to the redirection string
                    window.location.href = "verify-payment?reference=" + encodeURIComponent(response.reference);
                },

                onClose: function() {
                    window.location.href = "checkout.php?error=" + encodeURIComponent("Payment procedure aborted by customer action.");
                }
            });

            handler.openIframe();
        }

        // Instantly evaluate processing window conditions on ready trigger
        window.onload = payWithPaystack;
    </script>

</body>

</html>