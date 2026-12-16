<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $siteName = config('app.name', 'DarkComic');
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
    <link rel="canonical" href="{{ $seoCanonical }}">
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
    @stack('head')
    <!-- ExoClick AdProvider Script -->
    <script async type="application/javascript" src="https://a.magsrv.com/ad-provider.js"></script>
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
                            <span class="text-xl sm:text-2xl font-black tracking-tight text-white group-hover:text-rose-500 transition-colors">DarkComic</span>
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

    <!-- Top Banner Ad Zone (Zone 6138160 - 728x90 Responsive) -->
    <div class="w-full max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 pt-3 flex justify-center">
        <div class="w-full max-w-[728px] min-h-[50px] sm:min-h-[90px] flex items-center justify-center overflow-hidden rounded-xl bg-[#0e0e12] border border-zinc-800/60">
            <ins class="eas6a97888e2" data-zoneid="6138160"></ins>
            <script>(AdProvider = window.AdProvider || []).push({"serve": {}});</script>
        </div>
    </div>

    <!-- Main Content Area with Left Sidebar (Zone 5) & Right Sidebar -->
    <div class="flex-1 w-full max-w-[1680px] mx-auto flex justify-center gap-4 px-2 sm:px-4">
        <!-- Zone 5: Left Sidebar Skyscraper (160x600 Responsive) -->
        <aside class="hidden 2xl:flex flex-col items-center shrink-0 w-[160px] pt-6">
            <div class="sticky top-20 w-[160px] min-h-[600px] flex items-start justify-center rounded-xl bg-[#0e0e12] border border-zinc-800/60 overflow-hidden">
                <ins class="eas6a97888e2" data-zoneid="6138162"></ins>
                <script>(AdProvider = window.AdProvider || []).push({"serve": {}});</script>
            </div>
        </aside>

        <main class="flex-1 min-w-0">
            @yield('content')
        </main>

        <!-- Right Sidebar Rectangle (300x250 Responsive) -->
        <aside class="hidden xl:flex flex-col items-center gap-4 shrink-0 w-[300px] pt-6">
            <div class="sticky top-20 w-[300px] min-h-[250px] flex items-center justify-center rounded-xl bg-[#0e0e12] border border-zinc-800/60 overflow-hidden">
                <ins class="eas6a97888e2" data-zoneid="6138164"></ins>
                <script>(AdProvider = window.AdProvider || []).push({"serve": {}});</script>
            </div>
        </aside>
    </div>

    <!-- Footer (Pitch Dark, Clean) -->
    <footer class="border-t border-zinc-900 bg-[#060608] mt-16 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-500">
            <div class="flex items-center gap-2">
                <div class="w-6 h-6 rounded-lg bg-rose-600 flex items-center justify-center text-white text-[10px]">
                    <i class="fa-solid fa-book-skull"></i>
                </div>
                <span class="font-bold text-zinc-300">DarkComic Reader</span>
                <span>&bull; Direct In-Browser Reading (Zero External Redirects)</span>
            </div>
            <div class="text-zinc-500 text-[11px]">
                <span>Configured Sources in <code class="text-rose-400 font-mono">.env</code> &bull; All comics load automatically</span>
            </div>
        </div>
    </footer>

    <!-- Bottom Right Outstream Video Ad (Zone 6138172) -->
    <div id="exoBottomRightWidget" class="fixed bottom-16 right-3 z-40 w-[280px] sm:w-[320px] rounded-xl bg-[#121216]/95 border border-zinc-800 shadow-2xl overflow-hidden backdrop-blur-md">
        <div class="flex items-center justify-between px-2.5 py-1 bg-zinc-900/90 border-b border-zinc-800/80">
            <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Sponsored Video</span>
            <button type="button" onclick="document.getElementById('exoBottomRightWidget').remove()" class="text-zinc-400 hover:text-white text-xs px-1" aria-label="Close ad">&times;</button>
        </div>
        <div class="p-1 flex items-center justify-center min-h-[160px]">
            <ins class="eas6a97888e37" data-zoneid="6138172"></ins>
            <script>(AdProvider = window.AdProvider || []).push({"serve": {}});</script>
        </div>
    </div>

    <!-- Zone 6: Bottom Sticky Banner (Zone 6138174) -->
    <div class="w-full flex justify-center">
        <ins class="eas6a97888e17" data-zoneid="6138174"></ins>
        <script>(AdProvider = window.AdProvider || []).push({"serve": {}});</script>
    </div>

    <!-- 5-Second Auto-Play Video Pre-Roll Modal (Triggered on Comic Card Click) -->
    <div id="cardVideoAdModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/90 backdrop-blur-md p-4">
        <div class="w-full max-w-2xl rounded-2xl bg-[#111115] border border-zinc-800 shadow-2xl overflow-hidden">
            <div class="flex items-center justify-between px-4 py-2.5 bg-zinc-950 border-b border-zinc-800">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-rose-500 animate-pulse"></span>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-zinc-200">Sponsored Video</span>
                </div>
                <span id="vastCountdownBadge" class="text-xs font-bold px-2.5 py-1 rounded-lg bg-zinc-800 text-rose-400">
                    Loading ad... 5s
                </span>
            </div>
            <div class="relative aspect-video bg-black flex items-center justify-center">
                <video id="vastAdVideo" class="w-full h-full object-contain cursor-pointer" autoplay muted playsinline></video>
                <div id="vastFallbackBox" class="hidden w-full h-full flex-col items-center justify-center p-4 text-center">
                    <ins class="eas6a97888e2" data-zoneid="6138164"></ins>
                    <script>(AdProvider = window.AdProvider || []).push({"serve": {}});</script>
                </div>
            </div>
            <div class="flex items-center justify-between px-4 py-3 bg-zinc-950 border-t border-zinc-800">
                <span id="vastStatusText" class="text-xs text-zinc-400">Your comic will open in <strong class="text-white" id="vastTimerNum">5</strong>s...</span>
                <button id="vastContinueBtn" type="button" disabled
                    class="px-4 py-2 rounded-xl text-xs font-extrabold bg-zinc-800 text-zinc-500 cursor-not-allowed transition-all">
                    Please wait 5s
                </button>
            </div>
        </div>
    </div>

    <!-- ExoClick Popunder (Zone 6138178) -->
    <script type="application/javascript">
        var ad_idzone = "6138178",
            ad_popup_fallback = false,
            ad_popup_force = false,
            ad_chrome_enabled = true,
            ad_new_tab = false,
            ad_frequency_period = 60,
            ad_frequency_count = 1,
            ad_trigger_method = 3,
            ad_trigger_delay = 0,
            ad_capping_enabled = true;
    </script>
    <script type="application/javascript" src="https://a.pemsrv.com/popunder1000.js"></script>

    @stack('scripts')
    <script>
        // 5-Second Auto-Play VAST Video Ad + Popunder on Comic Card Click
        (function() {
            const modal = document.getElementById('cardVideoAdModal');
            const video = document.getElementById('vastAdVideo');
            const fallbackBox = document.getElementById('vastFallbackBox');
            const badge = document.getElementById('vastCountdownBadge');
            const timerNum = document.getElementById('vastTimerNum');
            const continueBtn = document.getElementById('vastContinueBtn');
            const statusText = document.getElementById('vastStatusText');
            const VAST_URL = 'https://s.magsrv.com/v1/vast.php?idz=6138170';

            let targetHref = null;
            let clickThroughUrl = null;
            let countdownInterval = null;

            function proceedToComic() {
                if (countdownInterval) clearInterval(countdownInterval);
                try { video.pause(); } catch (e) {}
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                if (targetHref) {
                    const dest = targetHref;
                    targetHref = null;
                    window.location.href = dest;
                }
            }

            video.addEventListener('click', function() {
                if (clickThroughUrl) {
                    window.open(clickThroughUrl, '_blank', 'noopener');
                }
            });

            continueBtn.addEventListener('click', proceedToComic);

            async function loadVastAndPlay() {
                video.classList.remove('hidden');
                fallbackBox.classList.add('hidden');
                fallbackBox.classList.remove('flex');
                clickThroughUrl = null;

                try {
                    const res = await fetch(VAST_URL, { credentials: 'omit' });
                    const xmlText = await res.text();
                    const doc = new DOMParser().parseFromString(xmlText, 'text/xml');

                    // Fire VAST Impressions
                    doc.querySelectorAll('Impression').forEach(imp => {
                        const u = (imp.textContent || '').trim();
                        if (u) { const img = new Image(); img.src = u; }
                    });

                    const ct = doc.querySelector('ClickThrough');
                    if (ct && ct.textContent) {
                        clickThroughUrl = ct.textContent.trim();
                    }

                    const mediaFiles = Array.from(doc.querySelectorAll('MediaFile'));
                    const mp4 = mediaFiles.find(m => (m.getAttribute('type') || '').includes('mp4')) || mediaFiles[0];
                    const mediaUrl = mp4 ? (mp4.textContent || '').trim() : '';

                    if (mediaUrl) {
                        video.src = mediaUrl;
                        video.muted = true;
                        await video.play().catch(() => {});
                        return;
                    }
                } catch (e) {}

                // Fallback to Banner if VAST has no fill
                video.classList.add('hidden');
                fallbackBox.classList.remove('hidden');
                fallbackBox.classList.add('flex');
            }

            document.addEventListener('click', function(e) {
                const cardLink = e.target.closest('.comic-card a[href]');
                if (!cardLink || e.ctrlKey || e.metaKey || e.shiftKey) return;

                e.preventDefault();
                targetHref = cardLink.getAttribute('href');

                let secondsLeft = 5;
                badge.textContent = 'Ad · ' + secondsLeft + 's';
                timerNum.textContent = String(secondsLeft);
                statusText.innerHTML = 'Your comic will open in <strong class="text-white" id="vastTimerNum">' + secondsLeft + '</strong>s...';
                continueBtn.disabled = true;
                continueBtn.textContent = 'Please wait ' + secondsLeft + 's';
                continueBtn.className = 'px-4 py-2 rounded-xl text-xs font-extrabold bg-zinc-800 text-zinc-500 cursor-not-allowed transition-all';

                modal.classList.remove('hidden');
                modal.classList.add('flex');

                loadVastAndPlay();

                if (countdownInterval) clearInterval(countdownInterval);
                countdownInterval = setInterval(function() {
                    secondsLeft--;
                    if (secondsLeft > 0) {
                        badge.textContent = 'Ad · ' + secondsLeft + 's';
                        const numEl = document.getElementById('vastTimerNum');
                        if (numEl) numEl.textContent = String(secondsLeft);
                        continueBtn.textContent = 'Please wait ' + secondsLeft + 's';
                    } else {
                        clearInterval(countdownInterval);
                        badge.textContent = 'Ready';
                        statusText.textContent = 'Opening comic...';
                        continueBtn.disabled = false;
                        continueBtn.textContent = 'Continue to Comic →';
                        continueBtn.className = 'px-4 py-2 rounded-xl text-xs font-extrabold bg-rose-600 hover:bg-rose-500 text-white cursor-pointer transition-all shadow-lg';
                        setTimeout(proceedToComic, 400);
                    }
                }, 1000);
            });
        })();
    </script>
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
