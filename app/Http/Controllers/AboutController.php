<?php

namespace App\Http\Controllers;

use App\Settings\SiteSettings;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\SEOData;

class AboutController extends Controller
{
    public function index(SiteSettings $settings): View
    {
        $siteName = $settings->site_name ?: config('app.name');
        $title = $settings->about_title ?: 'درباره ما';
        $plainAbout = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $settings->about_text)) ?? '');
        $description = $plainAbout !== ''
            ? Str::limit($plainAbout, 160)
            : ($settings->site_tagline ?: "درباره {$siteName}");

        $aboutUrl = route('about');

        $schema = SchemaCollection::initialize()
            ->addBreadcrumbs(fn (BreadcrumbListSchema $breadcrumbs): BreadcrumbListSchema => $breadcrumbs->prependBreadcrumbs([
                'خانه' => route('home'),
            ]))
            ->add(fn (): array => [
                '@context' => 'https://schema.org',
                '@type' => 'AboutPage',
                'name' => $title,
                'url' => $aboutUrl,
                'description' => $description,
                'inLanguage' => 'fa-IR',
            ]);

        $SEOData = new SEOData(
            title: $title,
            description: $description,
            author: $siteName,
            image: $settings->home_hero_image ? 'uploads/'.ltrim($settings->home_hero_image, '/') : null,
            url: $aboutUrl,
            schema: $schema,
            type: 'website',
            site_name: $siteName,
            locale: 'fa_IR',
            canonical_url: $aboutUrl,
        );

        return view('about', [
            'settings' => $settings,
            'SEOData' => $SEOData,
        ]);
    }
}
