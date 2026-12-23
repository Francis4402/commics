<?php

return [
    // Paste TrafficStars embed codes/snippets here (or set via env).
    // Use raw HTML/JS snippets exactly as provided by TrafficStars.
    // IMPORTANT: TrafficStars site verification usually requires placing their real ad/verification
    // script on the live domain (https://hcomix.cc). Empty placeholders will NOT verify.

    'enabled' => (bool) env('TRAFFICSTARS_ENABLED', true),

    // Optional raw code injected in <head> (verification script/meta/tag from TrafficStars)
    'head_code' => env('TRAFFICSTARS_HEAD_CODE', ''),

    // Optional raw code injected before </body> (extra script if TS provides it)
    'body_code' => env('TRAFFICSTARS_BODY_CODE', ''),

    // Optional ads.txt lines/content served at /ads.txt when configured
    'ads_txt' => env('TRAFFICSTARS_ADS_TXT', ''),

    'top_banner' => env('TRAFFICSTARS_TOP_BANNER', ''),
    'bottom_banner' => env('TRAFFICSTARS_BOTTOM_BANNER', ''),
    'left_sidebar' => env('TRAFFICSTARS_LEFT_SIDEBAR', ''),
    'right_sidebar' => env('TRAFFICSTARS_RIGHT_SIDEBAR', ''),
    'center_native' => env('TRAFFICSTARS_CENTER_NATIVE', ''),

    // Video placements (outstream/in-stream/slider player snippet depending on TS format)
    'video_bottom_right' => env('TRAFFICSTARS_VIDEO_BOTTOM_RIGHT', ''),
    'video_inpage' => env('TRAFFICSTARS_VIDEO_INPAGE', ''),

    // Popup/popunder/interstitial script snippet
    'popup' => env('TRAFFICSTARS_POPUP', ''),
];
