<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | MarketEdge</title>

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

    <section class="relative overflow-hidden pt-24 pb-28 px-8">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[500px] h-[400px] bg-blue-600/10 rounded-full blur-[140px] -z-10"></div>

        <div class="max-w-4xl mx-auto text-center relative z-10">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-500/10 border border-blue-500/20 mb-6">
                <span class="text-[10px] font-black tracking-[0.2em] text-blue-400 uppercase">Support Desk</span>
            </div>
            <h1 class="text-4xl md:text-6xl font-black tracking-tight text-white">
                Connect With <span class="text-gradient">MarketEdge</span>
            </h1>
            <p class="mt-6 text-gray-400 text-sm md:text-base leading-relaxed max-w-xl mx-auto">
                Have questions regarding order checkouts, account setups, or enterprise partnerships? Drop a line and our system desk will review it.
            </p>
        </div>
    </section>

    <section class="pb-24 px-8 -mt-12 relative z-10 max-w-6xl mx-auto">
        <div class="card-glass rounded-[2rem] overflow-hidden border border-white/5 shadow-2xl grid grid-cols-1 lg:grid-cols-12">

            <div class="lg:col-span-5 bg-gradient-to-br from-slate-900 to-blue-950 p-8 md:p-12 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-white/5 relative overflow-hidden">
                <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-blue-500/10 rounded-full blur-[80px]"></div>

                <div class="relative z-10 space-y-10">
                    <div>
                        <h3 class="text-xl font-bold text-white tracking-tight">Get In Touch</h3>
                        <p class="text-xs text-gray-400 mt-2 leading-relaxed">
                            We bridge operational gaps globally. Connect with our dedicated support node through any channel.
                        </p>
                    </div>

                    <div class="space-y-6">

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-sm flex-shrink-0">
                                📍
                            </div>
                            <div>
                                <h6 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Office Node</h6>
                                <p class="text-sm text-white mt-1">Lagos, Nigeria</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-sm flex-shrink-0">
                                ✉
                            </div>
                            <div>
                                <h6 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Secure Email</h6>
                                <p class="text-sm text-white mt-1">info@marketedgee.com</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-sm flex-shrink-0">
                                📞
                            </div>
                            <div>
                                <h6 class="text-xs font-bold text-gray-400 uppercase tracking-wider">Direct Hotline</h6>
                                <p class="text-sm text-white mt-1"> 08133775956 </p>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="relative z-10 flex items-center gap-3 mt-12 pt-6 border-t border-white/5">
                    <a href="#" class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-sm text-gray-400 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition duration-200">f</a>
                    <a href="#" class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-sm text-gray-400 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition duration-200">ig</a>
                    <a href="#" class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-sm text-gray-400 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition duration-200">𝕏</a>
                    <a href="#" class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 flex items-center justify-center text-sm text-gray-400 hover:bg-blue-600 hover:text-white hover:border-blue-600 transition duration-200">in</a>
                </div>
            </div>

            <div class="lg:col-span-7 p-8 md:p-12 bg-slate-950/40 backdrop-blur-sm">
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-white tracking-tight">Send Us A Message</h2>
                    <p class="text-xs text-gray-400 mt-1">Fill out the matrix parameters below and our support team will get back to you shortly.</p>
                </div>

                <form action="proc_contact" method="POST" class="space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div class="space-y-2">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Full Name</label>
                            <input type="text" name="fullname" class="w-full bg-slate-950 text-white text-sm border border-white/10 rounded-xl px-4 py-3.5 outline-none focus:border-blue-500/50 transition" placeholder="John Doe" required>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Email Address</label>
                            <input type="email" name="email" class="w-full bg-slate-950 text-white text-sm border border-white/10 rounded-xl px-4 py-3.5 outline-none focus:border-blue-500/50 transition" placeholder="name@domain.com" required>
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Phone Number</label>
                            <input type="text" name="phone" class="w-full bg-slate-950 text-white text-sm border border-white/10 rounded-xl px-4 py-3.5 outline-none focus:border-blue-500/50 transition" placeholder="+234...">
                        </div>

                        <div class="space-y-2">
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Subject Directive</label>
                            <select name="subject" class="w-full bg-slate-950 text-gray-300 text-sm border border-white/10 rounded-xl px-4 py-3.5 outline-none focus:border-blue-500/50 transition cursor-pointer" required>
                                <option value="">Select Subject</option>
                                <option>General Inquiry</option>
                                <option>Book Support</option>
                                <option>Order Issue</option>
                                <option>Partnership</option>
                            </select>
                        </div>

                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Message</label>
                        <textarea name="message" rows="4" class="w-full bg-slate-950 text-white text-sm border border-white/10 rounded-xl px-4 py-3.5 outline-none focus:border-blue-500/50 transition resize-none" placeholder="Write your context logs here..." required></textarea>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-500 text-white font-bold text-sm px-8 py-4 rounded-xl transition duration-300 shadow-lg shadow-blue-600/10 flex items-center justify-center gap-2">
                            <span>Send Message</span>
                            <span>→</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </section>

    <section class="py-16 px-8 max-w-7xl mx-auto border-t border-white/5">
        <div class="text-center mb-12">
            <h2 class="text-2xl font-bold tracking-tight text-white">Operational Nodes Available</h2>
            <p class="text-xs text-gray-500 mt-1">We are tuned to support every step of your digital asset integration pathway.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="card-glass p-6 rounded-2xl border border-white/5 flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-lg mb-4">
                        📚
                    </div>
                    <h5 class="text-sm font-bold text-white tracking-tight">System Guidance</h5>
                    <p class="text-[11px] text-gray-400 mt-2 leading-relaxed">
                        Need assistance configuring financial tools or accessing premium file formats? Our node drops instant structural assistance.
                    </p>
                </div>
            </div>

            <div class="card-glass p-6 rounded-2xl border border-white/5 flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-lg mb-4">
                        📦
                    </div>
                    <h5 class="text-sm font-bold text-white tracking-tight">Order Fulfillment</h5>
                    <p class="text-[11px] text-gray-400 mt-2 leading-relaxed">
                        Encountered a friction variable during transaction clearance or direct download paths? We troubleshoot checkout issues instantly.
                    </p>
                </div>
            </div>

            <div class="card-glass p-6 rounded-2xl border border-white/5 flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-blue-500/10 border border-blue-500/20 flex items-center justify-center text-lg mb-4">
                        💼
                    </div>
                    <h5 class="text-sm font-bold text-white tracking-tight">Enterprise Scaling</h5>
                    <p class="text-[11px] text-gray-400 mt-2 leading-relaxed">
                        We welcome strategic scale partnerships with global financial publishers, schools, and incubation agencies.
                    </p>
                </div>
            </div>

        </div>
    </section>

    <?php include 'inc/footer.php'; ?>

</body>

</html>