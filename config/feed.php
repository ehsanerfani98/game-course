<?php

return [
    'feeds' => [
        'blog' => [
            'items' => [\App\Models\BlogPost::class, 'getFeedItems'],
            'url' => '/feed/blog',
            'title' => 'بلاگ و مقالات آموزشی',
            'description' => 'جدیدترین مقالات و آموزش‌های بازی‌سازی',
            'language' => 'fa-IR',
            'image' => '',
            'format' => 'atom',
            'view' => 'feed::atom',
            'type' => '',
            'contentType' => '',
        ],
        'courses' => [
            'items' => [\App\Models\Course::class, 'getFeedItems'],
            'url' => '/feed/courses',
            'title' => 'دوره‌های آموزشی',
            'description' => 'جدیدترین دوره‌های آموزشی بازی‌سازی',
            'language' => 'fa-IR',
            'image' => '',
            'format' => 'atom',
            'view' => 'feed::atom',
            'type' => '',
            'contentType' => '',
        ],
    ],
];
