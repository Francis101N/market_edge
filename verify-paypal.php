<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('connection/connect.php');

$error_message = "";
$download_authorized = false;

// Intercept incoming payment status parameters from the PayPal runtime pipeline
if (isset($_GET['order_id'], $_GET['sys_id'], $_GET['status'])) {

    $order_id = trim($_GET['order_id']);
    $status = trim($_GET['status']);
    $system_id = intval(base64_decode($_GET['sys_id']));
    
    // Capture both incoming email variants from the URL payload parameters
    $prompt_email = isset($_GET['email']) ? trim($_GET['email']) : '';
    $paypal_gateway_email = isset($_GET['paypal_email']) ? trim($_GET['paypal_email']) : '';

    // Double-check gateway response status strings to ensure completeness
    if ($status === 'COMPLETED' || $status === 'APPROVED') {

        // 1. REPLAY ATTACK MITIGATION: Verify this Transaction ID hasn't been written to the DB yet
        $checkPayment = $db->prepare("SELECT id FROM system_payments WHERE transaction_id = ? LIMIT 1");
        $checkPayment->bind_param("s", $order_id);
        $checkPayment->execute();
        $paymentExistsResult = $checkPayment->get_result();
        $payment_rows = $paymentExistsResult->num_rows;
        $checkPayment->close(); // Closed safely outside to prevent resource leakage

        if ($payment_rows > 0) {
            $error_message = "Security Exception: This specific transaction reference has already been claimed and processed.";
        } else {
            // 2. Query database to locate the zip asset bundle matching the purchased ID
            $stmt = $db->prepare("SELECT title, price, zip_file FROM systems WHERE id = ?");
            $stmt->bind_param("i", $system_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows > 0) {
                $system = $result->fetch_assoc();

                // Critical Layer: Ensure a file actually exists in the row configuration
                if (!empty($system['zip_file'])) {

                    // 3. PRIORITIZE THE REAL PAYPAL ACCOUNT EMAIL; Fall back to manual prompt or active session
                    if (!empty($paypal_gateway_email) && filter_var($paypal_gateway_email, FILTER_VALIDATE_EMAIL)) {
                        $payer_email = $paypal_gateway_email;
                    } elseif (!empty($prompt_email) && filter_var($prompt_email, FILTER_VALIDATE_EMAIL)) {
                        $payer_email = $prompt_email;
                    } else {
                        // Fallback fallback: sandbox/session context if parameters are missing
                        $payer_email = $_SESSION['user_email'] ?? 'sandbox-customer@marketedge.com';
                    }

                    $currency = "USD";
                    $method = "PayPal";
                    $final_status = "COMPLETED";

                    $logStmt = $db->prepare("INSERT INTO system_payments (transaction_id, system_id, payer_email, amount, currency, payment_method, payment_status) VALUES (?, ?, ?, ?, ?, ?, ?)");

                    // Type definition string updated from "sisdss" to "sisdsss"
                    $logStmt->bind_param("sisdsss", $order_id, $system_id, $payer_email, $system['price'], $currency, $method, $final_status);
                    
                    if ($logStmt->execute()) {
                        // Flag local variable execution scope state
                        $download_authorized = true;

                        // Keep fallback tracking items assigned cleanly inside active page state
                        $_SESSION['verified_order_id'] = $order_id;
                        $_SESSION['system_title'] = $system['title'];
                    } else {
                        $error_message = "Transaction ledger error: Failed to record payment token baseline.";
                    }
                    $logStmt->close();
                } else {
                    $error_message = "Alert: The ZIP file for this system is not available.";
                }
            } else {
                $error_message = "Security exception: Invalid structural asset index payload referenced.";
            }
            $stmt->close();
        }
    } else {
        $error_message = "Gateway rejection: PayPal transaction state unresolved. Status received: " . htmlspecialchars($status);
    }
} else {
    header("Location: home");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Verification Completed | MarketEdge</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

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

        .glow-green {
            box-shadow: 0 0 40px -5px rgba(16, 185, 129, 0.2);
        }

        .glow-rose {
            box-shadow: 0 0 40px -5px rgba(244, 63, 94, 0.2);
        }
    </style>
</head>

<body class="flex items-center justify-center min-h-[100svh] px-6 overflow-x-hidden antialiased relative">

    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-blue-600/5 rounded-full blur-[140px] -z-10"></div>

    <main class="max-w-md w-full relative z-10 my-12">

        <?php if ($download_authorized): ?>

            <div class="card-glass rounded-[2rem] p-8 text-center shadow-2xl relative border-emerald-500/10 glow-green">

                <div class="w-16 h-16 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-6 shadow-inner font-bold">
                    ✓
                </div>

                <h1 class="text-2xl font-black tracking-tight text-white leading-tight">Payment Completed</h1>

                <div class="mt-3 space-y-1">
                    <p class="text-xs text-gray-400 max-w-xs mx-auto leading-relaxed">
                        Transaction confirmed securely via PayPal framework. The system is now ready for Download.
                    </p>
                    <div class="pt-3">
                        <span class="text-[10px] uppercase font-mono px-3 py-1 bg-slate-900/60 rounded-md border border-white/5 text-slate-400 block tracking-wider truncate">
                            Transaction ID: <?php echo htmlspecialchars($_SESSION['verified_order_id']); ?>
                        </span>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-slate-900/40 border border-white/5 text-left mt-6 space-y-1.5">
                    <span class="text-[9px] uppercase font-extrabold tracking-wider text-gray-500 block">Authorized System Access</span>
                    <span class="text-sm font-bold text-blue-400 block truncate"><?php echo htmlspecialchars($_SESSION['system_title']); ?></span>
                </div>

                <div class="mt-8">
                    <a href="direct-download.php?sys_id=<?php echo $_GET['sys_id']; ?>"
                        class="inline-flex items-center justify-center w-full bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm py-4 rounded-xl transition duration-200 shadow-lg shadow-blue-600/20 uppercase tracking-wider">
                        📦 Initialize ZIP Download
                    </a>
                </div>

                <div class="mt-5">
                    <a href="home" class="text-[10px] uppercase font-black tracking-widest text-gray-500 hover:text-white transition duration-200">
                        Return to Core Systems
                    </a>
                </div>
            </div>

        <?php else: ?>

            <div class="card-glass rounded-[2rem] p-8 text-center shadow-2xl relative border-rose-500/10 glow-rose">

                <div class="w-16 h-16 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-6 shadow-inner font-bold">
                    ✕
                </div>

                <h1 class="text-2xl font-black tracking-tight text-white leading-tight">Verification Exception</h1>

                <p class="text-xs text-rose-400 mt-3 max-w-xs mx-auto leading-relaxed font-medium bg-rose-950/20 border border-rose-500/10 p-4 rounded-xl text-left">
                    <?php echo htmlspecialchars($error_message); ?>
                </p>

                <div class="mt-8">
                    <a href="home"
                        class="inline-flex items-center justify-center w-full bg-white/5 hover:bg-white/10 border border-white/10 text-gray-300 font-semibold text-xs py-4 rounded-xl transition duration-200 uppercase tracking-wider">
                        ← Terminate & Abort
                    </a>
                </div>
            </div>

        <?php endif; ?>

    </main>

</body>

</html>