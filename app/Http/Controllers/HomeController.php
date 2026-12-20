<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseFile;
use App\Models\User;
use App\Settings\SiteSettings;
use Illuminate\View\View;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\SEOData;

class HomeController extends Controller
{
    public function index(SiteSettings $settings): View
    {
        $courses = Course::published()
            ->withCount('files')
            ->orderBy('sort')
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        $posts = BlogPost::published()
            ->latest('published_at')
            ->latest('id')
            ->limit(4)
            ->get();

        $stats = [
            'courses' => Course::published()->count(),
            'files' => CourseFile::count(),
            'users' => User::count(),
        ];

        $siteName = $settings->site_name ?: config('app.name');
        $tagline = trim((string) ($settings->site_tagline ?: $settings->home_hero_subtitle));
        $title = $tagline !== '' ? "{$siteName} — {$tagline}" : $siteName;
        $description = trim((string) ($settings->home_hero_subtitle ?: $settings->site_tagline ?: "دوره‌های تخصصی آموزش بازی‌سازی در {$siteName}"));
        $homeUrl = route('home');
        $heroImage = $settings->home_hero_image ? 'uploads/'.ltrim($settings->home_hero_image, '/') : null;

        $schema = SchemaCollection::initialize()
            ->add(fn (): array => [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                'name' => $siteName,
                'url' => $homeUrl,
                'inLanguage' => 'fa-IR',
                'description' => $description,
            ])
            ->add(fn (): array => array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'EducationalOrganization',
                'name' => $siteName,
                'url' => $homeUrl,
                'description' => $description,
                'email' => $settings->contact_email ?: null,
                'telephone' => $settings->contact_phone ?: null,
                'image' => $heroImage ? url($heroImage) : null,
            ], static fn ($value) => $value !== null));

        $SEOData = new SEOData(
            title: $title,
            description: $description,
            author: $siteName,
            image: $heroImage,
            url: $homeUrl,
            enableTitleSuffix: false,
            schema: $schema,
            type: 'website',
            site_name: $siteName,
            locale: 'fa_IR',
            canonical_url: $homeUrl,
        );

        return view('home', compact('courses', 'posts', 'stats', 'SEOData'));
    }
}
