<?php

return [
    'enabled' => (bool) env('JUICYADS_ENABLED', true),

    'head_code' => env('JUICYADS_HEAD_CODE', ''),
    'body_code' => env('JUICYADS_BODY_CODE', ''),

    'top_banner' => env('JUICYADS_TOP_BANNER', <<<'HTML'
<!-- JuicyAds v3.0 -->
<script type="text/javascript" data-cfasync="false" async src="https://poweredby.jads.co/js/jads.js"></script>
<ins id="1141052" data-width="728" data-height="90"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141052});</script>
<!--JuicyAds END-->
HTML),

    'mobile_banner' => env('JUICYADS_MOBILE_BANNER', <<<'HTML'
<!-- JuicyAds v3.0 -->
<script type="text/javascript" data-cfasync="false" async src="https://poweredby.jads.co/js/jads.js"></script>
<ins id="1141053" data-width="300" data-height="100"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141053});</script>
<!--JuicyAds END-->
HTML),

    'bottom_banner' => env('JUICYADS_BOTTOM_BANNER', <<<'HTML'
<!-- JuicyAds v3.0 -->
<script type="text/javascript" data-cfasync="false" async src="https://poweredby.jads.co/js/jads.js"></script>
<ins id="1141052" data-width="728" data-height="90"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141052});</script>
<!--JuicyAds END-->
HTML),

    'left_sidebar' => env('JUICYADS_LEFT_SIDEBAR', <<<'HTML'
<!-- JuicyAds v3.0 -->
<script type="text/javascript" data-cfasync="false" async src="https://poweredby.jads.co/js/jads.js"></script>
<ins id="1141054" data-width="160" data-height="600"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141054});</script>
<!--JuicyAds END-->
HTML),

    'right_sidebar' => env('JUICYADS_RIGHT_SIDEBAR', <<<'HTML'
<!-- JuicyAds v3.0 -->
<script type="text/javascript" data-cfasync="false" async src="https://poweredby.jads.co/js/jads.js"></script>
<ins id="1141055" data-width="300" data-height="250"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141055});</script>
<!--JuicyAds END-->
HTML),

    'center_native' => env('JUICYADS_CENTER_NATIVE', <<<'HTML'
<!-- JuicyAds v3.0 -->
<script type="text/javascript" data-cfasync="false" async src="https://poweredby.jads.co/js/jads.js"></script>
<ins id="1141056" data-width="624" data-height="240"></ins>
<script type="text/javascript" data-cfasync="false" async>(adsbyjuicy = window.adsbyjuicy || []).push({'adzone':1141056});</script>
<!--JuicyAds END-->
HTML),

    'float_bottom_right' => env('JUICYADS_FLOAT_BOTTOM_RIGHT', <<<'HTML'
<!-- Start JuicyAds Float Ad -->
<script type="text/javascript">juicy_adzone = '1141057';</script>
<script type="text/javascript" src="https://poweredby.jads.co/js/jfc.js" charset="utf-8"></script>
<!-- End JuicyAds Float Ad -->
HTML),

    'popunder' => env('JUICYADS_POPUNDER', <<<'HTML'
<!-- JuicyAds v3.2P Start -->
<script type="text/javascript">
var juicy_tags = ['a', 'img'];
</script>
<script type="text/javascript" src="https://js.juicyads.com/jp.php?c=4474z213y254u4r2p2f423a4a4&u=https%3A%2F%2Fwww.juicyads.rocks"></script>
<!-- JuicyAds v3.2P End -->
HTML),
];
