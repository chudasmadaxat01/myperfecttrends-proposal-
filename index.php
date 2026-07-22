<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Growth & Digital Marketing Proposal</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <!-- Canvas Confetti -->
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&family=Outfit:wght@400..900&family=Dancing+Script:wght@700&display=swap');

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #080c14;
            color: #f1f5f9;
        }

        h1, h2, h3, .font-heading {
            font-family: 'Outfit', sans-serif;
        }

        .font-signature {
            font-family: 'Dancing Script', cursive;
        }

        /* Glassmorphism panel effect */
        .glass-box {
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.5);
        }

        /* Glowing border on hover */
        .glass-card-interactive {
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .glass-card-interactive:hover {
            transform: translateY(-4px) scale(1.01);
            border-color: rgba(56, 189, 248, 0.4);
            box-shadow: 0 20px 35px -10px rgba(56, 189, 248, 0.18);
        }

        /* Ambient Glow Backgrounds */
        #bg-canvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: 0;
        }

        /* Gradient typography */
        .gradient-title {
            background: linear-gradient(135deg, #38bdf8 0%, #c084fc 50%, #f43f5e 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .gradient-emerald {
            background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Pulse glow button */
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 15px rgba(56, 189, 248, 0.4); }
            50% { box-shadow: 0 0 30px rgba(168, 85, 247, 0.7); }
        }
        .animate-glow {
            animation: pulse-glow 3s infinite;
        }

        /* Tab active highlight */
        .tab-btn.active {
            background: rgba(56, 189, 248, 0.15);
            border-color: rgba(56, 189, 248, 0.5);
            color: #38bdf8;
        }

        /* Custom range slider styling */
        input[type=range] {
            accent-color: #38bdf8;
        }
    </style>
</head>
<body class="relative min-h-screen selection:bg-sky-500 selection:text-slate-950 pb-24 overflow-x-hidden">

    <!-- Interactive Background Canvas -->
    <canvas id="bg-canvas"></canvas>

    <!-- Floating Top Progress Bar (No traditional header, pure progress pill) -->
    <div class="fixed top-4 left-1/2 -translate-x-1/2 z-40 max-w-xl w-[92%] glass-box rounded-full px-3 py-2 border border-slate-700/60 shadow-2xl flex items-center justify-between text-xs">
        <div class="flex items-center gap-2 pl-2">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
            <span class="font-bold tracking-wide text-slate-200 hidden sm:inline">Proposal Navigation</span>
        </div>
        <div class="flex items-center gap-1 sm:gap-2 text-[11px] font-semibold">
            <a href="#step-1" class="step-nav-item px-2.5 py-1 rounded-full text-slate-400 hover:text-sky-400 transition-colors" id="nav-step-1">01 Repair</a>
            <a href="#step-2" class="step-nav-item px-2.5 py-1 rounded-full text-slate-400 hover:text-purple-400 transition-colors" id="nav-step-2">02 SEO</a>
            <a href="#step-3" class="step-nav-item px-2.5 py-1 rounded-full text-slate-400 hover:text-pink-400 transition-colors" id="nav-step-3">03 Social</a>
            <a href="#step-4" class="step-nav-item px-2.5 py-1 rounded-full text-slate-400 hover:text-amber-400 transition-colors" id="nav-step-4">04 Pricing</a>
            <a href="#step-5" class="step-nav-item px-2.5 py-1 rounded-full text-slate-400 hover:text-emerald-400 transition-colors" id="nav-step-5">05 Accept</a>
        </div>
    </div>

    <!-- MAIN CONTAINER -->
    <main class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 pt-20 space-y-16">

        <!-- HERO SECTION -->
        <section class="text-center space-y-6 pt-8">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-box border-sky-500/40 text-sky-400 text-xs font-bold uppercase tracking-widest shadow-lg shadow-sky-500/10">
                <i data-lucide="sparkles" class="w-4 h-4 text-sky-400 animate-pulse"></i>
                Interactive Client Strategy Proposal
            </div>

            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight leading-tight">
                Website Growth & <br />
                <span class="gradient-title">Digital Marketing Proposal</span>
            </h1>

            <p class="text-slate-300 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed">
                A structured, 5-step roadmap engineered to optimize your web technical foundation, drive targeted organic search traffic, and scale social engagement.
            </p>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                <a href="#step-1" onclick="playClickSound()" class="px-7 py-3.5 rounded-xl bg-gradient-to-r from-sky-500 to-indigo-600 hover:from-sky-400 hover:to-indigo-500 text-white font-bold text-xs shadow-lg shadow-sky-500/25 transition-all hover:scale-105 flex items-center gap-2">
                    <span>Explore Step-by-Step Strategy</span>
                    <i data-lucide="arrow-down" class="w-4 h-4"></i>
                </a>
                <a href="#step-4" onclick="playClickSound()" class="px-6 py-3.5 rounded-xl glass-box hover:bg-slate-800 text-slate-300 font-bold text-xs border border-slate-700 transition-all flex items-center gap-2">
                    <i data-lucide="calculator" class="w-4 h-4 text-amber-400"></i>
                    <span>Jump to Pricing Calculator</span>
                </a>
            </div>
        </section>

        <!-- STEP 1: WEBSITE MAINTENANCE & REPAIR -->
        <section id="step-1" class="glass-box p-6 sm:p-9 rounded-3xl space-y-6 relative border-sky-500/30">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-5">
                <div class="flex items-center gap-3.5">
                    <span class="w-11 h-11 rounded-2xl bg-sky-500/20 text-sky-400 border border-sky-500/30 flex items-center justify-center text-lg font-black shrink-0 shadow-inner">01</span>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-sky-400 block">Step 1 — Baseline Fixes</span>
                        <h2 class="text-2xl font-bold text-white">Website Maintenance & Repair</h2>
                    </div>
                </div>
                <div class="bg-sky-500/10 border border-sky-500/30 px-4 py-2 rounded-2xl self-start sm:self-auto">
                    <span class="text-[11px] text-slate-400 block font-medium">One-Time Fee</span>
                    <span class="text-2xl font-black text-sky-400">₹10,000</span>
                </div>
            </div>

            <p class="text-sm text-slate-200 leading-relaxed font-medium">
                Keep your website secure, updated, and performing smoothly.
            </p>

            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3 flex items-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-sky-400"></i>
                    What's Included
                </h3>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div class="glass-card-interactive glass-box p-3.5 rounded-xl flex items-center gap-3">
                        <i data-lucide="check" class="w-4 h-4 text-sky-400 shrink-0"></i>
                        <span class="text-xs text-slate-200">Complete website inspection</span>
                    </div>
                    <div class="glass-card-interactive glass-box p-3.5 rounded-xl flex items-center gap-3">
                        <i data-lucide="check" class="w-4 h-4 text-sky-400 shrink-0"></i>
                        <span class="text-xs text-slate-200">Fix website errors and bugs</span>
                    </div>
                    <div class="glass-card-interactive glass-box p-3.5 rounded-xl flex items-center gap-3">
                        <i data-lucide="check" class="w-4 h-4 text-sky-400 shrink-0"></i>
                        <span class="text-xs text-slate-200">Theme and plugin compatibility fixes</span>
                    </div>
                    <div class="glass-card-interactive glass-box p-3.5 rounded-xl flex items-center gap-3">
                        <i data-lucide="check" class="w-4 h-4 text-sky-400 shrink-0"></i>
                        <span class="text-xs text-slate-200">Broken page and layout corrections</span>
                    </div>
                    <div class="glass-card-interactive glass-box p-3.5 rounded-xl flex items-center gap-3">
                        <i data-lucide="check" class="w-4 h-4 text-sky-400 shrink-0"></i>
                        <span class="text-xs text-slate-200">Basic performance improvements</span>
                    </div>
                    <div class="glass-card-interactive glass-box p-3.5 rounded-xl flex items-center gap-3">
                        <i data-lucide="check" class="w-4 h-4 text-sky-400 shrink-0"></i>
                        <span class="text-xs text-slate-200">Mobile responsiveness check</span>
                    </div>
                    <div class="glass-card-interactive glass-box p-3.5 rounded-xl sm:col-span-2 flex items-center gap-3">
                        <i data-lucide="check" class="w-4 h-4 text-sky-400 shrink-0"></i>
                        <span class="text-xs text-slate-200">General maintenance and troubleshooting</span>
                    </div>
                </div>
            </div>

            <!-- Exact Note from PDF -->
            <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-500/20 text-xs text-amber-200/90 leading-relaxed flex items-start gap-3">
                <i data-lucide="info" class="w-5 h-5 text-amber-400 shrink-0 mt-0.5"></i>
                <div>
                    <strong class="text-amber-300">Note:</strong> This package covers maintenance and repairs within your existing website setup. If, in the future, you decide to change the website theme, redesign the website, add premium features, or make any major structural changes, those services will be quoted separately based on the scope of work.
                </div>
            </div>
        </section>

        <!-- STEP 2: E-COMMERCE SEO MANAGEMENT -->
        <section id="step-2" class="glass-box p-6 sm:p-9 rounded-3xl space-y-6 relative border-purple-500/30">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-5">
                <div class="flex items-center gap-3.5">
                    <span class="w-11 h-11 rounded-2xl bg-purple-500/20 text-purple-400 border border-purple-500/30 flex items-center justify-center text-lg font-black shrink-0 shadow-inner">02</span>
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-purple-400 block">Step 2 — Organic Sales Engine</span>
                        <h2 class="text-2xl font-bold text-white">E-Commerce SEO Management</h2>
                    </div>
                </div>
                <div class="bg-purple-500/10 border border-purple-500/30 px-4 py-2 rounded-2xl self-start sm:self-auto">
                    <span class="text-[11px] text-slate-400 block font-medium">Monthly Retainer</span>
                    <span class="text-2xl font-black text-purple-400">₹18,000 <span class="text-xs font-normal text-slate-400">/ Month</span></span>
                </div>
            </div>

            <p class="text-sm text-slate-200 leading-relaxed font-medium">
                A complete SEO solution to improve your website's visibility, organic traffic, and sales.
            </p>

            <!-- SEO Interactive Category Tabs -->
            <div class="space-y-4">
                <div class="flex flex-wrap gap-2 border-b border-slate-800/80 pb-3" id="seo-tabs">
                    <button onclick="switchSeoTab('onpage')" id="tab-onpage" class="tab-btn active px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-700 transition-all flex items-center gap-2">
                        <i data-lucide="file-text" class="w-3.5 h-3.5"></i> On-Page SEO
                    </button>
                    <button onclick="switchSeoTab('technical')" id="tab-technical" class="tab-btn px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-700 text-slate-400 hover:text-slate-200 transition-all flex items-center gap-2">
                        <i data-lucide="cpu" class="w-3.5 h-3.5"></i> Technical SEO
                    </button>
                    <button onclick="switchSeoTab('offpage')" id="tab-offpage" class="tab-btn px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-700 text-slate-400 hover:text-slate-200 transition-all flex items-center gap-2">
                        <i data-lucide="link-2" class="w-3.5 h-3.5"></i> Off-Page SEO
                    </button>
                    <button onclick="switchSeoTab('content')" id="tab-content" class="tab-btn px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-700 text-slate-400 hover:text-slate-200 transition-all flex items-center gap-2">
                        <i data-lucide="newspaper" class="w-3.5 h-3.5"></i> Content Marketing
                    </button>
                    <button onclick="switchSeoTab('deliverables')" id="tab-deliverables" class="tab-btn px-3.5 py-2 rounded-xl text-xs font-bold border border-slate-700 text-slate-400 hover:text-slate-200 transition-all flex items-center gap-2">
                        <i data-lucide="bar-chart-3" class="w-3.5 h-3.5"></i> Monthly Deliverables
                    </button>
                </div>

                <!-- Tab Content 1: On-Page SEO -->
                <div id="seo-content-onpage" class="seo-tab-panel glass-box p-5 rounded-2xl space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-purple-400 flex items-center gap-2">
                        <i data-lucide="search" class="w-4 h-4"></i> On-Page SEO Deliverables
                    </h4>
                    <div class="grid sm:grid-cols-2 gap-2 text-xs text-slate-200">
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Complete website SEO audit</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Keyword research</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Product page optimization</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Category page optimization</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Meta Titles & Meta Descriptions</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Image SEO</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Internal linking</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>URL optimization</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 sm:col-span-2 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Content optimization</div>
                    </div>
                </div>

                <!-- Tab Content 2: Technical SEO -->
                <div id="seo-content-technical" class="seo-tab-panel glass-box p-5 rounded-2xl space-y-3 hidden">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-purple-400 flex items-center gap-2">
                        <i data-lucide="cpu" class="w-4 h-4"></i> Technical SEO Deliverables
                    </h4>
                    <div class="grid sm:grid-cols-2 gap-2 text-xs text-slate-200">
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Website speed optimization</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Mobile optimization</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Crawl error fixes</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Indexing improvements</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>XML Sitemap optimization</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Robots.txt optimization</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Schema implementation</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>Website health monitoring</div>
                    </div>
                </div>

                <!-- Tab Content 3: Off-Page SEO -->
                <div id="seo-content-offpage" class="seo-tab-panel glass-box p-5 rounded-2xl space-y-3 hidden">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-purple-400 flex items-center gap-2">
                        <i data-lucide="link-2" class="w-4 h-4"></i> Off-Page SEO Authority
                    </h4>
                    <div class="grid sm:grid-cols-2 gap-2 text-xs text-slate-200">
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>High-quality backlink building</div>
                        <div class="p-2.5 rounded-lg bg-slate-900/60 flex items-center gap-2.5"><span class="w-1.5 h-1.5 rounded-full bg-purple-400"></
