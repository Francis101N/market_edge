<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MarketEdge | Control Your Business</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #020617;
            color: white;
        }

        .hero-gradient {
            background: radial-gradient(circle at 50% 50%, #1e293b 0%, #020617 100%);
        }

        .text-gradient {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .card-glass {
            background: rgba(30, 41, 59, 0.5);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logo-bar {
            background-color: #ffffff;
        }
    </style>
</head>

<body class="overflow-x-hidden">

    <?php include 'inc/header.php'; ?>

       <section class="relative overflow-hidden bg-[#020617] pt-16 pb-24 px-8 lg:px-12">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-blue-600/10 rounded-full blur-[120px] -z-10"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-indigo-600/10 rounded-full blur-[120px] -z-10"></div>

        <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-16 items-center">
            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 mb-6">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-500"></span>
                    </span>
                    <span class="text-[10px] font-bold tracking-widest text-blue-400 uppercase">
                        Smart Financial Systems Available
                    </span>
                </div>

                <h1 class="text-5xl md:text-6xl font-black tracking-tight leading-[1.1] text-white">
                    Control Your Business. <br>
                    Control Your
                    <span class="bg-gradient-to-r from-blue-400 via-blue-500 to-indigo-400 bg-clip-text text-transparent">
                        Results.
                    </span>
                </h1>

                <p class="mt-8 text-gray-400 text-lg md:text-xl leading-relaxed max-w-xl">
                    Premium financial systems, dashboards, and execution tools designed for entrepreneurs, SMES, agencies, and consultants.
                </p>

                <div class="mt-10 flex flex-wrap items-center gap-5">
                    <a href="books" class="group relative px-8 py-4 bg-blue-600 hover:bg-blue-500 text-white rounded-xl font-bold text-sm transition-all duration-300 shadow-[0_0_20px_rgba(37,99,235,0.3)] hover:shadow-[0_0_30px_rgba(37,99,235,0.5)] flex items-center gap-3 inline-flex">
                        Business Blueprints
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>

                    <a href="dashboards" class="px-8 py-4 bg-white/5 hover:bg-white/10 text-white border border-white/10 rounded-xl font-bold text-sm transition-all backdrop-blur-sm flex items-center gap-3 inline-flex">
                        Bundle Packages
                        <span class="text-gray-400 group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                </div>

                <div class="mt-16 border-t border-white/5 pt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-[10px] text-gray-500 uppercase tracking-[0.2em] font-bold">

                    <!-- Digital Download -->
                    <div class="flex items-center gap-2 hover:text-blue-400 transition-colors duration-200 sm:shrink-0">
                        <svg class="w-4 h-4 shrink-0 text-blue-500/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>Digital Download</span>
                    </div>

                    <!-- Instant Access -->
                    <div class="flex items-center gap-2 hover:text-blue-400 transition-colors duration-200 sm:shrink-0">
                        <svg class="w-4 h-4 shrink-0 text-amber-500/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M13 10V3L4 14h7v7l9-11h-7z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>Instant Access</span>
                    </div>

                    <!-- Practical & Easy to use -->
                    <div class="flex items-center gap-2 hover:text-blue-400 transition-colors duration-200 sm:shrink-0">
                        <svg class="w-4 h-4 shrink-0 text-emerald-500/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span>Practical & Easy to Use</span>
                    </div>

                </div>
            </div>

            <div class="relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>

                <div class="relative bg-[#0b1120] rounded-2xl border border-white/10 overflow-hidden shadow-2xl">
                    <div class="flex items-center gap-1.5 px-4 py-3 border-b border-white/5 bg-white/5">
                        <div class="w-2.5 h-2.5 rounded-full bg-red-500/20"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-yellow-500/20"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-green-500/20"></div>
                    </div>

                    <img src="./images/hero-dashboard.jpg" alt="MarketEdge Dashboard" class="w-full h-auto object-cover transform transition-transform duration-700 group-hover:scale-[1.02]">
                </div>
            </div>
        </div>
    </section>

    <div class="px-8 -mt-12 relative top-20 z-20">
        <div class="max-w-7xl mx-auto bg-white rounded-[2.5rem] py-10 px-10 md:px-16 shadow-2xl border border-gray-100">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <div class="lg:col-span-4 text-center lg:text-left pe-1" style="border-right: 2px solid #3b82f6;">
                    <h3 class="font-bold text-gray-900 leading-tight">
                        Trusted by entrepreneurs and businesses across Africa
                    </h3>
                </div>

                <div class="lg:col-span-8 flex flex-wrap justify-center lg:justify-between items-center gap-x-8 gap-y-8 grayscale opacity-70 hover:grayscale-0 transition-all duration-500">

                    <div class="h-6 md:h-8 flex items-center">
                        <img src="./images/dangote-logo.jpg" alt="Dangote Logo" class="h-full w-auto object-contain">
                    </div>

                    <div class="h-5 md:h-7 flex items-center">
                        <img src="./images/access-logo.jpg" alt="Access Bank Logo" class="h-full w-auto object-contain">
                    </div>

                    <div class="h-6 md:h-8 flex items-center">
                        <img src="./images/zenith-logo.png" alt="Zenith Bank Logo" class="h-full w-auto object-contain">
                    </div>

                    <div class="h-5 md:h-7 flex items-center">
                        <img src="./images/gtco.svg" alt="GTCO Logo" class="h-full w-auto object-contain">
                    </div>

                    <div class="h-6 md:h-8 flex items-center">
                        <img src="./images/png-clipart-first-bank-of-nigeria-central-bank-of-nigeria-financial-institution-bank-text-logo.png" alt="FirstBank Logo" class="h-full w-auto object-contain">
                    </div>

                    <div class="h-5 md:h-7 flex items-center">
                        <img src="./images/kisspng-nigeria-united-bank-for-africa-logo-financial-serv-untitled-helix-1713949474815.webp" alt="UBA Logo" class="h-full w-auto object-contain">
                    </div>
                </div>

            </div>
        </div>
    </div>


    <br>
    
        <?php
    // Ensure database link is active before execution
    include_once('connection/connect.php');

    // Fetch operational systems metadata ordered by identity hierarchy
    $bookQuery = "SELECT id, name, description, price, image FROM books ORDER BY id DESC LIMIT 5";
    $bookResult = $db->query($bookQuery);
    ?>

    <?php if ($bookResult && $bookResult->num_rows > 0): ?>

        <section class="py-20 px-8 bg-white ">

            <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-start sm:items-end mb-12 gap-4">

                <div>
                    <p class="text-blue-500 text-xs font-bold uppercase tracking-widest mb-2">
                        Featured Library Books
                    </p>

                    <h2 class="text-3xl font-bold text-slate-900">
                        Premium Digital Library
                    </h2>

                    <p class="text-gray-500 text-sm mt-1">
                        Get instant download access to industry-leading books to sharpen your business mind.
                    </p>
                </div>

                <a href="books"
                    class="text-sm text-slate-700 border border-gray-300 px-5 py-2.5 rounded-xl hover:bg-blue-900 hover:text-white transition flex items-center gap-2 whitespace-nowrap">
                    Browse All Books <span>→</span>
                </a>

            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6 max-w-7xl mx-auto">

                <?php while ($book = $bookResult->fetch_assoc()): ?>

                    <!-- CARD -->
                    <div class="bg-white border border-gray-200 rounded-xl p-5 hover:border-blue-500 hover:shadow-lg transition cursor-pointer group flex flex-col justify-between">

                        <div>

                            <!-- IMAGE -->
                            <div class="aspect-video bg-gray-100 rounded-lg mb-4 overflow-hidden relative border border-gray-200">

                                <?php if (!empty($book['image']) && file_exists('./cooladmin/uploads/' . $book['image'])): ?>

                                    <img src="./cooladmin/uploads/<?php echo htmlspecialchars($book['image']); ?>"
                                        class="w-full h-full object-contain scale-125 group-hover:scale-135 transition duration-300"
                                        alt="<?php echo htmlspecialchars($book['name']); ?>">

                                <?php else: ?>

                                    <div class="absolute inset-0 flex items-center justify-center bg-gray-50">
                                        <span class="text-xs text-gray-400 font-medium">
                                            No Image Available
                                        </span>
                                    </div>

                                <?php endif; ?>

                            </div>

                            <!-- TITLE -->
                            <h3 class="text-sm font-bold leading-tight text-slate-900 group-hover:text-blue-600 transition-colors">
                                <?php echo htmlspecialchars($book['name']); ?>
                            </h3>

                            <!-- DESCRIPTION -->
                            <p class="text-[11px] text-gray-600 mt-2 line-clamp-2">
                                <?php echo htmlspecialchars($book['description']); ?>
                            </p>

                        </div>

                        <!-- FOOTER -->
                        <div class="mt-6 flex justify-between items-center pt-4 border-t border-gray-100">

                            <span class="font-bold text-slate-900 tracking-tight">
                                ₦ <?php echo number_format($book['price']); ?>
                            </span>

                            <a href="book-details?id=<?php echo base64_encode($book['id']); ?>"
                                class="text-[10px] uppercase font-bold text-gray-600 border border-gray-300 px-3 py-1.5 rounded hover:bg-slate-900 hover:text-white hover:border-slate-900 transition text-center">
                                View Book
                            </a>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        </section>

    <?php endif; ?>
    
    <section class="py-20 px-8 bg-white">

        <div class="max-w-7xl mx-auto">

            <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-6 mb-12">

                <div class="max-w-2xl">
                    <p class="text-blue-500 text-xs font-bold uppercase tracking-widest mb-2">
                        Featured Systems
                    </p>

                    <h2 class="text-3xl font-bold text-slate-900">
                        Premium Business Systems
                    </h2>

                    <p class="text-gray-500 text-sm mt-2">
                        Professional tools built to help you manage, track, and grow your business with clarity.
                    </p>
                </div>

                <div class="w-full md:w-auto shrink-0">
                    <a href="dashboards"
                        class="sm:inline-block text-sm text-slate-700 border border-gray-300 px-5 py-2.5 rounded-xl hover:bg-blue-900 hover:text-white transition text-center whitespace-nowrap">
                        View All Systems →
                    </a>
                </div>

            </div>

            <?php
            include_once('connection/connect.php');

            $systemQuery = "SELECT id, title, description, price, img FROM systems ORDER BY id DESC LIMIT 5";
            $systemResult = $db->query($systemQuery);
            ?>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">

                <?php if ($systemResult && $systemResult->num_rows > 0): ?>

                    <?php while ($system = $systemResult->fetch_assoc()): ?>

                        <!-- CARD -->
                        <div class="bg-white border border-gray-200 rounded-xl p-5 hover:shadow-lg hover:border-blue-400 transition cursor-pointer group flex flex-col justify-between">

                            <div>

                                <!-- IMAGE -->
                                <div class="aspect-video bg-gray-100 rounded-lg mb-4 overflow-hidden relative border border-gray-200">

                                    <?php if (!empty($system['img']) && file_exists('./cooladmin/uploads/' . $system['img'])): ?>

                                        <img src="./cooladmin/uploads/<?php echo htmlspecialchars($system['img']); ?>"
                                            class="w-full h-full object-contain scale-125 group-hover:scale-135 transition duration-300"
                                            alt="<?php echo htmlspecialchars($system['title']); ?>">

                                    <?php else: ?>

                                        <div class="absolute inset-0 flex items-center justify-center bg-gray-50">
                                            <span class="text-xs text-gray-400 font-medium">
                                                No Image Available
                                            </span>
                                        </div>

                                    <?php endif; ?>

                                </div>

                                <!-- TITLE -->
                                <h3 class="text-sm font-bold leading-tight text-slate-900 group-hover:text-blue-600 transition-colors">
                                    <?php echo htmlspecialchars($system['title']); ?>
                                </h3>

                                <!-- DESCRIPTION -->
                                <p class="text-[11px] text-gray-600 mt-2 line-clamp-2">
                                    <?php echo htmlspecialchars($system['description']); ?>
                                </p>

                            </div>

                            <!-- FOOTER -->
                            <div class="mt-6 flex justify-between items-center pt-4 border-t border-gray-100">

                                <span class="font-bold text-slate-900 tracking-tight">
                                    $<?php echo number_format($system['price']); ?>
                                </span>

                                <a href="system-details?id=<?php echo base64_encode($system['id']); ?>"
                                    class="text-[10px] uppercase font-bold text-gray-600 border border-gray-300 px-3 py-1.5 rounded hover:bg-slate-900 hover:text-white hover:border-slate-900 transition">
                                    View Product
                                </a>

                            </div>

                        </div>

                    <?php endwhile; ?>

                <?php else: ?>

                    <div class="col-span-1 sm:col-span-2 lg:col-span-5 p-12 text-center bg-white border border-gray-200 rounded-xl">

                        <span class="text-xl block mb-2">ðŸ“¦</span>

                        <h4 class="text-xs font-bold uppercase tracking-wider text-gray-500">
                            No active system modules found
                        </h4>

                        <!-- <p class="text-[11px] text-gray-400 mt-1 max-w-xs mx-auto">
                            Systems database array is currently empty or pending configuration upload.
                        </p> -->

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </section>

    <section class="relative bg-[#020617] text-white overflow-hidden py-20 px-6 sm:px-12 md:px-16 lg:px-24">
        <div class="absolute top-1/2 left-1/4 -translate-y-1/2 w-[600px] h-[500px] bg-blue-600/10 rounded-full blur-[140px] pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

            <div class="lg:col-span-5 relative w-full flex items-center justify-center min-h-[280px] sm:min-h-[380px] md:min-h-[440px]">

                <div class="w-[82%] aspect-[16/10] bg-slate-900 rounded-xl border border-white/10 shadow-2xl relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-600/20 via-slate-950 to-slate-950 p-4 flex flex-col justify-between">
                        <div class="flex items-center justify-between border-b border-white/5 pb-2">
                            <div class="w-12 h-2 bg-slate-700 rounded"></div>
                            <div class="flex gap-1.5">
                                <div class="w-2 h-2 rounded-full bg-slate-800"></div>
                                <div class="w-2 h-2 rounded-full bg-slate-800"></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-2 flex-1 mt-3">
                            <div class="col-span-2 bg-slate-900/80 rounded-lg border border-white/5 p-2 flex flex-col justify-between">
                                <div class="w-1/2 h-2 bg-blue-500/30 rounded"></div>
                                <div class="h-12 bg-gradient-to-t from-blue-500/10 to-transparent rounded border-b border-blue-500/20 mt-2"></div>
                            </div>
                            <div class="bg-slate-900/80 rounded-lg border border-white/5 p-2 space-y-2">
                                <div class="w-3/4 h-2 bg-slate-700 rounded"></div>
                                <div class="w-1/2 h-1.5 bg-slate-800 rounded"></div>
                                <div class="w-2/3 h-1.5 bg-slate-800 rounded"></div>
                            </div>
                        </div>
                        <div class="h-10 bg-slate-900/40 rounded-lg border border-white/5 mt-2"></div>
                    </div>
                </div>

                <div class="absolute bottom-0 left-0 w-[55%] aspect-[16/10] bg-slate-950 rounded-lg border border-white/15 shadow-2xl overflow-hidden transform -translate-b-2 hover:scale-[1.02] transition duration-300">
                    <div class="absolute inset-0 bg-gradient-to-tr from-slate-950 via-slate-900 to-blue-900/20 p-3">
                        <div class="flex gap-1 mb-2">
                            <div class="w-1.5 h-1.5 rounded-full bg-red-500/40"></div>
                            <div class="w-1.5 h-1.5 rounded-full bg-yellow-500/40"></div>
                        </div>
                        <div class="space-y-1.5">
                            <div class="h-3 w-1/3 bg-slate-800 rounded"></div>
                            <div class="grid grid-cols-2 gap-1.5 pt-1">
                                <div class="h-10 bg-slate-800/50 rounded border border-white/5"></div>
                                <div class="h-10 bg-slate-800/50 rounded border border-white/5"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="absolute bottom-2 right-[2%] w-[20%] aspect-[9/19] bg-[#090d16] rounded-[20px] border-[3px] border-slate-800 shadow-2xl overflow-hidden transform hover:translate-y-[-4px] transition duration-300">
                    <div class="absolute top-0 inset-x-0 h-4 bg-black flex justify-center items-center">
                        <div class="w-8 h-2 bg-slate-900 rounded-full"></div>
                    </div>
                    <div class="absolute inset-0 pt-5 px-1.5 space-y-2 bg-gradient-to-b from-blue-950/30 to-slate-950">
                        <div class="h-6 bg-slate-900/90 border border-white/5 rounded-md"></div>
                        <div class="h-12 bg-slate-900/90 border border-white/5 rounded-md"></div>
                        <div class="h-12 bg-slate-900/90 border border-white/5 rounded-md"></div>
                    </div>
                </div>

            </div>

            <div class="lg:col-span-7 space-y-6">
                <div>
                    <span class="text-xs font-black tracking-[0.25em] text-blue-500 uppercase block mb-3">
                        Why MarketEdge?
                    </span>
                    <h2 class="text-2xl sm:text-3xl md:text-4xl font-black tracking-tight text-white leading-tight">
                        Systems That Drive Clarity, Control & Growth
                    </h2>
                    <p class="text-gray-400 text-sm md:text-base mt-3 max-w-2xl font-medium">
                        MarketEdge systems are designed to help you operate like a professional institution.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-6 pt-4">

                    <div class="flex flex-row items-start gap-4 group">
                        <div class="w-12 h-12 rounded-full border border-blue-500/20 bg-blue-600/5 flex items-center justify-center text-blue-400 shadow-inner shrink-0 group-hover:border-blue-500/40 group-hover:bg-blue-600/10 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <h4 class="text-sm font-bold text-white tracking-tight group-hover:text-blue-400 transition-colors">
                                Financial Visibility
                            </h4>
                            <p class="text-gray-400 text-xs leading-relaxed">
                                Know your numbers clearly and make confident decisions.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-row items-start gap-4 group">
                        <div class="w-12 h-12 rounded-full border border-blue-500/20 bg-blue-600/5 flex items-center justify-center text-blue-400 shadow-inner shrink-0 group-hover:border-blue-500/40 group-hover:bg-blue-600/10 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <h4 class="text-sm font-bold text-white tracking-tight group-hover:text-blue-400 transition-colors">
                                Execution Discipline
                            </h4>
                            <p class="text-gray-400 text-xs leading-relaxed">
                                Track tasks, milestones, and business performance.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-row items-start gap-4 group">
                        <div class="w-12 h-12 rounded-full border border-blue-500/20 bg-blue-600/5 flex items-center justify-center text-blue-400 shadow-inner shrink-0 group-hover:border-blue-500/40 group-hover:bg-blue-600/10 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <h4 class="text-sm font-bold text-white tracking-tight group-hover:text-blue-400 transition-colors">
                                Smart Decision Systems
                            </h4>
                            <p class="text-gray-400 text-xs leading-relaxed">
                                Use data, reports, and dashboards to reduce guesswork.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-row items-start gap-4 group">
                        <div class="w-12 h-12 rounded-full border border-blue-500/20 bg-blue-600/5 flex items-center justify-center text-blue-400 shadow-inner shrink-0 group-hover:border-blue-500/40 group-hover:bg-blue-600/10 transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9" />
                            </svg>
                        </div>
                        <div class="space-y-1">
                            <h4 class="text-sm font-bold text-white tracking-tight group-hover:text-blue-400 transition-colors">
                                Built for African Markets
                            </h4>
                            <p class="text-gray-400 text-xs leading-relaxed">
                                Systems tailored for local business realities and currency.
                            </p>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-8 mb-12 relative top-36 z-20">
        <div class="bg-white rounded-2xl py-12 px-4 sm:px-8 grid grid-cols-2 lg:grid-cols-4 gap-x-4 gap-y-8 sm:gap-8 text-black shadow-xl border border-gray-100">

            <div class="flex flex-row items-center gap-3 sm:gap-4 group justify-start">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 shadow-sm shrink-0 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div class="space-y-0.5">
                    <div class="text-2xl sm:text-3xl font-extrabold text-blue-600 tracking-tight">5,000+</div>
                    <div class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-wider block max-w-[160px] leading-tight">Entrepreneurs Empowered</div>
                </div>
            </div>

            <div class="flex flex-row items-center gap-3 sm:gap-4 group justify-start">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 shadow-sm shrink-0 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                </div>
                <div class="space-y-0.5">
                    <div class="text-2xl sm:text-3xl font-extrabold text-blue-600 tracking-tight">20k+</div>
                    <div class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-wider block max-w-[160px] leading-tight">Systems Downloaded</div>
                </div>
            </div>

            <div class="flex flex-row items-center gap-3 sm:gap-4 group justify-start">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 shadow-sm shrink-0 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14-10V4a2 2 0 00-2-2H5a2 2 0 00-2 2v7m16 0a2 2 0 012 2v3a2 2 0 01-2 2H5a2 2 0 01-2-2v-3a2 2 0 012-2" />
                    </svg>
                </div>
                <div class="space-y-0.5">
                    <div class="text-2xl sm:text-3xl font-extrabold text-blue-600 tracking-tight">30+</div>
                    <div class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-wider block max-w-[160px] leading-tight">Business Categories</div>
                </div>
            </div>

            <div class="flex flex-row items-center gap-3 sm:gap-4 group justify-start">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 shadow-sm shrink-0 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h2a2 2 0 002-2V7.5a2.5 2.5 0 012.5-2.5h.065m-2.417 13.064A8.001 8.001 0 1120.477 7.5a8.001 8.001 0 01-7.324 11.064z" />
                    </svg>
                </div>
                <div class="space-y-0.5">
                    <div class="text-2xl sm:text-3xl font-extrabold text-blue-600 tracking-tight">15+</div>
                    <div class="text-[9px] sm:text-[10px] font-bold text-gray-400 uppercase tracking-wider block max-w-[160px] leading-tight">Countries Reached</div>
                </div>
            </div>

        </div>
    </section>


    <br><br>
    <section class="py-20 px-8 bg-white">

        <div class="text-center mb-16">
            <h5 class="font-bold text-xs text-blue-600 uppercase tracking-[0.2em] pb-2">
                WHAT ARE CUSTOMERS SAY
            </h5>

            <h2 class="text-3xl font-bold text-slate-900 tracking-tight">
                Trusted by Entrepreneurs & Business Owners
            </h2>

            <p class="text-gray-500 text-sm max-w-2xl mx-auto mt-4">
                Businesses and professionals rely on MarketEdge systems to improve execution, financial visibility, and operational control.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- CARD -->
            <div class="bg-white border border-gray-200 rounded-2xl p-8 shadow-sm hover:shadow-lg transition duration-300 flex flex-col justify-between relative">

                <span class="text-6xl text-blue-100 font-serif absolute top-2 left-4 select-none">â€œ</span>

                <p class="text-sm text-gray-600 leading-relaxed mb-8 italic relative z-10">
                    "MarketEdge gave my business structure and visibility. The financial systems transformed how we monitor expenses and daily operations."
                </p>

                <div class="flex items-center gap-3 pt-4 border-t border-gray-100">

                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm">
                        TA
                    </div>

                    <div>
                        <div class="text-sm font-bold text-slate-900">
                            Tunde A.
                        </div>

                        <div class="text-[10px] text-gray-500 uppercase tracking-wider font-semibold">
                            CEO, Tech Ventures
                        </div>
                    </div>

                </div>

            </div>

            <!-- CARD -->
            <div class="bg-white border border-gray-200 rounded-2xl p-8 shadow-sm hover:shadow-lg transition duration-300 flex flex-col justify-between relative">

                <span class="text-6xl text-blue-100 font-serif absolute top-2 left-4 select-none">â€œ</span>

                <p class="text-sm text-gray-600 leading-relaxed mb-8 italic relative z-10">
                    "The business systems simplified our workflow and helped us manage team performance and project execution more efficiently."
                </p>

                <div class="flex items-center gap-3 pt-4 border-t border-gray-100">

                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm">
                        CN
                    </div>

                    <div>
                        <div class="text-sm font-bold text-slate-900">
                            Chidi N.
                        </div>

                        <div class="text-[10px] text-gray-500 uppercase tracking-wider font-semibold">
                            Managing Partner, Edge Digital
                        </div>
                    </div>

                </div>

            </div>

            <!-- CARD -->
            <div class="bg-white border border-gray-200 rounded-2xl p-8 shadow-sm hover:shadow-lg transition duration-300 flex flex-col justify-between relative">

                <span class="text-6xl text-blue-100 font-serif absolute top-2 left-4 select-none">â€œ</span>

                <p class="text-sm text-gray-600 leading-relaxed mb-8 italic relative z-10">
                    "The financial planning tools gave us clarity for forecasting, budgeting, and making smarter long-term business decisions."
                </p>

                <div class="flex items-center gap-3 pt-4 border-t border-gray-100">

                    <div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-sm">
                        FO
                    </div>

                    <div>
                        <div class="text-sm font-bold text-slate-900">
                            Funmi O.
                        </div>

                        <div class="text-[10px] text-gray-500 uppercase tracking-wider font-semibold">
                            Co-Founder, Brass Logistics
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="max-w-7xl mx-auto px-8 py-20 text-center border-t border-white/5">
        <h2 class="text-4xl font-bold mb-6">Ready to Take Control of Your Business?</h2>

        <p class="text-gray-400 max-w-2xl mx-auto mb-10">
            Get access to premium systems that help you manage money, execute projects, and grow with confidence.
        </p>

        <div class="flex justify-center gap-4">

            <a href="dashboards"
                class="bg-blue-600 hover:bg-blue-500 transition px-8 py-3 rounded-md font-bold text-sm text-white inline-flex items-center">
                Shop Systems
            </a>

            <a href="books"
                class="bg-slate-800 hover:bg-slate-700 border border-gray-700 transition px-8 py-3 rounded-md font-bold text-sm text-white inline-flex items-center">
                Get Premium Books
            </a>

        </div>
    </section>

    <?php include 'inc/footer.php'; ?>

</body>

</html>