<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | MarketEdge Digital Library</title>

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

<body class="overflow-x-hidden">

    <?php include 'inc/header.php'; ?>

    <section class="relative overflow-hidden pt-24 pb-16 px-8">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[500px] h-[500px] bg-blue-600/10 rounded-full blur-[140px] -z-10"></div>

        <div class="max-w-4xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 mb-6">
                <span class="text-[10px] font-black tracking-[0.2em] text-blue-400 uppercase">
                    About MarketEdge™
                </span>
            </div>

            <h1 class="text-4xl md:text-6xl font-black tracking-tight leading-[1.1] text-white">
                Simplifying Decisions. <br>
                <span class="text-gradient">Maximizing Results.</span>
            </h1>

            <p class="mt-6 text-gray-400 text-base md:text-lg leading-relaxed max-w-2xl mx-auto">
                MarketEdge™ is a financial intelligence platform that helps entrepreneurs and professionals optimize resources and make smarter business decisions with clarity and confidence.
            </p>
        </div>
    </section>

    <section class="py-16 px-8 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <div class="lg:col-span-5 relative group">
                <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-[2rem] blur opacity-20"></div>
                <div class="relative bg-[#0b1120] rounded-[2rem] border border-white/10 overflow-hidden shadow-2xl">
                    <img src="./images/hero-dashboard.jpg" alt="MarketEdge Digital Systems" class="w-full h-auto object-cover min-h-[350px]">
                </div>
            </div>

            <div class="lg:col-span-7 space-y-6 lg:pl-6 text-center lg:text-left">
                <p class="text-blue-500 text-xs font-bold uppercase tracking-widest">
                    The MarketEdge™ Platform
                </p>

                <h2 class="text-3xl font-bold text-white tracking-tight">
                    What We Do
                </h2>

                <p class="text-gray-400 text-sm md:text-base leading-relaxed">
                    MarketEdge™ is designed to help individuals and businesses simplify financial management, improve operational efficiency, and make smarter decisions through practical digital systems and execution-focused tools.
                </p>

                <p class="text-gray-400 text-sm md:text-base leading-relaxed">
                    Our platform delivers easy-to-use frameworks, templates, dashboards, and resource optimization systems built for real-world application — empowering entrepreneurs, freelancers, project managers, and professionals to move from uncertainty to clarity with confidence.
                </p>
            </div>

        </div>
    </section>
    <br><br>

    <section class="py-16 px-8 max-w-7xl mx-auto">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- MISSION CARD -->
            <div class="card-glass rounded-[2.5rem] py-12 px-8 md:px-10 border border-white/5 relative overflow-hidden">

                <div class="absolute -bottom-24 -left-24 w-72 h-72 bg-blue-600/5 rounded-full blur-[80px]"></div>

                <div class="relative z-10">

                    <p class="text-blue-500 text-xs font-bold uppercase tracking-widest mb-3">
                        Our Mission
                    </p>

                    <h2 class="text-3xl font-bold text-white mb-6">
                        Simplifying Financial & Operational Decisions
                    </h2>

                    <p class="text-gray-300 text-base md:text-lg leading-relaxed">
                        To simplify financial and resource management by providing powerful, easy-to-use digital systems that help individuals, entrepreneurs, and professionals make clear, confident, and profitable decisions.
                    </p>

                </div>

            </div>

            <!-- VISION CARD -->
            <div class="card-glass rounded-[2.5rem] py-12 px-8 md:px-10 border border-white/5 relative overflow-hidden">

                <div class="absolute -top-24 -right-24 w-72 h-72 bg-indigo-600/5 rounded-full blur-[80px]"></div>

                <div class="relative z-10">

                    <p class="text-indigo-400 text-xs font-bold uppercase tracking-widest mb-3">
                        Our Vision
                    </p>

                    <h2 class="text-3xl font-bold text-white mb-6">
                        Building the Future of Practical Financial Intelligence
                    </h2>

                    <p class="text-gray-300 text-base md:text-lg leading-relaxed">
                        To become the leading global platform for practical financial intelligence, empowering people everywhere with systems and tools that deliver clarity, control, and measurable business results.
                    </p>

                </div>

            </div>

        </div>

    </section>

    <section class="bg-[#030712] text-white py-24 px-4 sm:px-8 lg:px-12 relative overflow-hidden">
        <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-emerald-500/5 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-1/4 w-[500px] h-[500px] bg-blue-600/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-xs font-bold tracking-[0.2em] text-blue-400 uppercase bg-blue-500/10 px-3 py-1.5 rounded-full border border-emerald-500/20">
                    Tailored Financial Architecture
                </span>
                <h2 class="text-3xl sm:text-4xl font-black uppercase tracking-tight mt-6 leading-tight">
                    Built For Those Who Command <br class="hidden sm:inline">
                    <span class="bg-gradient-to-r from-blue-400 to-blue-500 bg-clip-text text-transparent">Capital & Operations</span>
                </h2>
                <p class="text-gray-400 mt-4 text-base font-medium">
                    Whether you are driving local growth, scaling a startup, or protecting cross-border investments, MarketEdge™ aligns with your operational reality.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white/[0.02] border border-white/10 rounded-2xl p-6 hover:border-blue-500/30 transition-all duration-300 group hover:bg-white/[0.04]">
                    <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-5 group-hover:bg-blue-500/20 transition-colors">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 <PASSWORD>12 <PASSWORD> c-2.998 <PASSWORD>-<PASSWORD> -<PASSWORD> -<PASSWORD> -<PASSWORD> -<PASSWORD> m<PASSWORD> A9.<PASSWORD> <PASSWORD>.<PASSWORD> <PASSWORD>.<PASSWORD> " />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold uppercase tracking-wider text-white">Entrepreneurs</h3>
                    <p class="text-xs text-blue-400 font-semibold mt-1 tracking-wide">Founders & Small Businesses</p>
                    <p class="text-gray-400 text-xs mt-3 leading-relaxed">Kill decision paralysis. Stop leaks, model pricing accurately, and run automated cash-flow dashboards built for growth.</p>
                </div>

                <div class="bg-white/[0.02] border border-white/10 rounded-2xl p-6 hover:border-blue-500/30 transition-all duration-300 group hover:bg-white/[0.04]">
                    <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-5 group-hover:bg-blue-500/20 transition-colors">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25M19.5 3H4.5A1.5 1.5 0 003 4.5v10.5A1.5 1.5 0 004.5 16h15a1.5 1.5 0 001.5-1.5V4.5A1.5 1.5 0 0019.5 3z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold uppercase tracking-wider text-white">Remote Operators</h3>
                    <p class="text-xs text-blue-400 font-semibold mt-1 tracking-wide">Freelancers & Independent Pros</p>
                    <p class="text-gray-400 text-xs mt-3 leading-relaxed">Streamline dynamic personal-to-corporate expense channels and gain ironclad clarity on true net profitability.</p>
                </div>

                <div class="bg-white/[0.02] border border-white/10 rounded-2xl p-6 hover:border-blue-500/30 transition-all duration-300 group hover:bg-white/[0.04]">
                    <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-5 group-hover:bg-blue-500/20 transition-colors">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold uppercase tracking-wider text-white">Project Leaders</h3>
                    <p class="text-xs text-blue-400 font-semibold mt-1 tracking-wide">Project & Budget Managers</p>
                    <p class="text-gray-400 text-xs mt-3 leading-relaxed">Allocate resources accurately, protect project margins, track live ROI, and eliminate hidden operational friction.</p>
                </div>

                <div class="bg-white/[0.02] border border-white/10 rounded-2xl p-6 hover:border-blue-500/30 transition-all duration-300 group hover:bg-white/[0.04]">
                    <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center mb-5 group-hover:bg-blue-500/20 transition-colors">
                        <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.214.016c1.572.118 3.29-.115 4.65-1.018a4.497 4.497 0 001.636-3.664c0-1.289-.478-2.518-1.423-3.414M12 6.182c-1.572-.118-3.29.115-4.65 1.018A4.497 4.497 0 005.714 10.86c0 1.29.478 2.518 1.423 3.414m5.241-8.093c.174-.117.38-.187.603-.187h2.25c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125v-1.5z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-bold uppercase tracking-wider text-white">Diaspora</h3>
                    <p class="text-xs text-blue-400 font-semibold mt-1 tracking-wide">Cross-Border Investors</p>
                    <p class="text-gray-400 text-xs mt-3 leading-relaxed">Deploy capital into remote entities with maximum visibility using strict cross-border viability risk scorecards.</p>
                </div>

            </div>

            <div class="mt-12 bg-white/[0.02] border border-white/5 rounded-xl p-5 flex flex-wrap items-center justify-between gap-4 text-center sm:text-left">
                <span class="text-[11px] font-bold tracking-[0.15em] text-gray-500 uppercase">Also configured for:</span>
                <div class="flex flex-wrap gap-4 md:gap-8 justify-center text-xs font-bold text-gray-300 uppercase tracking-wider">
                    <span class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Finance Professionals</span>
                    <span class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Startup Co-Founders</span>
                    <span class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Operations Directors</span>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-[#020617] text-white py-24 px-4 sm:px-8 lg:px-12 border-b border-white/5 relative overflow-hidden">
        <div class="absolute top-0 right-1/4 w-[500px] h-[500px] bg-blue-500/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto grid lg:grid-cols-12 gap-16 items-start relative z-10">

            <div class="lg:col-span-5 lg:sticky lg:top-28">
                <span class="text-xs font-extrabold tracking-[0.2em] text-blue-400 uppercase">
                    System Capabilities
                </span>
                <h2 class="text-3xl md:text-4xl font-black uppercase tracking-tight text-white mt-4 leading-tight">
                    No More Blind Spots.<br>
                    No More Leakage.
                </h2>
                <p class="text-slate-400 mt-4 text-sm font-medium leading-relaxed">
                    Overcomplicated financial tools lead to decision paralysis and hidden losses. MarketEdge™ strips away the confusion to replace structural friction with absolute operational command.
                </p>

                <div class="mt-8 space-y-3.5">
                    <div class="flex items-center gap-3 bg-red-500/5 border border-red-500/10 rounded-xl p-3.5">
                        <span class="text-red-400 bg-red-950/50 border border-red-500/20 w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold">✕</span>
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-300">Eliminates Hidden Losses & Inefficiencies</span>
                    </div>
                    <div class="flex items-center gap-3 bg-red-500/5 border border-red-500/10 rounded-xl p-3.5">
                        <span class="text-red-400 bg-red-950/50 border border-red-500/20 w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold">✕</span>
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-300">Cures Financial Ambiguity & Blind Spots</span>
                    </div>
                    <div class="flex items-center gap-3 bg-blue-500/5 border border-blue-500/10 rounded-xl p-3.5">
                        <span class="text-blue-400 bg-blue-950/50 border border-blue-500/20 w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold">✓</span>
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-400">Delivers Real-Time Clarity Engine</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 grid sm:grid-cols-2 gap-6">

                <div class="bg-white/[0.02] rounded-2xl p-6 border border-white/10 hover:border-blue-500/30 transition-all duration-300 group hover:bg-white/[0.04]">
                    <div class="text-xs font-black tracking-widest text-blue-500 uppercase mb-2">01 / Control Architecture</div>
                    <h4 class="text-base font-extrabold uppercase tracking-tight text-white">Financial Control Systems</h4>
                    <div class="mt-4 border-t border-white/5 pt-4 space-y-2.5">
                        <div class="flex items-center justify-between text-xs font-bold text-slate-400 group-hover:text-slate-300 transition-colors">
                            <span>• Budget Allocation Trackers</span>
                            <span class="text-slate-600 group-hover:text-blue-500 group-hover:translate-x-0.5 transform transition-all">→</span>
                        </div>
                        <div class="flex items-center justify-between text-xs font-bold text-slate-400 group-hover:text-slate-300 transition-colors">
                            <span>• Live Cash Flow Dashboards</span>
                            <span class="text-slate-600 group-hover:text-blue-500 group-hover:translate-x-0.5 transform transition-all">→</span>
                        </div>
                        <div class="flex items-center justify-between text-xs font-bold text-slate-400 group-hover:text-slate-300 transition-colors">
                            <span>• Dynamic Profit Calculators</span>
                            <span class="text-slate-600 group-hover:text-blue-500 group-hover:translate-x-0.5 transform transition-all">→</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white/[0.02] rounded-2xl p-6 border border-white/10 hover:border-blue-500/30 transition-all duration-300 group hover:bg-white/[0.04]">
                    <div class="text-xs font-black tracking-widest text-blue-500 uppercase mb-2">02 / Modeling & Intel</div>
                    <h4 class="text-base font-extrabold uppercase tracking-tight text-white">Business Decision Tools</h4>
                    <div class="mt-4 border-t border-white/5 pt-4 space-y-2.5">
                        <div class="flex items-center justify-between text-xs font-bold text-slate-400 group-hover:text-slate-300 transition-colors">
                            <span>• Dynamic Pricing Models</span>
                            <span class="text-slate-600 group-hover:text-blue-500 group-hover:translate-x-0.5 transform transition-all">→</span>
                        </div>
                        <div class="flex items-center justify-between text-xs font-bold text-slate-400 group-hover:text-slate-300 transition-colors">
                            <span>• Investment Return Yield Engines</span>
                            <span class="text-slate-600 group-hover:text-blue-500 group-hover:translate-x-0.5 transform transition-all">→</span>
                        </div>
                        <div class="flex items-center justify-between text-xs font-bold text-slate-400 group-hover:text-slate-300 transition-colors">
                            <span>• Market Viability Scorecards</span>
                            <span class="text-slate-600 group-hover:text-blue-500 group-hover:translate-x-0.5 transform transition-all">→</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white/[0.02] rounded-2xl p-6 border border-white/10 hover:border-blue-500/30 transition-all duration-300 group hover:bg-white/[0.04]">
                    <div class="text-xs font-black tracking-widest text-blue-500 uppercase mb-2">03 / Yield Mechanics</div>
                    <h4 class="text-base font-extrabold uppercase tracking-tight text-white">Resource Optimization</h4>
                    <div class="mt-4 border-t border-white/5 pt-4 space-y-2.5">
                        <div class="flex items-center justify-between text-xs font-bold text-slate-400 group-hover:text-slate-300 transition-colors">
                            <span>• Project Budgeting Frameworks</span>
                            <span class="text-slate-600 group-hover:text-blue-500 group-hover:translate-x-0.5 transform transition-all">→</span>
                        </div>
                        <div class="flex items-center justify-between text-xs font-bold text-slate-400 group-hover:text-slate-300 transition-colors">
                            <span>• Granular Expense Control Systems</span>
                            <span class="text-slate-600 group-hover:text-blue-500 group-hover:translate-x-0.5 transform transition-all">→</span>
                        </div>
                        <div class="flex items-center justify-between text-xs font-bold text-slate-400 group-hover:text-slate-300 transition-colors">
                            <span>• High-Precision ROI Trackers</span>
                            <span class="text-slate-600 group-hover:text-blue-500 group-hover:translate-x-0.5 transform transition-all">→</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white/[0.02] rounded-2xl p-6 border border-white/10 hover:border-blue-500/30 transition-all duration-300 group hover:bg-white/[0.04]">
                    <div class="text-xs font-black tracking-widest text-blue-500 uppercase mb-2">04 / Security Framework</div>
                    <h4 class="text-base font-extrabold uppercase tracking-tight text-white">Risk & Protection</h4>
                    <div class="mt-4 border-t border-white/5 pt-4 space-y-2.5">
                        <div class="flex items-center justify-between text-xs font-bold text-slate-400 group-hover:text-slate-300 transition-colors">
                            <span>• Financial Risk Modeling Kits</span>
                            <span class="text-slate-600 group-hover:text-blue-500 group-hover:translate-x-0.5 transform transition-all">→</span>
                        </div>
                        <div class="flex items-center justify-between text-xs font-bold text-slate-400 group-hover:text-slate-300 transition-colors">
                            <span>• Legal + Liability Compliance Kits</span>
                            <span class="text-slate-600 group-hover:text-blue-500 group-hover:translate-x-0.5 transform transition-all">→</span>
                        </div>
                        <div class="flex items-center justify-between text-xs font-bold text-slate-400 group-hover:text-slate-300 transition-colors">
                            <span>• Internal Fraud Prevention Audits</span>
                            <span class="text-slate-600 group-hover:text-blue-500 group-hover:translate-x-0.5 transform transition-all">→</span>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <section class="py-16 px-8 max-w-7xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div class="card-glass p-8 rounded-2xl border border-white/5 flex flex-col justify-between hover:border-blue-500/30 transition duration-300 group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-blue-600/10 border border-blue-500/20 flex items-center justify-center text-xl mb-6 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                        📚
                    </div>
                    <h5 class="text-base font-bold text-white tracking-tight">Decision-Driven Frameworks</h5>
                    <p class="text-xs text-gray-400 mt-3 leading-relaxed">
                        Every resource in our ecosystem is carefully structured and curated to deliver practical, real-world execution systems — not theory.
                    </p>
                </div>
            </div>

            <div class="card-glass p-8 rounded-2xl border border-white/5 flex flex-col justify-between hover:border-blue-500/30 transition duration-300 group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-blue-600/10 border border-blue-500/20 flex items-center justify-center text-xl mb-6 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                        ⚡
                    </div>
                    <h5 class="text-base font-bold text-white tracking-tight">Instant Digital Access</h5>
                    <p class="text-xs text-gray-400 mt-3 leading-relaxed">
                        No delays, no logistics friction. Once payment is confirmed, users immediately gain secure access to their digital resources anywhere in the world.
                    </p>
                </div>
            </div>

            <div class="card-glass p-8 rounded-2xl border border-white/5 flex flex-col justify-between hover:border-blue-500/30 transition duration-300 group">
                <div>
                    <div class="w-12 h-12 rounded-xl bg-blue-600/10 border border-blue-500/20 flex items-center justify-center text-xl mb-6 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                        🔒
                    </div>
                    <h5 class="text-base font-bold text-white tracking-tight">Secure Global Infrastructure</h5>
                    <p class="text-xs text-gray-400 mt-3 leading-relaxed">
                        Built on a reliable and scalable digital architecture designed to ensure safe payments, protected content delivery, and smooth user experience.
                    </p>
                </div>
            </div>

        </div>
    </section>

    <section class="max-w-7xl mx-auto px-8 py-20 text-center border-t border-white/5 relative">

        <div class="absolute bottom-0 right-1/4 w-80 h-80 bg-blue-600/5 rounded-full blur-[100px] -z-10"></div>

        <h2 class="text-3xl md:text-4xl font-bold tracking-tight mb-4">
            Ready to Transform Your Decision-Making?
        </h2>

        <p class="text-gray-400 max-w-xl mx-auto mb-10 text-sm md:text-base">
            Access powerful, execution-focused digital systems designed to improve clarity, optimize resources, and accelerate measurable results in your business and personal projects.
        </p>

        <div class="flex flex-wrap justify-center items-center gap-4">

            <a href="dashboards"
                class="bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm px-8 py-4 rounded-xl transition duration-300 shadow-[0_0_20px_rgba(37,99,235,0.2)] hover:shadow-[0_0_30px_rgba(37,99,235,0.4)]">
                Explore Business Systems
            </a>

            <a href="books"
                class="bg-white/5 hover:bg-white/10 border border-white/10 text-white font-bold text-sm px-8 py-4 rounded-xl transition duration-300">
                Browse Digital Library
            </a>

        </div>

    </section>

    <?php include 'inc/footer.php'; ?>

</body>

</html>