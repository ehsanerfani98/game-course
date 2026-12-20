<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Course;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * تولید داینامیک sitemap.xml (همراه با image:image برای موتورهای جستجو) و robots.txt
 */
class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $xml = Cache::remember('seo.sitemap.xml', now()->addHours(6), fn () => self::buildSitemapXml());

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function robots(): Response
    {
        $sitemapUrl = route('seo.sitemap');

        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/*',
            'Disallow: /panel',
            'Disallow: /panel/*',
            'Disallow: /auth/*',
            'Disallow: /download/*',
            'Disallow: /attachments/*',
            '',
            "Sitemap: {$sitemapUrl}",
            '',
        ];

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    public static function buildSitemapXml(): string
    {
        $urls = [];

        $latestCourseUpdate = Course::published()->max('updated_at');
        $latestPostUpdate = BlogPost::published()->max('updated_at');

        $urls[] = [
            'loc' => route('home'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '1.0',
            'image' => null,
            'image_title' => null,
        ];

        $urls[] = [
            'loc' => route('courses.index'),
            'lastmod' => $latestCourseUpdate ? \Illuminate\Support\Carbon::parse($latestCourseUpdate)->toAtomString() : now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '0.9',
            'image' => null,
            'image_title' => null,
        ];

        $urls[] = [
            'loc' => route('blog.index'),
            'lastmod' => $latestPostUpdate ? \Illuminate\Support\Carbon::parse($latestPostUpdate)->toAtomString() : now()->toAtomString(),
            'changefreq' => 'daily',
            'priority' => '0.8',
            'image' => null,
            'image_title' => null,
        ];

        $urls[] = [
            'loc' => route('about'),
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'monthly',
            'priority' => '0.6',
            'image' => null,
            'image_title' => null,
        ];

        Course::published()
            ->with('seo')
            ->orderBy('sort')
            ->orderByDesc('updated_at')
            ->get()
            ->each(function (Course $course) use (&$urls): void {
                if (str_contains(strtolower((string) $course->seo?->robots), 'noindex')) {
                    return;
                }

                $urls[] = [
                    'loc' => route('courses.show', $course),
                    'lastmod' => ($course->updated_at ?? $course->created_at ?? now())->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.9',
                    'image' => $course->cover_path ? url('uploads/'.ltrim($course->cover_path, '/')) : null,
                    'image_title' => $course->title,
                ];
            });

        BlogPost::published()
            ->with('seo')
            ->latest('published_at')
            ->get()
            ->each(function (BlogPost $post) use (&$urls): void {
                if (str_contains(strtolower((string) $post->seo?->robots), 'noindex')) {
                    return;
                }

                $urls[] = [
                    'loc' => route('blog.show', $post),
                    'lastmod' => ($post->updated_at ?? $post->published_at ?? $post->created_at ?? now())->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                    'image' => $post->cover_path ? url('uploads/'.ltrim($post->cover_path, '/')) : null,
                    'image_title' => $post->title,
                ];
            });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">'."\n";

        foreach ($urls as $item) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.htmlspecialchars($item['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8')."</loc>\n";
            $xml .= '    <lastmod>'.htmlspecialchars($item['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8')."</lastmod>\n";
            $xml .= '    <changefreq>'.$item['changefreq']."</changefreq>\n";
            $xml .= '    <priority>'.$item['priority']."</priority>\n";

            if (! empty($item['image'])) {
                $xml .= "    <image:image>\n";
                $xml .= '      <image:loc>'.htmlspecialchars($item['image'], ENT_XML1 | ENT_QUOTES, 'UTF-8')."</image:loc>\n";
                if (! empty($item['image_title'])) {
                    $xml .= '      <image:title>'.htmlspecialchars($item['image_title'], ENT_XML1 | ENT_QUOTES, 'UTF-8')."</image:title>\n";
                }
                $xml .= "    </image:image>\n";
            }

            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>\n";

        return $xml;
    }
}
