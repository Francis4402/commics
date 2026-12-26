<?php

return [
    'enabled' => (bool) env('JUICYADS_ENABLED', true),

    'head_code' => env('JUICYADS_HEAD_CODE', '<script type="text/javascript" data-cfasync="false" async src="https://poweredby.jads.co/js/jads.js"></script>'),
    'body_code' => env('JUICYADS_BODY_CODE', ''),

    // Top Banner: 728x90 Desktop (1141052) + 300x100 Mobile (1141053)
    'top_banner' => env('JUICYADS_TOP_BANNER', <<<'HTML'
<ins id="1141052" data-width="728" data-height="90"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141052});</script>
HTML),

    'mobile_banner' => env('JUICYADS_MOBILE_BANNER', <<<'HTML'
<ins id="1141053" data-width="300" data-height="100"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141053});</script>
HTML),

    // Zone 6 (Bottom Banner): unique Zone ID 1141058 so it never collides with Top Banner 1141052
    'bottom_banner' => env('JUICYADS_BOTTOM_BANNER', <<<'HTML'
<ins id="1141058" data-width="300" data-height="100"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141058});</script>
HTML),

    // Zone 5 (Left Sidebar): 160x600 Skyscraper (1141054)
    'left_sidebar' => env('JUICYADS_LEFT_SIDEBAR', <<<'HTML'
<ins id="1141054" data-width="160" data-height="600"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141054});</script>
HTML),

    // Right Sidebar: 300x250 Image (1141055)
    'right_sidebar' => env('JUICYADS_RIGHT_SIDEBAR', <<<'HTML'
<ins id="1141055" data-width="300" data-height="250"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141055});</script>
HTML),

    // Center Zone: Native Ads (1141056)
    'center_native' => env('JUICYADS_CENTER_NATIVE', <<<'HTML'
<ins id="1141056" data-width="624" data-height="240"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141056});</script>
HTML),

    // Bottom Right: 300x250 Layer/Float (1141057)
    'float_bottom_right' => env('JUICYADS_FLOAT_BOTTOM_RIGHT', <<<'HTML'
<script type="text/javascript">juicy_adzone = '1141057';</script>
<script type="text/javascript" data-cfasync="false" async src="https://poweredby.jads.co/js/jfc.js" charset="utf-8"></script>
HTML),

    // Video Ad: 300x250 in-Video Ads (1141184) + Mobile Companion (1141185)
    'video_ad' => env('JUICYADS_VIDEO_AD', <<<'HTML'
<ins id="1141184" data-width="308" data-height="298"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141184});</script>
HTML),

    'video_ad_mobile' => env('JUICYADS_VIDEO_AD_MOBILE', <<<'HTML'
<ins id="1141185" data-width="300" data-height="112"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141185});</script>
HTML),

    // Standard PopUnders v3: 100% active on card-grid pages (.comic-card), 75% chance on all other pages
    'popunder' => env('JUICYADS_POPUNDER', <<<'HTML'
<!-- JuicyAds PopUnders v3 Start -->
<script type="text/javascript">
(function() {
    var hasCards = !!document.querySelector('.comic-card');
    var allowPopunder = hasCards || (Math.random() < 0.75);
    if (!allowPopunder) return;
    var s = document.createElement('script');
    s.type = 'text/javascript';
    s.async = true;
    s.setAttribute('data-cfasync', 'false');
    s.src = 'https://js.juicyads.com/jp.php?c=4474z213y254u4r2p2f423a4a4&u=https%3A%2F%2Fwww.juicyads.rocks';
    document.body.appendChild(s);
})();
</script>
<!-- JuicyAds PopUnders v3 End -->
HTML),
];
