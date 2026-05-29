<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!-- Tailwind -->
        @vite('resources/css/app.css')
        <title>Wallet Pay</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

{{--        lucide script --}}
        <script src="https://unpkg.com/lucide@latest"></script>


    </head>
    <body class="bg-slate-50 text-slate-800 antialiased selection:bg-blue-500 selection:text-white">

    <header class="bg-blue-500 text-white">
        <nav class="flex justify-between items-center p-4">
            <a href="/" class="text-xl font-bold">Wallet Pay</a>

            <div class="flex gap-4">
                <a href="/login" class="text-sm font-medium">Login</a>
                <a href="/register" class="text-sm font-medium">Register</a>
            </div>

        </nav>
    </header>


    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-gradient-to-b from-blue-50/70 via-white to-white pt-24 pb-20">
        <!-- Ambient Background Glows -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-7xl h-[600px] pointer-events-none opacity-30 mix-blend-multiply blur-3xl">
            <div class="absolute top-12 left-1/4 w-96 h-96 bg-blue-400 rounded-full"></div>
            <div class="absolute top-20 right-1/4 w-96 h-96 bg-indigo-300 rounded-full"></div>
        </div>

        <div class="max-w-6xl mx-auto px-6 relative z-10 text-center">
            <!-- Badge Notification -->
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-50 border border-blue-100 text-blue-600 text-xs font-semibold mb-8 animate-bounce">
                <span class="flex h-2 w-2 rounded-full bg-blue-500"></span>
                WalletPay 2.0 is now live
            </div>

            <!-- Main Heading -->
            <h1 class="text-5xl md:text-6xl font-black tracking-tight text-slate-900 mb-6 max-w-3xl mx-auto leading-[1.15]">
                The smartest way to <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-blue-600">manage & multiply</span> your money.
            </h1>

            <!-- Subtitle -->
            <p class="text-lg md:text-xl text-slate-500 max-w-2xl mx-auto mb-10 font-medium leading-relaxed">
                Pay bills, track expenses, and send money globally with absolute zero hidden fees. WalletPay fits your entire financial life right into your pocket.
            </p>

            <!-- CTAs -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-20">
                <button onclick="location.href='/register'" class="w-full sm:w-auto px-8 py-4 bg-blue-500 text-white font-bold rounded-xl shadow-lg shadow-blue-500/20 hover:bg-blue-600 hover:shadow-xl hover:shadow-blue-500/30 hover:-translate-y-0.5 transition-all duration-200">
                    Get Started Free
                </button>
                <button class="w-full sm:w-auto px-8 py-4 bg-white text-slate-700 font-bold rounded-xl border border-slate-200 shadow-sm hover:bg-slate-50 hover:text-slate-900 transition-all duration-200 flex items-center justify-center gap-2 group">
                    Watch Demo
                    <i data-lucide="play" class="w-4 h-4 text-blue-500 fill-blue-500 group-hover:scale-110 transition-transform"></i>
                </button>
            </div>

            <!-- Social Proof / Trust Badges -->
            <div class="border-t border-slate-100 pt-10">
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-6">Trusted by over 5 million users worldwide</p>
                <div class="flex flex-wrap items-center justify-center gap-8 md:gap-16 opacity-40 grayscale contrast-200">
                    <span class="font-black text-xl tracking-tight">TechCrunch</span>
                    <span class="font-black text-xl tracking-tight">FORBES</span>
                    <span class="font-black text-xl tracking-tight">Bloomberg</span>
                    <span class="font-black text-xl tracking-tight">WIRED</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Grid Section -->
    <section class="py-20 bg-slate-50">
        <div class="max-w-6xl mx-auto px-6">

            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight mb-4">Everything you need from a modern wallet.</h2>
                <p class="text-slate-500 font-medium">Stop bouncing between banking apps. WalletPay does it all seamlessly.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow duration-300 group">
                    <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center mb-6 group-hover:bg-blue-500 group-hover:text-white transition-colors duration-300">
                        <i data-lucide="zap" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Lightning Fast Transfers</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Send funds across borders in seconds. No intermediate banks, no processing delays, just instant payouts.</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow duration-300 group">
                    <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center mb-6 group-hover:bg-blue-500 group-hover:text-white transition-colors duration-300">
                        <i data-lucide="shield-check" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Bank-Grade Security</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Your account is fortified with end-to-end encryption, biometric locks, and proactive fraud-detection systems.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white p-8 rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow duration-300 group">
                    <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center mb-6 group-hover:bg-blue-500 group-hover:text-white transition-colors duration-300">
                        <i data-lucide="bar-chart-3" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Smart Analytics</h3>
                    <p class="text-slate-500 text-sm leading-relaxed">Get automated insights into your monthly spending habits with beautiful charts that help you save more.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- Final Call to Action -->
    <section class="py-16 bg-white">
        <div class="max-w-5xl mx-auto px-6">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-3xl p-8 md:p-12 text-white text-center relative overflow-hidden shadow-xl shadow-blue-500/20">
                <!-- Floating shapes -->
                <div class="absolute -right-16 -bottom-16 w-64 h-64 bg-blue-400/20 rounded-full blur-2xl"></div>
                <div class="absolute -left-16 -top-16 w-64 h-64 bg-white/10 rounded-full blur-2xl"></div>

                <div class="relative z-10 max-w-xl mx-auto">
                    <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight mb-4">Ready to upgrade your wallet?</h2>
                    <p class="text-blue-100 mb-8 font-medium">Join millions of users who trust WalletPay daily. Sign up takes less than 3 minutes.</p>
                    <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                        <input type="email" placeholder="Enter your email address" class="w-full sm:w-64 px-4 py-3 rounded-xl text-slate-800 bg-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-300 text-sm font-medium">
                        <button class="w-full sm:w-auto px-6 py-3 bg-slate-900 text-white font-bold rounded-xl hover:bg-slate-800 transition-colors duration-200 text-sm whitespace-nowrap">
                            Get Invited
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Initialize Lucide Icons -->
    <script>
        lucide.createIcons();
    </script>
    </body>
</html>
