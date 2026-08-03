<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('connection/connect.php');

if (!isset($_GET['id'])) {
    die("<div class='max-w-xl mx-auto my-20 p-6 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-2xl text-center font-bold'>Invalid request parameters.</div>");
}

// Decode ID safely
$id = base64_decode($_GET['id']);

if (!is_numeric($id)) {
    die("<div class='max-w-xl mx-auto my-20 p-6 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-2xl text-center font-bold'>Invalid database identity format.</div>");
}

// Fetch book securely
$stmt = $db->prepare("SELECT * FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$book = $result->fetch_assoc();

if (!$book) {
    die("<div class='max-w-xl mx-auto my-20 p-6 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-2xl text-center font-bold'>Asset not localized inside system index.</div>");
}

// --- DYNAMIC NGN TO USD CONVERSION VIA EXCHANGERATE-API ---
$naira_price = $book['price'];
$usd_price = null;

// Replace with your actual ExchangeRate-API key
$api_key = 'f7564bb116b53be00b447ea0';
$url = "https://v6.exchangerate-api.com/v6/{$api_key}/pair/NGN/USD";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 3); // Protect page load with a tight timeout
$response = curl_exec($ch);
curl_close($ch);

if ($response) {
    $data = json_decode($response, true);
    if (isset($data['result']) && $data['result'] === 'success') {
        $conversion_rate = $data['conversion_rate'];
        $usd_price = $naira_price * $conversion_rate;
    }
}
// ---------------------------------------------------------

// 1. RUN NATIVE GATEKEEPER TRANSACTION LEDGER VERIFICATION
$session_id = $_SESSION['cart_id'] ?? session_id();
$user_email = $_SESSION['user_email'] ?? ''; 

// Capture the gateway reference string passed back in the URL redirect from either payment engine
$passed_reference = $_GET['order_id'] ?? $_GET['reference'] ?? $_GET['payment_reference'] ?? '';

// Build wildcards to match standalone numbers or comma-separated item arrays safely inside `book-id` string column
$like_id_exact = $id;
$like_id_start = $id . ',%';
$like_id_end   = '%,' . $id;
$like_id_mid   = '%,' . $id . ',%';

// UPGRADED VERIFICATION LOGIC: Handles all edge cases for both Paystack and PayPal redirection structures
$accessStmt = $db->prepare("
    SELECT id 
    FROM orders 
    WHERE (
            (session_id = ? AND session_id != '') 
            OR (email = ? AND email != '') 
            OR (payment_reference = ? AND ? != '')
          )
      AND (book_id = ? OR book_id LIKE ? OR book_id LIKE ? OR book_id LIKE ?)
      AND payment_status = 'success'
");

$accessStmt->bind_param(
    "ssssssss", 
    $session_id, 
    $user_email, 
    $passed_reference, 
    $passed_reference, 
    $like_id_exact, 
    $like_id_start, 
    $like_id_end, 
    $like_id_mid
);

$accessStmt->execute();
$hasPaidAccess = $accessStmt->get_result()->num_rows > 0;

// Catch URL notifications gracefully 
$error = $_GET['error'] ?? '';
$success = $_GET['success'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($book['name']); ?> | MarketEdge</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=300;400;500;600;700;800;900&display=swap" rel="stylesheet">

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

<body class="overflow-x-hidden antialiased flex flex-col min-h-screen justify-between">

    <?php include 'inc/header.php'; ?>

    <section class="relative overflow-hidden pt-20 pb-6 px-8">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[500px] h-[400px] bg-blue-600/10 rounded-full blur-[140px] -z-10"></div>

        <div class="max-w-4xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 mb-4">
                <span class="text-[10px] font-black tracking-[0.2em] text-blue-400 uppercase">System Specifications</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-black tracking-tight text-white">
                Asset <span class="text-gradient">Specifications & Logic</span>
            </h1>
            <p class="mt-4 text-gray-400 text-sm max-w-xl mx-auto">
                Carefully evaluate the operational parameters, architecture logs, and deployment details below before queuing your checkout routine.
            </p>
        </div>
    </section><br><br>

    <main class="max-w-6xl mx-auto px-8 py-10 pb-32 w-full flex-grow">

        <?php if (!empty($error)): ?>
            <div class="mb-8 p-4 bg-rose-500/10 border border-rose-500/20 text-rose-400 rounded-xl text-sm font-medium shadow-lg shadow-rose-950/20" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="mb-8 p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-xl text-sm font-medium shadow-lg shadow-emerald-950/20" role="alert">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

            <div class="lg:col-span-5 relative group">
                <div class="absolute inset-0 bg-blue-600/20 rounded-2xl blur-2xl opacity-40 group-hover:opacity-60 transition duration-500 -z-10"></div>

                <div class="aspect-[3/4] bg-slate-900/60 rounded-2xl overflow-hidden border border-white/10 p-2 shadow-2xl">
                    <img src="./cooladmin/uploads/<?php echo htmlspecialchars($book['image']); ?>"
                        class="w-full h-full object-cover rounded-xl transform group-hover:scale-[1.02] transition duration-500"
                        alt="<?php echo htmlspecialchars($book['name']); ?>">
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col justify-start h-full space-y-6">

                <div class="flex flex-col items-start space-y-3">
                    <div>
                        <?php
                        $status = $book['availability_status'];
                        if ($status == 'available') {
                            echo "<span class='inline-block text-[10px] font-extrabold uppercase tracking-widest bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-3 py-1.5 rounded-lg'>Available</span>";
                        } elseif ($status == 'out_of_stock') {
                            echo "<span class='inline-block text-[10px] font-extrabold uppercase tracking-widest bg-rose-500/10 text-rose-400 border border-rose-500/20 px-3 py-1.5 rounded-lg'>Out of Stock</span>";
                        } elseif ($status == 'best_seller') {
                            echo "<span class='inline-block text-[10px] font-extrabold uppercase tracking-widest bg-amber-500/10 text-amber-400 border border-amber-500/20 px-3 py-1.5 rounded-lg'>Best Seller</span>";
                        } elseif ($status == 'featured') {
                            echo "<span class='inline-block text-[10px] font-extrabold uppercase tracking-widest bg-blue-500/10 text-blue-400 border border-blue-500/20 px-3 py-1.5 rounded-lg'>Featured</span>";
                        } else {
                            echo "<span class='inline-block text-[10px] font-extrabold uppercase tracking-widest bg-slate-500/10 text-slate-400 border border-slate-500/20 px-3 py-1.5 rounded-lg'>Coming Soon</span>";
                        }
                        ?>
                    </div>

                    <h1 class="text-2xl md:text-4xl font-black text-white tracking-tight leading-tight w-full">
                        <?php echo htmlspecialchars($book['name']); ?>
                    </h1>
                </div>

                <!-- PRICE CONTAINER (Naira Primary + Secondary Dollar Equivalency) -->
                <div class="flex items-baseline gap-4 pt-4 border-t border-white/5 w-full">
                    <span class="text-3xl font-black text-blue-400 tracking-tight">
                        ₦ <?= number_format($naira_price); ?>
                    </span>
                    <?php if ($usd_price !== null): ?>
                        <span class="text-lg font-bold text-gray-400 tracking-tight">
                            / $<?= number_format($usd_price, 2); ?> <span class="text-[10px] text-gray-500 font-medium">USD</span>
                        </span>
                    <?php endif; ?>
                </div>

                <div class="text-sm text-gray-400 leading-relaxed max-w-2xl bg-slate-950/40 border border-white/5 rounded-2xl p-6 shadow-inner w-full">
                    <p>
                        <?php echo nl2br(htmlspecialchars($book['description'])); ?>
                    </p>
                </div>

                <div class="pt-6 border-t border-white/5 w-full">
                    <?php if ($hasPaidAccess): ?>

                        <div class="flex flex-col items-start space-y-6 w-full">
                            <div class="p-4 bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 rounded-xl text-xs font-bold flex items-center gap-2 w-full max-w-2xl">
                                <span class="text-base">🛡️</span>
                                <span>System Verification Complete: Ownership detected. Your core digital asset download node is fully initialized.</span>
                            </div>

                            <div class="flex flex-row items-center gap-4 w-full">
                                <a href="download-asset.php?token=<?php echo base64_encode($book['id']); ?>"
                                    class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-sm px-10 py-4 rounded-xl transition duration-300 shadow-lg shadow-emerald-600/10 flex items-center justify-center gap-2 whitespace-nowrap">
                                    <span>📥</span>
                                    <span>Download PDF Now</span>
                                </a>

                                <a href="books" class="bg-white/5 hover:bg-white/10 border border-white/10 text-gray-300 font-semibold text-xs px-8 py-4 rounded-xl transition duration-200 flex items-center justify-center whitespace-nowrap">
                                    Return to Library
                                </a>
                            </div>
                        </div>

                    <?php else: ?>

                        <form action="add-cart" method="POST" class="flex flex-col items-start space-y-6 w-full">
                            <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">

                            <div class="p-4 bg-blue-500/5 border border-white/5 rounded-xl max-w-2xl shadow-inner w-full">
                                <h4 class="text-xs font-black uppercase tracking-wider text-blue-400 flex items-center gap-1.5 mb-1.5">
                                    <span class="text-sm">🔒</span> Instant Digital Delivery
                                </h4>
                                <p class="text-xs text-gray-400 font-medium leading-normal">
                                    <span class="text-white font-bold">Purchase & Get Instant Download Access.</span> This digital product is currently locked. As soon as your payment is confirmed, you will get immediate access to download the complete file.
                                </p>
                            </div>

                            <div class="w-full space-y-5">

                                <!-- QUANTITY -->
                                <div class="space-y-2 max-w-[160px]">
                                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">
                                        Quantity
                                    </label>

                                    <input type="number"
                                        name="quantity"
                                        class="w-full bg-slate-950 text-white font-bold text-center text-sm border border-white/10 rounded-xl px-4 py-3.5 outline-none focus:border-blue-500/50 transition h-[52px]"
                                        min="1"
                                        value="1"
                                        readonly>
                                </div>

                                <!-- BUTTON ROW -->
                                <div class="flex flex-wrap items-center gap-4 w-full">

                                    <button type="submit"
                                        class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm px-10 rounded-xl transition duration-300 shadow-lg shadow-blue-600/10 flex items-center justify-center gap-2 h-[52px] whitespace-nowrap cursor-pointer">
                                        <span>🛒</span>
                                        <span>Add To Cart</span>
                                    </button>

                                    <a href="books"
                                        class="text-center bg-white/5 hover:bg-white/10 border border-white/10 text-gray-300 font-semibold text-xs px-8 rounded-xl transition duration-200 flex items-center justify-center h-[52px] whitespace-nowrap">
                                        Back to Core Library
                                    </a>

                                </div>

                            </div>

                        </form>

                    <?php endif; ?>
                </div>

            </div>

        </div>
    </main>

    <?php include 'inc/footer.php'; ?>

</body>

</html>