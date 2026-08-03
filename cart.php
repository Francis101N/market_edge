<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('connection/connect.php');

// Create session cart ID if not exists
if (!isset($_SESSION['cart_id'])) {
    $_SESSION['cart_id'] = session_id();
}

$session_id = $_SESSION['cart_id'];

// Fetch cart items
$cartQuery = $db->prepare("
    SELECT c.*, b.name, b.price, b.image, b.availability_status
    FROM cart c
    JOIN books b ON c.book_id = b.id
    WHERE c.session_id = ?
");

$cartQuery->bind_param("s", $session_id);
$cartQuery->execute();
$result = $cartQuery->get_result(); // this is now correct mysqli_result

// Calculate grand total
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Your Cart | MarketEdge</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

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

    <section class="relative overflow-hidden pt-20 pb-8 px-8">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[500px] h-[400px] bg-blue-600/10 rounded-full blur-[140px] -z-10"></div>

        <div class="max-w-4xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 mb-4">
                <span class="text-[10px] font-black tracking-[0.2em] text-blue-400 uppercase">Checkout Queue</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-black tracking-tight text-white">
                Your <span class="text-gradient">Shopping Cart</span>
            </h1>
            <p class="mt-4 text-gray-400 text-sm max-w-xl mx-auto">
                Review the items you've selected, update item properties, and advance to transaction processing.
            </p>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-8 py-10 pb-32">

        <?php if (!empty($error)): ?>
            <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-xl text-sm font-medium shadow-lg shadow-rose-950/20" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-xl text-sm font-medium shadow-lg shadow-emerald-950/20" role="alert">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>


        <?php if ($result->num_rows > 0) { ?>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <div class="lg:col-span-8 space-y-4">

                    <?php while ($row = $result->fetch_assoc()) {
                        $grand_total += $row['total'];
                        
                        // Calculate USD display equivalents for line items
                        $unit_usd = $conversion_rate > 0 ? " / $" . number_format($row['price'] * $conversion_rate, 2) . " USD" : "";
                        $line_total_usd = $conversion_rate > 0 ? " / $" . number_format($row['total'] * $conversion_rate, 2) . " USD" : "";
                    ?>

                        <div class="card-glass rounded-2xl p-5 md:p-6 transition hover:border-white/10 shadow-xl">
                            <div class="flex flex-col sm:flex-row gap-6 items-center sm:items-start justify-between">

                                <div class="flex flex-col sm:flex-row gap-6 items-center sm:items-start">
                                    <div class="w-24 h-32 bg-slate-800/40 border border-white/5 rounded-xl overflow-hidden shadow-inner flex-shrink-0">
                                        <img src="./cooladmin/uploads/<?php echo htmlspecialchars($row['image']); ?>" class="w-full h-full object-cover" alt="<?php echo htmlspecialchars($row['name']); ?>">
                                    </div>

                                    <div class="space-y-2 text-center sm:text-left">
                                        <h3 class="text-base font-bold text-white tracking-tight leading-snug">
                                            <?php echo htmlspecialchars($row['name']); ?>
                                        </h3>

                                        <div>
                                            <?php
                                            $status = $row['availability_status'];
                                            if ($status == 'available') {
                                                echo "<span class='inline-block text-[9px] font-extrabold uppercase tracking-widest bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2.5 py-1 rounded-md'>Available</span>";
                                            } elseif ($status == 'out_of_stock') {
                                                echo "<span class='inline-block text-[9px] font-extrabold uppercase tracking-widest bg-rose-500/10 text-rose-400 border border-rose-500/20 px-2.5 py-1 rounded-md'>Out of Stock</span>";
                                            } elseif ($status == 'best_seller') {
                                                echo "<span class='inline-block text-[9px] font-extrabold uppercase tracking-widest bg-amber-500/10 text-amber-400 border border-amber-500/20 px-2.5 py-1 rounded-md'>Best Seller</span>";
                                            } elseif ($status == 'featured') {
                                                echo "<span class='inline-block text-[9px] font-extrabold uppercase tracking-widest bg-blue-500/10 text-blue-400 border border-blue-500/20 px-2.5 py-1 rounded-md'>Featured</span>";
                                            } else {
                                                echo "<span class='inline-block text-[9px] font-extrabold uppercase tracking-widest bg-slate-500/10 text-slate-400 border border-slate-500/20 px-2.5 py-1 rounded-md'>Coming Soon</span>";
                                            }
                                            ?>
                                        </div>

                                        <div class="pt-1 space-y-0.5">
                                            <p class="text-xs text-gray-400">Unit Price: <span class="text-white font-medium">₦<?php echo number_format($row['price']) . $unit_usd; ?></span></p>
                                            <p class="text-xs text-gray-400">Quantity Logged: <span class="text-white font-bold"><?php echo $row['quantity']; ?></span></p>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-col items-center sm:items-end justify-between sm:h-32 w-full sm:w-auto mt-4 sm:mt-0 pt-4 sm:pt-0 border-t sm:border-t-0 border-white/5">
                                    <div class="text-center sm:text-right hidden sm:block">
                                        <span class="text-xs text-gray-500 block uppercase font-bold tracking-wider">Line Item Value</span>
                                        <span class="text-lg font-black text-white block mt-0.5">₦<?php echo number_format($row['total']) . $line_total_usd; ?></span>
                                    </div>

                                    <a href="remove-cart-item?id=<?php echo base64_encode($row['id']); ?>" onclick="return confirm('Remove this item from cart?');" class="text-[10px] uppercase font-black tracking-wider text-rose-400 border border-rose-500/20 bg-rose-500/5 px-4 py-2.5 rounded-lg hover:bg-rose-600 hover:text-white hover:border-rose-600 transition duration-200 flex items-center gap-1.5 w-full sm:w-auto justify-center shadow-lg shadow-rose-950/10">
                                        <span>🗑</span>
                                        <span>Remove Asset</span>
                                    </a>
                                </div>

                            </div>
                        </div>

                    <?php } 
                    
                    // Final Grand Total USD calculation
                    $grand_total_usd = $conversion_rate > 0 ? " / $" . number_format($grand_total * $conversion_rate, 2) . " USD" : "";
                    ?>

                </div>

                <div class="lg:col-span-4 lg:sticky lg:top-28">
                    <div class="card-glass rounded-2xl p-6 border border-white/5 shadow-2xl space-y-6">
                        <h3 class="text-lg font-bold text-white tracking-tight">Cart Ledger Summary</h3>

                        <div class="space-y-3.5 text-sm">
                            <div class="flex justify-between items-center text-gray-400">
                                <span>Subtotal Asset Count</span>
                                <span class="text-white font-semibold">₦<?php echo number_format($grand_total) . $grand_total_usd; ?></span>
                            </div>
                            <div class="flex justify-between items-center text-gray-400">
                                <span>Delivery Infrastructure</span>
                                <span class="text-[11px] text-blue-400 uppercase font-black tracking-wider bg-blue-500/10 border border-blue-500/20 px-2 py-0.5 rounded">Calculated At Node</span>
                            </div>

                            <hr class="border-white/5 my-4">

                            <div class="flex justify-between items-end">
                                <span class="font-bold text-white text-sm">Total Valuation</span>
                                <div class="text-2xl font-black text-blue-400 tracking-tight text-right">
                                    ₦<?php echo number_format($grand_total) . $grand_total_usd; ?>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3 pt-2">
                            <a href="checkout" class="block w-full text-center bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm py-4 rounded-xl transition duration-200 shadow-lg shadow-blue-600/10">
                                Proceed to Checkout
                            </a>
                            <a href="books" class="block w-full text-center bg-white/5 hover:bg-white/10 border border-white/10 text-gray-300 font-semibold text-xs py-3.5 rounded-xl transition duration-200">
                                Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        <?php } else { ?>

            <div class="text-center py-24 border border-dashed border-white/10 rounded-[2rem] max-w-xl mx-auto card-glass px-6">
                <div class="w-16 h-16 rounded-2xl bg-white/5 border border-white/10 flex items-center justify-center text-2xl mx-auto mb-6 shadow-inner">
                    🛒
                </div>
                <h2 class="text-xl font-bold text-white tracking-tight">Your Cart Ledger is Clear</h2>
                <p class="text-xs text-gray-400 mt-2 max-w-sm mx-auto leading-relaxed">
                    Looks like you haven't assigned any business models or computational tools to your ledger stack parameters yet.
                </p>
                <div class="mt-8">
                    <a href="home" class="inline-flex bg-blue-600 hover:bg-blue-500 text-white font-bold text-xs px-8 py-4 rounded-xl transition duration-200 shadow-lg shadow-blue-600/20 uppercase tracking-wider">
                        Browse Core Systems
                    </a>
                </div>
            </div>

        <?php } ?>

    </main>

    <?php include 'inc/footer.php'; ?>

</body>

</html>