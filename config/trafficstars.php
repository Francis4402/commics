<?php

return [
    // Paste TrafficStars embed codes/snippets here (or set via env).
    // Use raw HTML/JS snippets exactly as provided by TrafficStars.

    'enabled' => (bool) env('TRAFFICSTARS_ENABLED', true),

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
