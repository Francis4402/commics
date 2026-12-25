<?php

return [
    'enabled' => (bool) env('JUICYADS_ENABLED', true),

    'head_code' => env('JUICYADS_HEAD_CODE', ''),
    'body_code' => env('JUICYADS_BODY_CODE', ''),

    'top_banner' => env('JUICYADS_TOP_BANNER', ''),
    'mobile_banner' => env('JUICYADS_MOBILE_BANNER', ''),
    'bottom_banner' => env('JUICYADS_BOTTOM_BANNER', ''),
    'left_sidebar' => env('JUICYADS_LEFT_SIDEBAR', ''),
    'right_sidebar' => env('JUICYADS_RIGHT_SIDEBAR', ''),
    'center_native' => env('JUICYADS_CENTER_NATIVE', ''),
    'float_bottom_right' => env('JUICYADS_FLOAT_BOTTOM_RIGHT', ''),
    'popunder' => env('JUICYADS_POPUNDER', ''),
];
