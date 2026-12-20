<?php

namespace App\Http\Controllers;

use App\Enums\BlogStatus;
use App\Models\BlogPost;
use App\Settings\SiteSettings;
use Illuminate\View\View;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\SEOData;

class BlogPublicController extends Controller
{
    public function index(SiteSettings $settings): View
    {
        $posts = BlogPost::published()
            ->latest('published_at')
            ->latest('id')
            ->paginate(8)
            ->withQueryString();

        $siteName = $settings->site_name ?: config('app.name');
        $indexUrl = route('blog.index');
        $description = "مقالات، راهنماها و نکات کاربردی بازی‌سازی و توسعه بازی در بلاگ {$siteName}";

        $schema = SchemaCollection::initialize()
            ->addBreadcrumbs(fn (BreadcrumbListSchema $breadcrumbs): BreadcrumbListSchema => $breadcrumbs->prependBreadcrumbs([
                'خانه' => route('home'),
            ]))
            ->add(fn (): array => [
                '@context' => 'https://schema.org',
                '@type' => 'Blog',
                'name' => "بلاگ {$siteName}",
                'url' => $indexUrl,
                'description' => $description,
                'inLanguage' => 'fa-IR',
            ]);

        $SEOData = new SEOData(
            title: 'بلاگ و مقالات آموزشی',
            description: $description,
            author: $siteName,
            image: $settings->home_hero_image ? 'uploads/'.ltrim($settings->home_hero_image, '/') : null,
            url: $indexUrl,
            schema: $schema,
            type: 'website',
            site_name: $siteName,
            locale: 'fa_IR',
            canonical_url: $indexUrl,
        );

        return view('blog.index', compact('posts', 'SEOData'));
    }

    public function show(BlogPost $post): View
    {
        abort_unless($post->status === BlogStatus::Published, 404);

        $post->load(['author', 'seo']);

        try {
            $post->timestamps = false;
            $post->increment('views');
            $post->timestamps = true;
        } catch (\Throwable) {
        }

        $recent = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('blog.show', compact('post', 'recent'));
    }
}
