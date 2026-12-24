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
    <meta name="robots" content="{{ $seoRobots }}">
    <meta name="theme-color" content="#09090b">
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
    @if(config('trafficstars.enabled') && config('trafficstars.head_code'))
        {!! config('trafficstars.head_code') !!}
    @endif
    @stack('head')
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        accent: {
                            500: '#f43f5e',
                            600: '#e11d48',
                            700: '#be123c',
                        },
                        pure: {
                            black: '#000000',
                            950: '#09090b',
                            900: '#121215',
                            850: '#18181b',
                            800: '#27272a',
                            700: '#3f3f46',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Font Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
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

    <!-- Top Banner Ad Zone (TrafficStars) -->
    @if(config('trafficstars.enabled'))
    <div class="w-full max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 pt-3 flex justify-center">
        <div class="w-full max-w-[728px] min-h-[50px] sm:min-h-[90px] flex items-center justify-center overflow-hidden rounded-xl bg-[#0e0e12] border border-zinc-800/60">
            {!! config('trafficstars.top_banner') ?: '<!-- Paste TrafficStars top banner ad code in config/trafficstars.php (top_banner) -->' !!}
        </div>
    </div>
    @endif

    <!-- Main Content Area with Left Sidebar & Right Sidebar -->
    <div class="flex-1 w-full max-w-[1680px] mx-auto flex justify-center gap-4 px-2 sm:px-4">
        <!-- Left Sidebar Ad (TrafficStars) -->
        @if(config('trafficstars.enabled'))
        <aside class="hidden 2xl:flex flex-col items-center shrink-0 w-[160px] pt-6">
            <div class="sticky top-20 w-[160px] min-h-[600px] flex items-start justify-center rounded-xl bg-[#0e0e12] border border-zinc-800/60 overflow-hidden">
                {!! config('trafficstars.left_sidebar') ?: '<!-- Paste TrafficStars left sidebar ad code in config/trafficstars.php (left_sidebar) -->' !!}
            </div>
        </aside>
        @endif

        <main class="flex-1 min-w-0">
            @yield('content')
        </main>

        <!-- Right Sidebar Ad (TrafficStars) -->
        @if(config('trafficstars.enabled'))
        <aside class="hidden xl:flex flex-col items-center gap-4 shrink-0 w-[300px] pt-6">
            <div class="sticky top-20 w-[300px] min-h-[250px] flex items-center justify-center rounded-xl bg-[#0e0e12] border border-zinc-800/60 overflow-hidden">
                {!! config('trafficstars.right_sidebar') ?: '<!-- Paste TrafficStars right sidebar ad code in config/trafficstars.php (right_sidebar) -->' !!}
            </div>
            @if(config('trafficstars.video_inpage'))
            <div class="sticky top-[340px] w-[300px] min-h-[250px] flex items-center justify-center rounded-xl bg-[#0e0e12] border border-zinc-800/60 overflow-hidden">
                {!! config('trafficstars.video_inpage') !!}
            </div>
            @endif
        </aside>
        @endif
    </div>

    @if(config('trafficstars.enabled') && config('trafficstars.bottom_banner'))
    <!-- Bottom Banner Ad Zone (TrafficStars) -->
    <div class="w-full max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 pb-2 flex justify-center">
        <div class="w-full max-w-[728px] min-h-[50px] sm:min-h-[90px] flex items-center justify-center overflow-hidden rounded-xl bg-[#0e0e12] border border-zinc-800/60">
            {!! config('trafficstars.bottom_banner') !!}
        </div>
    </div>
    @endif

    @if(config('trafficstars.enabled') && config('trafficstars.video_bottom_right'))
    <!-- Bottom Right Video Ad (TrafficStars) -->
    <div id="tsBottomRightVideo" class="fixed bottom-4 right-3 z-40 w-[280px] sm:w-[320px] rounded-xl bg-[#121216]/95 border border-zinc-800 shadow-2xl overflow-hidden backdrop-blur-md">
        <div class="flex items-center justify-between px-2.5 py-1 bg-zinc-900/90 border-b border-zinc-800/80">
            <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Sponsored Video</span>
            <button type="button" onclick="document.getElementById('tsBottomRightVideo').remove()" class="text-zinc-400 hover:text-white text-xs px-1" aria-label="Close ad">&times;</button>
        </div>
        <div class="p-1 flex items-center justify-center min-h-[160px]">
            {!! config('trafficstars.video_bottom_right') !!}
        </div>
    </div>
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
        })();
    </script>

    @if(config('trafficstars.enabled') && config('trafficstars.popup'))
        {!! config('trafficstars.popup') !!}
    @endif

    @if(config('trafficstars.enabled') && config('trafficstars.body_code'))
        {!! config('trafficstars.body_code') !!}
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
