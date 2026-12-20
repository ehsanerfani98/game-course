<?php

use RalphJSmit\Laravel\SEO\Models\SEO;

return [
    'model' => SEO::class,

    'site_name' => env('APP_NAME', 'آکادمی بازی‌سازی'),

    'sitemap' => '/sitemap.xml',

    'canonical_link' => true,

    'robots' => [
        'default' => 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1',
        'force_default' => false,
    ],

    'favicon' => '/favicon.ico',

    'title' => [
        'infer_title_from_url' => true,
        'suffix' => ' — '.env('APP_NAME', 'آکادمی بازی‌سازی'),
        'homepage_title' => null,
    ],

    'description' => [
        'fallback' => 'دوره‌های تخصصی آموزش بازی‌سازی و مقالات آموزشی با فایل‌های پروژه‌محور',
    ],

    'image' => [
        'fallback' => null,
    ],

    'author' => [
        'fallback' => env('APP_NAME', 'آکادمی بازی‌سازی'),
    ],

    'twitter' => [
        '@username' => null,
    ],
];
