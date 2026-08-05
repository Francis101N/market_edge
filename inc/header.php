<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

include('connection/connect.php');

if (!isset($_SESSION['cart_id'])) {
  $_SESSION['cart_id'] = session_id();
}

$session_id = $_SESSION['cart_id'];

// 1. Fetch Cart Count safely using Prepared Statements
$stmt = $db->prepare("SELECT COUNT(*) AS total_items FROM cart WHERE session_id = ?");
$stmt->bind_param("s", $session_id);
$stmt->execute();
$res = $stmt->get_result();
$row = $res ? $res->fetch_assoc() : null;
$cart_count = (int) ($row['total_items'] ?? 0);
$stmt->close();

// 2. Determine Active Page (Normalizes 'index' or 'home')
$currentPage = basename($_SERVER['SCRIPT_NAME'], '.php');
if ($currentPage === 'index') {
  $currentPage = 'home'; // Standardize index to home for comparison
}

// 3. Check Active Books Count
$totalBooks = 0;
$bookCountQuery = mysqli_query($db, "SELECT COUNT(*) as total FROM books");
if ($bookCountQuery) {
  $bookCountRow = mysqli_fetch_assoc($bookCountQuery);
  $totalBooks = (int) ($bookCountRow['total'] ?? 0);
}
?>

<nav class="sticky top-0 z-50 bg-[#020617]/80 backdrop-blur-md border-b border-white/5 px-6 py-4">
  <div class="max-w-7xl mx-auto flex items-center justify-between">

    <!-- Logo -->
    <a href="home">
      <img src="./images/market-edgeLOGO-removebg-preview.png" alt="MarketEdge Logo" class="object-contain" style="width: 300px;">
    </a>

    <!-- Desktop Navigation -->
    <div class="hidden md:flex items-center gap-8 text-sm font-medium">
      <a href="home" class="<?= $currentPage == 'home' ? 'text-white border-b-2 border-blue-500 pb-1' : 'text-gray-400 hover:text-white transition-colors' ?>">Home</a>
      <a href="about" class="<?= $currentPage == 'about' ? 'text-white border-b-2 border-blue-500 pb-1' : 'text-gray-400 hover:text-white transition-colors' ?>">About Us</a>

      <?php if ($totalBooks > 0): ?>
        <a href="books" class="<?= $currentPage == 'books' ? 'text-white border-b-2 border-blue-500 pb-1' : 'text-gray-400 hover:text-white transition-colors' ?>">
          Business Blueprints
        </a>
      <?php endif; ?>

      <a href="dashboards" class="<?= $currentPage == 'dashboards' ? 'text-white border-b-2 border-blue-500 pb-1' : 'text-gray-400 hover:text-white transition-colors' ?>">Bundle Packages</a>
      <a href="contact" class="<?= $currentPage == 'contact' ? 'text-white border-b-2 border-blue-500 pb-1' : 'text-gray-400 hover:text-white transition-colors' ?>">Contact</a>
    </div>

    <!-- Actions (Cart & Mobile Menu Toggle) -->
    <div class="flex items-center gap-4">

      <a href="cart" class="relative p-2 <?= $currentPage == 'cart' ? 'text-blue-400' : 'text-gray-400 hover:text-white' ?> transition-colors group">
        <svg class="w-6 h-6 transform group-hover:scale-105 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
        </svg>

        <?php if ($cart_count > 0): ?>
          <span class="absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-black w-4.5 h-4.5 rounded-full flex items-center justify-center border-2 border-[#020617] animate-pulse">
            <?= $cart_count ?>
          </span>
        <?php endif; ?>
      </a>

      <button onclick="toggleMobileMenu()" class="md:hidden p-2 text-gray-400 hover:text-white transition-colors focus:outline-none" aria-label="Toggle Menu">
        <svg id="menuIcon" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
        </svg>
      </button>

    </div>
  </div>

  <!-- Mobile Drawer -->
  <div id="mobileDrawer" class="hidden md:hidden absolute top-full left-0 w-full bg-[#020617] border-b border-white/5 px-6 py-6 space-y-4 shadow-2xl transition-all duration-300">
    <a href="home" class="block text-sm font-medium py-2 transition-colors border-b border-white/5 <?= $currentPage == 'home' ? 'text-blue-400 font-bold' : 'text-gray-400 hover:text-white' ?>">Home</a>
    <a href="about" class="block text-sm font-medium py-2 transition-colors border-b border-white/5 <?= $currentPage == 'about' ? 'text-blue-400 font-bold' : 'text-gray-400 hover:text-white' ?>">About Us</a>

    <?php if ($totalBooks > 0): ?>
      <a href="books" class="block text-sm font-medium py-2 transition-colors border-b border-white/5 <?= $currentPage == 'books' ? 'text-blue-400 font-bold' : 'text-gray-400 hover:text-white' ?>">
        Business Blueprints
      </a>
    <?php endif; ?>

    <a href="dashboards" class="block text-sm font-medium py-2 transition-colors border-b border-white/5 <?= $currentPage == 'dashboards' ? 'text-blue-400 font-bold' : 'text-gray-400 hover:text-white' ?>">Bundle Packages</a>
    <a href="contact" class="block text-sm font-medium py-2 transition-colors <?= $currentPage == 'contact' ? 'text-blue-400 font-bold' : 'text-gray-400 hover:text-white' ?>">Contact</a>
  </div>
</nav>

<script>
  function toggleMobileMenu() {
    const drawer = document.getElementById('mobileDrawer');
    const icon = document.getElementById('menuIcon');

    if (drawer.classList.contains('hidden')) {
      drawer.classList.remove('hidden');
      icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />';
    } else {
      drawer.classList.add('hidden');
      icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />';
    }
  }
</script>