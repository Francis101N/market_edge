<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('connection/connect.php');

// -------------------------------------------------------------------------
// BACKGROUND SESSION ROUTER: Captures asynchronous email payloads smoothly
// -------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'sync_checkout_session') {
    header('Content-Type: application/json');
    $input = json_decode(file_get_contents('php://input'), true);

    if (!empty($input['email']) && filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $_SESSION['user_email'] = trim($input['email']);
        echo json_encode(['status' => 'success', 'message' => 'Session context synchronised cleanly.']);
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid email string payload format.']);
    }
    exit();
}

if (!isset($_SESSION['cart_id'])) {
    $_SESSION['cart_id'] = session_id();
}

$session_id = $_SESSION['cart_id'];

// Check if a client user session is actively running
$user_logged_in = isset($_SESSION['user_email']);
$user_email = $user_logged_in ? $_SESSION['user_email'] : '';
$has_purchased = false;

if (isset($_GET['id'])) {
    $system_id = base64_decode($_GET['id']);

    // Optimized dynamic prepared query with 'link' removed and 'zip_file' included
    $stmt = $db->prepare("SELECT id, title, description, price, img, zip_file FROM systems WHERE id = ?");
    $stmt->bind_param("i", $system_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $system = $result->fetch_assoc();
    } else {
        header("Location: home");
        exit();
    }
    $stmt->close();

    // GATEKEEPER CHECK: Look for a completed purchase history in the system_payments table
    if ($user_logged_in) {
        $buyer_identity = $_SESSION['user_email'];

        $checkHistory = $db->prepare("
            SELECT id FROM system_payments 
            WHERE system_id = ? AND payer_email = ? AND payment_status = 'COMPLETED' 
            LIMIT 1
        ");
        $checkHistory->bind_param("is", $system_id, $buyer_identity);
        $checkHistory->execute();
        $historyResult = $checkHistory->get_result();

        if ($historyResult->num_rows > 0) {
            $has_purchased = true; // Flips to true if they have already paid
        }
        $checkHistory->close();
    }
} else {
    header("Location: home");
    exit();
}

// Resilient API Call for exchange rate
$apiKey = "f7564bb116b53be00b447ea0";
$url = "https://v6.exchangerate-api.com/v6/$apiKey/latest/USD";

// Set a safe fallback rate in case API fails or limit is reached
$usdToNgn = 1600.00;

$response = @file_get_contents($url);
if ($response !== false) {
    $exchange = json_decode($response, true);
    if (isset($exchange['conversion_rates']['NGN'])) {
        $usdToNgn = $exchange['conversion_rates']['NGN'];
    }
}

$priceNGN = round($system['price'] * $usdToNgn, 2);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($system['title']); ?> | MarketEdge</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <?php if (!$has_purchased): ?>
        <script src="https://www.paypal.com/sdk/js?client-id=ARbLZTWDyFE6C5ZjV8bIMRbBFimeH4yRnsvtHvcrxvT5OWikWbBPLaKRjYgum3nSh58-1pSdpUZ6DBjC&currency=USD"></script>
        <script src="https://js.paystack.co/v1/inline.js"></script>
    <?php endif; ?>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #020617;
            color: #ffffff;
        }

        .text-gradient {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-glass {
            background: rgba(30, 41, 59, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(8px);
        }
    </style>
</head>

<body class="overflow-x-hidden antialiased">

    <?php include 'inc/header.php'; ?>

    <section class="relative overflow-hidden pt-24 pb-4 px-8">
        <div class="absolute top-0 left-1/4 w-[600px] h-[500px] bg-blue-600/10 rounded-full blur-[160px] -z-10"></div>
    </section>

    <main class="max-w-7xl mx-auto px-8 py-4 pb-32">

        <div class="mb-10">
            <a href="home" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-gray-400 hover:text-blue-400 transition duration-200">
                <span>←</span> Return to Core Systems
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

            <div class="lg:col-span-6 space-y-4">
                <div class="card-glass rounded-3xl p-4 transition hover:border-white/10 shadow-2xl overflow-hidden aspect-video flex items-center justify-center">

                    <?php if (!empty($system['img']) && file_exists('./cooladmin/uploads/' . $system['img'])): ?>
                        <img src="./cooladmin/uploads/<?php echo htmlspecialchars($system['img']); ?>"
                            class="w-full h-full object-contain rounded-2xl shadow-inner"
                            alt="<?php echo htmlspecialchars($system['title']); ?>">
                    <?php else: ?>
                        <div class="text-center py-20">
                            <span class="text-3xl block mb-2">📦</span>
                            <span class="text-[10px] uppercase tracking-wider text-gray-500 font-bold">No Image Module Asset Loaded</span>
                        </div>
                    <?php endif; ?>

                </div>
            </div>

            <div class="lg:col-span-6 space-y-6">

                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20">
                        <span class="text-[9px] font-black tracking-[0.2em] text-blue-400 uppercase">Active System Module</span>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-black tracking-tight text-white leading-tight">
                        <?php echo htmlspecialchars($system['title']); ?>
                    </h1>
                </div>

                <?php if ($has_purchased): ?>

                    <div class="p-6 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 space-y-4">
                        <div>
                            <span class="text-[10px] text-emerald-400 font-black tracking-widest uppercase block">Ownership Authenticated</span>
                            <h3 class="text-lg font-bold text-white mt-1">You already own this module.</h3>
                            <p class="text-xs text-gray-400 mt-1">No additional payment required.</p>
                        </div>

                        <a href="direct-download.php?sys_id=<?php echo base64_encode($system['id']); ?>"
                            class="inline-flex items-center justify-center gap-2 text-center w-full bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-4 px-6 rounded-xl transition duration-200 shadow-lg shadow-emerald-950/50">
                            <span>📥</span> Download System Core Package (.zip)
                        </a>
                    </div>

                <?php else: ?>

                    <div class="p-5 rounded-2xl bg-slate-900/50 border border-white/5 flex items-center justify-between shadow-xl">
                        <div>
                            <span class="text-[10px] text-gray-500 block uppercase font-bold tracking-widest">System Price </span>
                            <span class="text-3xl font-black text-blue-400 block mt-1">
                                $<?php echo number_format($system['price'], 2); ?>

                                <p class="text-lg text-green-400 font-bold mt-2">
                                    ≈ ₦<?php echo number_format($priceNGN, 2); ?>
                                </p>
                            </span>
                        </div>
                        <div>
                            <span class="inline-block text-[9px] font-extrabold uppercase tracking-widest bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2.5 py-1 rounded-md">
                                Verified USD Asset
                            </span>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <h3 class="text-xs font-black tracking-wider uppercase text-gray-500">System Details</h3>
                        <p class="text-gray-400 text-sm leading-relaxed font-normal">
                            <?php echo nl2br(htmlspecialchars($system['description'])); ?>
                        </p>
                    </div>

                    <hr class="border-white/5 my-6">

                    <!-- Isolated Payment Form Inputs to ensure absolute decoupling -->
                    <div class="space-y-4 bg-slate-900/30 p-5 rounded-2xl border border-white/5">
                        <h4 class="text-xs font-black tracking-wider uppercase text-blue-400 mb-2">Delivery Access Registration</h4>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 tracking-wider">Target Delivery Email</label>
                            <input
                                type="email"
                                id="checkout-email-input"
                                value=""
                                placeholder="name@example.com"
                                class="w-full bg-slate-950 border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-blue-500 transition duration-200" />
                        </div>
                    </div>

                    <div class="space-y-4 pt-2">
                        <h4 class="text-xs font-black tracking-wider uppercase text-gray-500">Secure Instant Payment Gateway</h4>
                        <div id="paypal-button-container" class="relative z-20 w-full"></div>
                    </div>

                    <button
                        id="paystack-btn"
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-xl font-bold mt-4 transition duration-200">
                        Pay with Paystack (₦<?php echo number_format($priceNGN, 2); ?>)
                    </button>

                <?php endif; ?>
                <div class="pt-4 grid grid-cols-2 gap-4">
                    <div class="card-glass rounded-xl p-4 border border-white/5">
                        <span class="text-[9px] uppercase font-bold text-gray-500 tracking-wider block">Provisioning Node</span>
                        <span class="text-xs font-bold text-white mt-1 block">Instant ZIP Download</span>
                    </div>
                    <div class="card-glass rounded-xl p-4 border border-white/5">
                        <span class="text-[9px] uppercase font-bold text-gray-500 tracking-wider block">Security Standard</span>
                        <span class="text-xs font-bold text-blue-400 mt-1 block">PayPal Secured Token</span>
                    </div>
                </div>

            </div>

        </div>
    </main>

    <?php include 'inc/footer.php'; ?>

    <?php if (!$has_purchased): ?>
        <script>
            // Synchronizes validation state via native background hooks cleanly
            function getValidatedCheckoutEmail() {
                let emailInput = document.getElementById("checkout-email-input");
                let emailValue = emailInput ? emailInput.value.trim() : "";

                if (!emailValue || !emailValue.includes('@')) {
                    alert("A valid delivery email address is required in the field above before entering checkout .");
                    if (emailInput) emailInput.focus();
                    return null;
                }
                return emailValue;
            }

            function syncEmailToSession(emailString) {
                return fetch('?action=sync_checkout_session', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            email: emailString
                        })
                    })
                    .then(res => res.json())
                    .catch(err => console.error("Session sync transmission trace error:", err));
            }

            // Initialize PayPal Checkout cleanly without blocking main threads
            paypal.Buttons({
                onClick: function(data, actions) {
                    let activeEmail = getValidatedCheckoutEmail();
                    if (!activeEmail) {
                        return actions.reject(); // Halts execution instantly if input validation check drops
                    }

                    // Fire background execution asynchronously
                    return syncEmailToSession(activeEmail).then(() => {
                        return actions.resolve();
                    });
                },

                createOrder: function(data, actions) {
                    let activeEmail = getValidatedCheckoutEmail();
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                currency_code: 'USD',
                                value: '<?php echo $system['price']; ?>'
                            },
                            description: 'System Module Binary: <?php echo urlencode($system['title']); ?>'
                        }]
                    });
                },

                onApprove: function(data, actions) {
                    let activeEmail = getValidatedCheckoutEmail();
                    return actions.order.capture().then(function(details) {
                        window.location.href = 'verify-paypal.php?order_id=' + details.id +
                            '&sys_id=<?php echo base64_encode($system['id']); ?>' +
                            '&status=' + details.status +
                            '&email=' + encodeURIComponent(activeEmail);
                    });
                },

                onError: function(err) {
                    alert('Transaction processing error encountered. Verification routine suspended.');
                    console.error(err);
                }
            }).render('#paypal-button-container');

            // Initialize Paystack Checkout Button Interaction Setup
            document.getElementById("paystack-btn").addEventListener("click", function() {
                let activeEmail = getValidatedCheckoutEmail();
                if (!activeEmail) return;

                syncEmailToSession(activeEmail).then(() => {
                    let handler = PaystackPop.setup({
                        key: "pk_test_b4420607ea19baf0380926bc03821a89221fa269",
                        email: activeEmail,
                        amount: <?php echo round($priceNGN * 100); ?>,
                        currency: "NGN",
                        metadata: {
                            system_id: "<?php echo $system['id']; ?>"
                        },
                        callback: function(response) {
                            window.location = "verify-paystack.php?reference=" + response.reference +
                                "&sys_id=<?php echo base64_encode($system['id']); ?>";
                        },
                        onClose: function() {
                            console.log("Paystack widget window closed by client.");
                        }
                    });
                    handler.openIframe();
                });
            });
        </script>
    <?php endif; ?>

</body>

</html>