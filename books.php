<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library | MarketEdge</title>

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

    <section class="relative overflow-hidden pt-20 pb-12 px-8">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[500px] h-[400px] bg-blue-600/10 rounded-full blur-[130px] -z-10"></div>

        <div class="max-w-7xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 mb-4">
                <span class="text-[10px] font-black tracking-[0.2em] text-blue-400 uppercase">Knowledge Base</span>
            </div>
            <h1 class="text-4xl md:text-5xl font-black tracking-tight text-white mb-4">
                Browse All <span class="text-gradient">Books & Systems</span>
            </h1>
            <p class="text-gray-400 text-sm md:text-base max-w-xl mx-auto">
                Discover world-class financial playbooks, computational tools, and execution strategies curated for modern operations.
            </p>
        </div>
    </section>

    <section class="py-8 px-8 max-w-7xl mx-auto">
        <div class="card-glass p-5 rounded-2xl border border-white/5 shadow-xl">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">

                <div class="md:col-span-5 relative">
                    <input type="text" name="search" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" class="w-full bg-slate-950 text-white text-sm border border-white/10 rounded-xl px-4 py-3 outline-none focus:border-blue-500/50 placeholder-gray-500 transition" placeholder="Search books by title...">
                </div>

                <div class="md:col-span-3">
                    <select name="price" class="w-full bg-slate-950 text-gray-300 text-sm border border-white/10 rounded-xl px-4 py-3 outline-none focus:border-blue-500/50 transition cursor-pointer">
                        <option value="">All Prices</option>
                        <option value="low" <?php if (isset($_GET['price']) && $_GET['price'] == 'low') echo 'selected'; ?>>Below ₦15,000</option>
                        <option value="mid" <?php if (isset($_GET['price']) && $_GET['price'] == 'mid') echo 'selected'; ?>>₦15,000 - ₦20,000</option>
                        <option value="high" <?php if (isset($_GET['price']) && $_GET['price'] == 'high') echo 'selected'; ?>>Above ₦20,000</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm py-3 rounded-xl transition duration-200 shadow-lg shadow-blue-600/10">
                        Apply Filter
                    </button>
                </div>

                <div class="md:col-span-2">
                    <a href="books.php" class="block w-full text-center bg-white/5 hover:bg-white/10 border border-white/10 text-gray-300 font-semibold text-sm py-3 rounded-xl transition duration-200">
                        Reset
                    </a>
                </div>

            </form>
        </div>
    </section>

    <!-- PRODUCTS -->
    <section class="py-24 px-8 max-w-7xl mx-auto">

        <?php
        include('connection/connect.php');

        $search = isset($_GET['search']) ? mysqli_real_escape_string($db, $_GET['search']) : '';
        $price_filter = isset($_GET['price']) ? $_GET['price'] : '';

        $sql = "SELECT * FROM books WHERE 1=1";

        if (!empty($search)) {
            $sql .= " AND name LIKE '%$search%'";
        }

        if (!empty($price_filter)) {
            if ($price_filter == 'low')  $sql .= " AND price < 15000";
            if ($price_filter == 'mid')  $sql .= " AND price BETWEEN 15000 AND 20000";
            if ($price_filter == 'high') $sql .= " AND price > 20000";
        }

        $sql .= " ORDER BY id DESC";
        $query = mysqli_query($db, $sql);

        if (mysqli_num_rows($query) > 0) {
        ?>

            <!-- 3 COLUMNS ON DESKTOP -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                <?php while ($row = mysqli_fetch_assoc($query)) { ?>

                    <div class="card-glass rounded-2xl p-5 hover:border-blue-500/50 transition duration-300 group flex flex-col justify-between shadow-xl">

                        <!-- IMAGE -->
                        <div class="aspect-[4/3] bg-slate-800/40 rounded-xl mb-4 overflow-hidden relative">

                            <?php if (!empty($row['image'])) { ?>
                                <img src="./cooladmin/uploads/<?php echo htmlspecialchars($row['image']); ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                    alt="<?php echo htmlspecialchars($row['name']); ?>">
                            <?php } else { ?>
                                <img src="./images/default-book.jpg"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                    alt="System Image">
                            <?php } ?>

                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                        </div>

                        <!-- LABEL -->
                        <div class="mb-2">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-blue-400">
                                MarketEdge System
                            </span>
                        </div>

                        <!-- TITLE -->
                        <h3 class="text-sm font-bold text-white group-hover:text-blue-400 transition leading-snug">
                            <?php echo htmlspecialchars($row['name']); ?>
                        </h3>

                        <!-- DESCRIPTION -->
                        <p class="text-[11px] text-gray-400 mt-2 leading-relaxed line-clamp-3">
                            <?php echo strip_tags(substr($row['description'], 0, 120)); ?>...
                        </p>

                        <!-- FOOTER -->
                        <div class="mt-6 flex justify-between items-center pt-4 border-t border-white/5">

                            <span class="font-black text-white text-base">
                                ₦ <?php echo number_format($row['price']); ?>
                            </span>

                            <a href="book-details?id=<?php echo base64_encode($row['id']); ?>"
                                class="text-[10px] uppercase font-black tracking-wider text-gray-300 border border-gray-700 px-3.5 py-2 rounded-lg hover:bg-white hover:text-black transition duration-200">
                                View Book
                            </a>

                        </div>

                    </div>

                <?php } ?>

            </div>

        <?php } else { ?>

            <div class="text-center py-20 border border-dashed border-white/10 rounded-[2rem] max-w-lg mx-auto card-glass">

                <span class="text-3xl block mb-3">📘</span>
                <h5 class="text-base font-semibold text-gray-300">
                    No Books Found
                </h5>

                <p class="text-xs text-gray-500 mt-1">
                    No books match your current filter configuration.
                </p>

            </div>

        <?php } ?>

    </section>

    <?php include 'inc/footer.php'; ?>

</body>

</html>