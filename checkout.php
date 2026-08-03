<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('connection/connect.php');

// -------------------------------------------------------------------------
// BACKGROUND SESSION ROUTER: Synchronizes details before cross-origin shifts
// -------------------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'sync_checkout_context') {
    header('Content-Type: application/json');
    $input = json_decode(file_get_contents('php://input'), true);

    if (!empty($input['email']) && filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
        $_SESSION['user_email'] = trim($input['email']);
        $_SESSION['customer_name'] = trim($input['name'] ?? '');
        $_SESSION['customer_phone'] = trim($input['phone'] ?? '');
        echo json_encode(['status' => 'success', 'message' => 'Secure session context locked in successfully.']);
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

/* FETCH CART ITEMS WITH CALCULATED LINE VALUE SUB-TOTALS */
$stmt = $db->prepare("
    SELECT c.*, b.name, b.price, b.image, (b.price * c.quantity) AS total
    FROM cart c
    JOIN books b ON c.book_id = b.id
    WHERE c.session_id = ?
");

$stmt->bind_param("s", $session_id);
$stmt->execute();
$result = $stmt->get_result();

$grand_total = 0;

// Fetch live conversion rate once for the page load
$conversion_rate = 0;
$api_key = 'f7564bb116b53be00b447ea0';
$url = "https://v6.exchangerate-api.com/v6/{$api_key}/pair/NGN/USD";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 3);
$response = curl_exec($ch);
curl_close($ch);

if ($response) {
    $data = json_decode($response, true);
    if (isset($data['result']) && $data['result'] === 'success') {
        $conversion_rate = $data['conversion_rate'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Secure Checkout | MarketEdge</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Load PayPal JavaScript SDK -->
    <script src="https://www.paypal.com/sdk/js?client-id=ARbLZTWDyFE6C5ZjV8bIMRbBFimeH4yRnsvtHvcrxvT5OWikWbBPLaKRjYgum3nSh58-1pSdpUZ6DBjC&currency=USD"></script>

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

        .input-dark {
            background-color: #0b1329;
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.2s ease;
        }

        .input-dark:focus {
            border-color: #3b82f6;
            outline: none;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
        }

        .hidden-gateway {
            display: none !important;
        }
    </style>
</head>

<body class="overflow-x-hidden antialiased flex flex-col min-h-screen justify-between">

    <?php include 'inc/header.php'; ?>

    <section class="relative overflow-hidden pt-20 pb-4 px-8">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[500px] h-[400px] bg-blue-600/10 rounded-full blur-[140px] -z-10"></div>

        <div class="max-w-4xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 mb-4">
                <span class="text-[10px] font-black tracking-[0.2em] text-blue-400 uppercase">Gateway Terminal</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-black tracking-tight text-white">
                Secure <span class="text-gradient">Checkout</span>
            </h1>
            <p class="mt-4 text-gray-400 text-sm max-w-xl mx-auto">
                Provide your details below to finalize your order and claim instant download access.
            </p>
        </div>
    </section>
    <br><br>

    <main class="max-w-6xl mx-auto px-8 py-8 pb-28 w-full flex-grow">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <div class="lg:col-span-7">
                <div class="card-glass rounded-2xl p-6 md:p-8 shadow-2xl">

                    <!-- Gateway Selection Tabs -->
                    <div class="mb-6 flex gap-2 border-b border-white/5 pb-4">
                        <button type="button" id="tab-paystack" onclick="switchGateway('paystack')" class="flex-1 py-3 px-4 rounded-xl text-xs font-bold tracking-wider uppercase border border-blue-500/30 bg-blue-500/10 text-white transition duration-200">
                            🇳🇬 Paystack (NGN)
                        </button>
                        <button type="button" id="tab-paypal" onclick="switchGateway('paypal')" class="flex-1 py-3 px-4 rounded-xl text-xs font-bold tracking-wider uppercase border border-white/5 bg-white/5 text-gray-400 transition duration-200">
                            🇺🇸 PayPal (USD)
                        </button>
                    </div>

                    <div class="mb-6 pb-2">
                        <h2 class="text-lg font-bold text-white tracking-tight">Account Details</h2>
                        <p class="text-xs text-gray-400 mt-1">Your download keys and receipt will be routed instantly to this email address.</p>
                    </div>

                    <div class="space-y-5">
                        <div class="space-y-2">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Full Name</label>
                            <input type="text" id="cust-fullname" name="fullname" class="w-full text-white text-sm rounded-xl px-4 py-3.5 input-dark" placeholder="John Doe" required>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="space-y-2">
                                <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Email Address</label>
                                <input type="email" id="cust-email" name="email" class="w-full text-white text-sm rounded-xl px-4 py-3.5 input-dark" placeholder="name@domain.com" required>
                            </div>

                            <div class="space-y-2">
                                <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider block">Phone Number</label>
                                <input type="text" id="cust-phone" name="phone" class="w-full text-white text-sm rounded-xl px-4 py-3.5 input-dark" placeholder="+234..." required>
                            </div>
                        </div>

                        <div class="p-4 bg-blue-500/5 border border-white/5 rounded-xl shadow-inner">
                            <h4 class="text-xs font-black uppercase tracking-wider text-blue-400 flex items-center gap-1.5 mb-1.5">
                                <span class="text-sm">⚡</span> Instant Digital Delivery Guarantee
                            </h4>
                            <p class="text-xs text-gray-400 font-medium leading-normal">
                                <span class="text-white font-bold">Purchase & Get Instant Download Access.</span> As soon as transaction confirmation processing concludes, your access nodes unlock natively across our database platform architecture.
                            </p>
                        </div>

                        <!-- Paystack Form -->
                        <form id="form-paystack" action="process-paystack" method="POST" onsubmit="return passPaystackData()">
                            <input type="hidden" name="fullname" id="ps-fullname">
                            <input type="hidden" name="email" id="ps-email">
                            <input type="hidden" name="phone" id="ps-phone">

                            <div class="pt-2">
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm py-4 rounded-xl transition duration-300 shadow-lg shadow-blue-600/10 flex items-center justify-center gap-2 cursor-pointer">
                                    <span>💳</span>
                                    <span>Pay Now with Paystack</span>
                                </button>
                            </div>
                        </form>

                        <!-- PayPal Container -->
                        <div id="container-paypal" class="pt-2 hidden-gateway">
                            <div id="paypal-button-container" class="w-full relative z-10"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 lg:sticky lg:top-28">
                <div class="card-glass rounded-2xl p-6 shadow-2xl space-y-6">
                    <div class="pb-3 border-b border-white/5">
                        <h2 class="text-lg font-bold text-white tracking-tight">Order Summary</h2>
                    </div>

                    <?php if ($result->num_rows > 0): ?>
                        <div class="space-y-4 max-h-[320px] overflow-y-auto pr-2">
                            <?php while ($row = $result->fetch_assoc()):
                                $grand_total += $row['total'];
                                $line_usd = $conversion_rate > 0 ? " / $" . number_format($row['total'] * $conversion_rate, 2) . " USD" : "";
                            ?>
                                <div class="flex items-center gap-4 bg-slate-950/40 p-3 rounded-xl border border-white/5">
                                    <div class="w-12 h-16 bg-slate-900 border border-white/5 rounded-lg overflow-hidden flex-shrink-0">
                                        <img src="./cooladmin/uploads/<?php echo htmlspecialchars($row['image']); ?>" class="w-full h-full object-cover" alt="Cover">
                                    </div>

                                    <div class="flex-grow min-w-0">
                                        <h4 class="text-xs font-bold text-white tracking-tight truncate">
                                            <?php echo htmlspecialchars($row['name']); ?>
                                        </h4>
                                        <p class="text-[11px] text-gray-400 mt-0.5">Quantity: <span class="text-white font-medium"><?php echo $row['quantity']; ?></span></p>
                                        <p class="text-xs font-black text-blue-400 mt-1">₦<?php echo number_format($row['total']) . $line_usd; ?></p>
                                    </div>
                                </div>
                            <?php endwhile;

                            $raw_total_usd = $conversion_rate > 0 ? round($grand_total * $conversion_rate, 2) : 0;
                            $grand_total_usd = $conversion_rate > 0 ? " / $" . number_format($raw_total_usd, 2) . " USD" : "";
                            ?>
                        </div>

                        <div class="space-y-3 pt-3 border-t border-white/5 text-xs">
                            <div class="flex justify-between items-center text-gray-400">
                                <span>Subtotal Value</span>
                                <span class="text-white font-medium">₦<?php echo number_format($grand_total) . $grand_total_usd; ?></span>
                            </div>

                            <div class="flex justify-between items-center text-gray-400">
                                <span>Delivery Method</span>
                                <span class="text-blue-400 font-extrabold uppercase tracking-widest text-[9px] bg-blue-500/10 border border-blue-500/20 px-2 py-0.5 rounded">Instant Download</span>
                            </div>

                            <hr class="border-white/5 my-3">

                            <div class="flex justify-between items-end">
                                <span class="font-bold text-white text-sm">Total Price</span>
                                <div class="text-xl font-black text-blue-400 tracking-tight text-right">
                                    ₦<?php echo number_format($grand_total) . $grand_total_usd; ?>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-10">
                            <div class="w-12 h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-xl mx-auto mb-4">🛒</div>
                            <h3 class="text-sm font-bold text-white tracking-tight">Your cart is empty</h3>
                            <a href="books" class="mt-6 inline-block w-full text-center bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs uppercase tracking-wider py-3.5 rounded-xl transition duration-200 shadow-md">Browse Asset Catalog</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>

    <?php include 'inc/footer.php'; ?>

    <script>
        const totalUSD = "<?php echo $raw_total_usd; ?>";

        function switchGateway(gateway) {
            const tabPaystack = document.getElementById('tab-paystack');
            const tabPaypal = document.getElementById('tab-paypal');
            const formPaystack = document.getElementById('form-paystack');
            const containerPaypal = document.getElementById('container-paypal');

            if (gateway === 'paystack') {
                tabPaystack.className = "flex-1 py-3 px-4 rounded-xl text-xs font-bold tracking-wider uppercase border border-blue-500/30 bg-blue-500/10 text-white transition duration-200";
                tabPaypal.className = "flex-1 py-3 px-4 rounded-xl text-xs font-bold tracking-wider uppercase border border-white/5 bg-white/5 text-gray-400 transition duration-200";
                formPaystack.classList.remove('hidden-gateway');
                containerPaypal.classList.add('hidden-gateway');
            } else {
                tabPaypal.className = "flex-1 py-3 px-4 rounded-xl text-xs font-bold tracking-wider uppercase border border-blue-500/30 bg-blue-500/10 text-white transition duration-200";
                tabPaystack.className = "flex-1 py-3 px-4 rounded-xl text-xs font-bold tracking-wider uppercase border border-white/5 bg-white/5 text-gray-400 transition duration-200";
                formPaystack.classList.add('hidden-gateway');
                containerPaypal.classList.remove('hidden-gateway');
            }
        }

        function validateInputs() {
            const name = document.getElementById('cust-fullname').value.trim();
            const email = document.getElementById('cust-email').value.trim();
            const phone = document.getElementById('cust-phone').value.trim();
            return (name !== "" && email !== "" && phone !== "");
        }

        // Asynchronously updates the PHP backend with customer info before cross-origin payments occur
        function syncContextWithSession() {
            const name = document.getElementById('cust-fullname').value.trim();
            const email = document.getElementById('cust-email').value.trim();
            const phone = document.getElementById('cust-phone').value.trim();

            return fetch('?action=sync_checkout_context', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        name: name,
                        email: email,
                        phone: phone
                    })
                })
                .then(res => res.json())
                .catch(err => console.error("Session serialization breakdown:", err));
        }

        function passPaystackData() {
            if (!validateInputs()) {
                alert('Please complete all form fields before processing payment.');
                return false;
            }
            document.getElementById('ps-fullname').value = document.getElementById('cust-fullname').value;
            document.getElementById('ps-email').value = document.getElementById('cust-email').value;
            document.getElementById('ps-phone').value = document.getElementById('cust-phone').value;
            return true;
        }

        if (typeof paypal !== 'undefined' && totalUSD > 0) {
            paypal.Buttons({
                onClick: function(data, actions) {
                    if (!validateInputs()) {
                        alert('Please fill out your account details fields before launching PayPal.');
                        return actions.reject();
                    }
                    // Sync inputs to PHP session variables instantly before window overlay loads
                    return syncContextWithSession().then(() => actions.resolve());
                },
                createOrder: function(data, actions) {
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                value: totalUSD
                            },
                            description: 'MarketEdge Digital Book Bundle Checkout'
                        }]
                    });
                },
                onApprove: function(data, actions) {
                    return actions.order.capture().then(function(details) {
                        const name = document.getElementById('cust-fullname').value;
                        const email = document.getElementById('cust-email').value;
                        const phone = document.getElementById('cust-phone').value;

                        // Redirect with reference fields explicitly attached
                        window.location.href = `process-paypal.php?order_id=${details.id}&payment_reference=${details.id}&name=${encodeURIComponent(name)}&email=${encodeURIComponent(email)}&phone=${encodeURIComponent(phone)}&status=success`;
                    });
                },
                onError: function(err) {
                    console.error('PayPal Terminal Error Context:', err);
                    alert('An issue occurred initializing your transaction infrastructure with PayPal.');
                }
            }).render('#paypal-button-container');
        }
    </script>
</body>

</html>