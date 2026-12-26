<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $siteName = config('app.name', 'HComicx');
        $siteBaseUrl = rtrim(config('app.url', url('/')), '/');
        $seoTitle = trim($__env->yieldContent('title', $siteName . ' - Read Hentai Comics, Manhwa 18+ and Adult Manga Online'));
        $seoDescription = trim($__env->yieldContent('meta_description', 'Read free hentai comics, uncensored manhwa 18+, adult manga, doujinshi, and colored webtoons online in English with a fast OLED dark-mode reader.'));
        $seoKeywords = trim($__env->yieldContent('meta_keywords', 'hentai comics, read hentai manga online, manhwa 18+, adult manhwa, uncensored manhwa, colored hentai webtoons, doujinshi reader, hentai webtoon, free manga18, porn comics, 18+ comics online, english translation, dark mode comic reader'));
        $seoRobots = trim($__env->yieldContent('meta_robots', 'index,follow'));
        $seoCanonical = trim($__env->yieldContent('canonical', url()->current()));
        $seoImage = trim($__env->yieldContent('meta_image', asset('favicon.ico')));
        $seoType = trim($__env->yieldContent('meta_type', 'website'));
        $websiteSchema = [
            "\x40context" => 'https://schema.org',
            "\x40type" => 'WebSite',
            'name' => $siteName,
            'url' => $siteBaseUrl . '/',
            'potentialAction' => [
                "\x40type" => 'SearchAction',
                'target' => $siteBaseUrl . '/?s={search_term_string}',
                'query-input' => 'required name=search_term_string',
            ],
        ];
    @endphp
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="6a97888e-site-verification" content="3d37227def435240d619687b44de39d2">
    <meta name="juicyads-site-verification" content="c724473a213a7bfe2a7d996e7559be79">
    <meta name="robots" content="{{ $seoRobots }}">
    <meta name="theme-color" content="#09090b">
    <meta name="rating" content="adult">
    <link rel="canonical" href="{{ $seoCanonical }}">
    <link rel="alternate" type="application/rss+xml" title="{{ $siteName }} sitemap" href="{{ rtrim($siteBaseUrl, '/') }}/sitemap.xml">
    <meta property="og:locale" content="en_US">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:type" content="{{ $seoType }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:image" content="{{ $seoImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoImage }}">
    <script type="application/ld+json">
    {!! json_encode($websiteSchema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
    </script>
    @if(config('juicyads.enabled') && config('juicyads.head_code'))
        {!! config('juicyads.head_code') !!}
    @endif
    @stack('head')
    <!-- Preconnects for Faster Mobile Load -->
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://poweredby.jads.co">
    <link rel="dns-prefetch" href="https://js.juicyads.com">
    <!-- Compiled Production Tailwind CSS (Zero Runtime JS Overhead) -->
    @vite(['resources/css/app.css'])
    <!-- Non-Blocking Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"></noscript>
    <!-- Google Font Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet"></noscript>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #09090b;
            color: #f4f4f5;
            letter-spacing: -0.01em;
        }
        /* Custom deep dark sleek scrollbar */
        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }
        ::-webkit-scrollbar-track {
            background: #09090b;
        }
        ::-webkit-scrollbar-thumb {
            background: #27272a;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #e11d48;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#09090b] text-zinc-100 min-h-screen flex flex-col selection:bg-rose-600 selection:text-white">

    <!-- Top Loading Progress Indicator (Instant Visual Feedback) -->
    <div id="globalNavProgress" class="fixed top-0 left-0 h-1 bg-gradient-to-r from-rose-600 via-rose-500 to-red-400 z-50 transition-all duration-300 opacity-0 pointer-events-none" style="width: 0%;"></div>

    <!-- Top Navigation Bar (Clean, Highly Readable, No Dropdown) -->
    <nav class="sticky top-0 z-40 bg-[#0c0c0e]/95 backdrop-blur-md border-b border-zinc-800/90 shadow-xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-3 sm:gap-6">
                
                <!-- Logo & Brand (High Contrast, Bold) -->
                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('comic.index') }}" class="flex items-center gap-2.5 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-rose-600 to-red-700 flex items-center justify-center shadow-lg shadow-rose-950/50 group-hover:scale-105 transition-transform">
                            <i class="fa-solid fa-book-skull text-white text-lg"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xl sm:text-2xl font-black tracking-tight text-white group-hover:text-rose-500 transition-colors">HComicx</span>
                            <span class="text-[10px] uppercase font-bold tracking-widest text-zinc-400 -mt-1 hidden sm:block">Comic Reader</span>
                        </div>
                    </a>
                </div>

                <!-- Search Input Bar (Spacious, Legible, Responsive) -->
                <div class="flex-1 max-w-lg">
                    <form action="{{ route('comic.index') }}" method="GET" class="relative">
                        <div class="relative flex items-center">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 text-zinc-400 text-sm pointer-events-none"></i>
                            <input type="text" name="s" value="{{ request('s') }}" placeholder="Search any comic title..." 
                                class="w-full bg-zinc-900 text-white pl-10 pr-20 py-2 sm:py-2.5 text-xs sm:text-sm rounded-xl border border-zinc-800 focus:border-rose-600 focus:ring-1 focus:ring-rose-600/30 focus:outline-none transition-all placeholder:text-zinc-500 font-medium">
                            <button type="submit" class="absolute right-1.5 px-3 py-1 sm:py-1.5 bg-rose-600 hover:bg-rose-500 text-xs font-bold rounded-lg text-white shadow transition-colors">
                                Search
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Right Actions: Simple Refresh Button (No Dropdowns!) -->
                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('comic.index', ['refresh' => 1]) }}" 
                       title="Refresh Comics"
                       class="px-3 py-2 bg-zinc-900 hover:bg-zinc-800 border border-zinc-800 text-zinc-300 hover:text-white rounded-xl text-xs font-bold transition-colors flex items-center gap-2">
                        <i class="fa-solid fa-arrows-rotate text-rose-500"></i>
                        <span class="hidden sm:inline">Refresh</span>
                    </a>
                </div>

            </div>
        </div>
    </nav>

    <!-- Alert Notices -->
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="p-4 rounded-xl bg-red-950/60 border border-red-800/80 text-red-300 text-sm flex items-center gap-3">
                <i class="fa-solid fa-triangle-exclamation text-base text-red-400"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Top Banner Ad Zone (Always Visible Fixed Top Center, Dismissible) -->
    @if(config('juicyads.enabled') && (config('juicyads.top_banner') || config('juicyads.mobile_banner')))
    <div class="ad-dismissible fixed top-14 sm:top-16 left-1/2 -translate-x-1/2 z-30 w-full max-w-[320px] sm:max-w-[728px] px-2 pointer-events-auto">
        <button type="button" onclick="this.closest('.ad-dismissible').remove()" aria-label="Hide ad"
            class="absolute -top-2 right-0 z-40 w-6 h-6 rounded-full bg-zinc-900 hover:bg-rose-600 border border-zinc-700 text-zinc-300 hover:text-white text-xs font-bold flex items-center justify-center shadow-lg transition-colors cursor-pointer">&times;</button>
        @if(config('juicyads.top_banner'))
        <div class="hidden sm:flex w-full max-w-[728px] min-h-[90px] items-center justify-center overflow-hidden rounded-xl bg-[#0e0e12]/95 border border-zinc-800/80 shadow-xl backdrop-blur-md">
            {!! config('juicyads.top_banner') !!}
        </div>
        @endif
        @if(config('juicyads.mobile_banner'))
        <div class="flex sm:hidden w-full max-w-[300px] mx-auto min-h-[100px] items-center justify-center overflow-hidden rounded-xl bg-[#0e0e12]/95 border border-zinc-800/80 shadow-xl backdrop-blur-md">
            {!! config('juicyads.mobile_banner') !!}
        </div>
        @endif
    </div>
    @endif

    <!-- Zone 5: Left Sidebar Ad (Always Visible Mid-Screen Left, Dismissible) -->
    @if(config('juicyads.enabled') && config('juicyads.left_sidebar'))
    <aside class="ad-dismissible flex fixed top-1/2 -translate-y-1/2 left-0.5 sm:left-2 z-20 flex-col items-center w-[160px] scale-[0.45] sm:scale-100 origin-left">
        <button type="button" onclick="this.closest('.ad-dismissible').remove()" aria-label="Hide ad"
            class="absolute -top-2.5 -right-2.5 z-30 w-6 h-6 rounded-full bg-zinc-900 hover:bg-rose-600 border border-zinc-700 text-zinc-300 hover:text-white text-xs font-bold flex items-center justify-center shadow-lg transition-colors cursor-pointer">&times;</button>
        <div class="w-[160px] min-h-[600px] flex items-center justify-center rounded-xl bg-[#0e0e12]/95 border border-zinc-800/80 shadow-xl overflow-hidden backdrop-blur-md">
            {!! config('juicyads.left_sidebar') !!}
        </div>
    </aside>
    @endif

    <!-- Right Sidebar Ad (Always Visible Mid-Screen Right, Dismissible) -->
    @if(config('juicyads.enabled') && config('juicyads.right_sidebar'))
    <aside class="ad-dismissible flex fixed top-1/2 -translate-y-1/2 right-0.5 sm:right-2 z-20 flex-col items-center w-[300px] scale-[0.42] sm:scale-100 origin-right">
        <button type="button" onclick="this.closest('.ad-dismissible').remove()" aria-label="Hide ad"
            class="absolute -top-2.5 -left-2.5 z-30 w-6 h-6 rounded-full bg-zinc-900 hover:bg-rose-600 border border-zinc-700 text-zinc-300 hover:text-white text-xs font-bold flex items-center justify-center shadow-lg transition-colors cursor-pointer">&times;</button>
        <div class="w-[300px] min-h-[250px] flex items-center justify-center rounded-xl bg-[#0e0e12]/95 border border-zinc-800/80 shadow-xl overflow-hidden backdrop-blur-md">
            {!! config('juicyads.right_sidebar') !!}
        </div>
    </aside>
    @endif

    <!-- Main Content Area (Original Full Resolution, Padded Only for Top/Bottom Bars) -->
    <main class="flex-1 w-full pt-[108px] pb-28">
        @yield('content')
    </main>

    @if(config('juicyads.enabled') && config('juicyads.bottom_banner'))
    <!-- Zone 6: Bottom Banner Ad Zone (Always Visible Fixed Bottom Center, Dismissible) -->
    <div class="ad-dismissible fixed bottom-1 left-1/2 -translate-x-1/2 z-30 w-full max-w-[300px] px-2 pointer-events-auto">
        <button type="button" onclick="this.closest('.ad-dismissible').remove()" aria-label="Hide ad"
            class="absolute -top-2 right-0 z-40 w-6 h-6 rounded-full bg-zinc-900 hover:bg-rose-600 border border-zinc-700 text-zinc-300 hover:text-white text-xs font-bold flex items-center justify-center shadow-lg transition-colors cursor-pointer">&times;</button>
        <div class="w-full min-h-[100px] flex items-center justify-center overflow-hidden rounded-xl bg-[#0e0e12]/95 border border-zinc-800/80 shadow-xl backdrop-blur-md">
            {!! config('juicyads.bottom_banner') !!}
        </div>
    </div>
    @endif

    @if(config('juicyads.enabled') && config('juicyads.float_bottom_right'))
        {!! config('juicyads.float_bottom_right') !!}
    @endif

    <!-- Footer (Pitch Dark, Clean) -->
    <footer class="border-t border-zinc-900 bg-[#060608] mt-16 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-500">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-lg bg-rose-600 flex items-center justify-center text-white text-[10px]">
                    <i class="fa-solid fa-book-skull"></i>
                </div>
                <span class="font-bold text-zinc-300">HComicx Reader</span>
                <span>&bull; Direct In-Browser Reading (Zero External Redirects)</span>
            </div>
            <div class="flex flex-wrap items-center gap-3 text-zinc-400 text-[11px] font-semibold">
                <a href="{{ route('legal.dmca') }}" class="hover:text-rose-400 transition-colors">DMCA</a>
                <span class="text-zinc-700">&bull;</span>
                <a href="{{ route('legal.privacy') }}" class="hover:text-rose-400 transition-colors">Privacy Policy</a>
                <span class="text-zinc-700">&bull;</span>
                <a href="{{ route('legal.terms') }}" class="hover:text-rose-400 transition-colors">Terms (18+)</a>
                <span class="text-zinc-700">&bull;</span>
                <a href="{{ route('legal.2257') }}" class="hover:text-rose-400 transition-colors">18 U.S.C. 2257</a>
            </div>
        </div>
    </footer>

    <!-- 18+ Age Verification Gate (Skipped for Search Crawlers) -->
    <div id="ageGateModal" class="fixed inset-0 z-[110] hidden items-center justify-center bg-black/95 backdrop-blur-md p-4">
        <div class="w-full max-w-md rounded-2xl bg-[#111115] border border-zinc-800 p-6 sm:p-8 text-center shadow-2xl">
            <div class="w-12 h-12 rounded-2xl bg-rose-600/20 border border-rose-500/40 text-rose-500 flex items-center justify-center mx-auto mb-4 text-lg font-black">
                18+
            </div>
            <h2 class="text-xl font-black text-white mb-2">Adults Only (18+)</h2>
            <p class="text-xs sm:text-sm text-zinc-400 leading-relaxed mb-6">
                <strong class="text-zinc-200">HComicx</strong> contains adult-oriented comics, manhwa, and manga. By entering, you confirm you are at least 18 years old and agree to our
                <a href="{{ route('legal.terms') }}" class="text-rose-400 underline">Terms</a> and
                <a href="{{ route('legal.privacy') }}" class="text-rose-400 underline">Privacy Policy</a>.
            </p>
            <div class="flex flex-col sm:flex-row gap-2.5">
                <button id="ageGateConfirmBtn" type="button" class="flex-1 py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-500 text-white text-xs sm:text-sm font-extrabold transition-colors shadow-lg">
                    I am 18+ — Enter
                </button>
                <a href="https://www.google.com" rel="nofollow" class="py-2.5 px-4 rounded-xl bg-zinc-900 hover:bg-zinc-800 border border-zinc-800 text-zinc-400 text-xs sm:text-sm font-bold transition-colors">
                    Exit
                </a>
            </div>
        </div>
    </div>
    <script>
        (function() {
            const isBot = /bot|crawler|spider|google|bing|yandex|duckduckgo|baidu/i.test(navigator.userAgent || '');
            if (isBot) return;
            try {
                if (localStorage.getItem('hcomicx_age_verified') === '1') return;
            } catch (e) {}
            const gate = document.getElementById('ageGateModal');
            const btn = document.getElementById('ageGateConfirmBtn');
            if (!gate || !btn) return;
            gate.classList.remove('hidden');
            gate.classList.add('flex');
            btn.addEventListener('click', function() {
                try { localStorage.setItem('hcomicx_age_verified', '1'); } catch (e) {}
                gate.classList.add('hidden');
                gate.classList.remove('flex');
            });
            gate.addEventListener('click', function(e) {
                if (e.target.closest('a[href]') || e.target.closest('#ageGateConfirmBtn')) return;
                btn.click();
            });
        })();
    </script>

    @if(config('juicyads.enabled') && config('juicyads.popunder'))
        {!! config('juicyads.popunder') !!}
    @endif

    @if(config('juicyads.enabled') && config('juicyads.body_code'))
        {!! config('juicyads.body_code') !!}
    @endif

    @stack('scripts')
    <script>
        // Global Instant Progress Bar for fast visual feedback on clicks
        (function() {
            const bar = document.getElementById('globalNavProgress');
            if (!bar) return;

            document.addEventListener('click', (e) => {
                const link = e.target.closest('a[href]');
                if (!link) return;
                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || href.startsWith('javascript:') || link.target === '_blank') return;

                // Animate progress bar across top
                bar.style.opacity = '1';
                bar.style.width = '35%';
                setTimeout(() => { bar.style.width = '75%'; }, 150);
                setTimeout(() => { bar.style.width = '90%'; }, 400);
            }, { passive: true });
        })();
    </script>
</body>
</html>
