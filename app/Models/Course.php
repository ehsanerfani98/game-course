<?php

namespace App\Models;

use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Settings\SiteSettings;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;
use Spatie\Feed\Feedable;
use Spatie\Feed\FeedItem;

class Course extends Model implements Feedable
{
    use HasSEO;

    protected $fillable = [
        'title',
        'slug',
        'subtitle',
        'description',
        'price',
        'discount_percent',
        'cover_path',
        'level',
        'status',
        'sort',
    ];

    protected static function booted(): void
    {
        $clearSitemap = static fn () => Cache::forget('seo.sitemap.xml');

        static::saved($clearSitemap);
        static::deleted($clearSitemap);
    }

    protected function casts(): array
    {
        return [
            'level' => CourseLevel::class,
            'status' => CourseStatus::class,
            'discount_percent' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function files(): HasMany
    {
        return $this->hasMany(CourseFile::class)->orderBy('sort')->orderBy('id');
    }

    public function chapters(): HasMany
    {
        return $this->hasMany(CourseChapter::class)->orderBy('sort')->orderBy('id');
    }

    public function permissions(): HasMany
    {
        return $this->hasMany(DownloadPermission::class);
    }

    public function accessRequests(): HasMany
    {
        return $this->hasMany(AccessRequest::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(CourseComment::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', CourseStatus::Published->value);
    }

    public function isFree(): bool
    {
        return (int) $this->price <= 0;
    }

    /** آیا دوره تخفیف فعال دارد؟ */
    public function hasDiscount(): bool
    {
        return (int) $this->discount_percent > 0 && (int) $this->price > 0;
    }

    /** قیمت نهایی پس از درصد تخفیف */
    public function finalPrice(): int
    {
        return final_price((int) $this->price, (int) $this->discount_percent);
    }

    public function filesCount(): int
    {
        return (int) ($this->files_count_cache ?? $this->files()->count());
    }

    /**
     * تولید متادیتای داینامیک سئو + Schema.org (Course + BreadcrumbList) برای ralphjsmit/laravel-seo
     */
    public function getDynamicSEOData(): SEOData
    {
        $settings = app(SiteSettings::class);
        $siteName = $settings->site_name ?: config('app.name');

        $plainDescription = trim((string) ($this->subtitle ?: Str::limit(
            preg_replace('/\s+/u', ' ', strip_tags((string) $this->description)) ?? '',
            160
        )));

        $description = $plainDescription !== ''
            ? $plainDescription
            : "دوره آموزشی {$this->title} در {$siteName}";

        $courseUrl = route('courses.show', $this);
        $image = $this->cover_path ? 'uploads/'.ltrim($this->cover_path, '/') : null;
        $priceRials = $this->finalPrice() * 10;

        $schema = SchemaCollection::initialize()
            ->addBreadcrumbs(fn (BreadcrumbListSchema $breadcrumbs): BreadcrumbListSchema => $breadcrumbs->prependBreadcrumbs([
                'خانه' => route('home'),
                'دوره‌های آموزشی' => route('courses.index'),
            ]))
            ->add(fn (SEOData $SEOData): array => array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'Course',
                'name' => $this->title,
                'description' => $SEOData->description ?: $description,
                'url' => $courseUrl,
                'inLanguage' => 'fa-IR',
                'image' => $this->cover_path ? url('uploads/'.ltrim($this->cover_path, '/')) : null,
                'educationalLevel' => $this->level?->label(),
                'provider' => [
                    '@type' => 'Organization',
                    'name' => $siteName,
                    'sameAs' => route('home'),
                ],
                'offers' => [
                    '@type' => 'Offer',
                    'category' => $this->isFree() ? 'Free' : 'Paid',
                    'price' => $priceRials,
                    'priceCurrency' => 'IRR',
                    'availability' => 'https://schema.org/InStock',
                    'url' => $courseUrl,
                ],
            ], static fn ($value) => $value !== null));

        return new SEOData(
            title: $this->seo?->title ?: $this->title,
            description: $this->seo?->description ?: $description,
            author: $this->seo?->author ?: $siteName,
            image: $this->seo?->image ?: $image,
            url: $courseUrl,
            published_time: $this->created_at,
            modified_time: $this->updated_at,
            section: 'دوره‌های آموزشی',
            schema: $schema,
            type: 'website',
            site_name: $siteName,
            locale: 'fa_IR',
            robots: $this->seo?->robots ?: null,
            canonical_url: $this->seo?->canonical_url ?: $courseUrl,
        );
    }

    public function toFeedItem(): FeedItem
    {
        $settings = app(SiteSettings::class);
        $summary = trim((string) ($this->subtitle ?: Str::limit(
            preg_replace('/\s+/u', ' ', strip_tags((string) $this->description)) ?? '',
            220
        )));

        return FeedItem::create()
            ->id(route('courses.show', $this))
            ->title($this->title)
            ->summary($summary !== '' ? $summary : $this->title)
            ->updated($this->updated_at ?? $this->created_at ?? now())
            ->link(route('courses.show', $this))
            ->authorName($settings->site_name ?: config('app.name'));
    }

    public static function getFeedItems(): Collection
    {
        return static::published()
            ->orderBy('sort')
            ->orderByDesc('created_at')
            ->limit(30)
            ->get();
    }
}
