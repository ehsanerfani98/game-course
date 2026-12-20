<?php

namespace App\Models;

use App\Enums\BlogStatus;
use App\Settings\SiteSettings;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use RalphJSmit\Laravel\SEO\Schema\BreadcrumbListSchema;
use RalphJSmit\Laravel\SEO\SchemaCollection;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;
use Spatie\Feed\Feedable;
use Spatie\Feed\FeedItem;

class BlogPost extends Model implements Feedable
{
    use HasSEO;

    protected $fillable = [
        'author_id',
        'title',
        'slug',
        'subtitle',
        'excerpt',
        'body',
        'cover_path',
        'status',
        'published_at',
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
            'status' => BlogStatus::class,
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', BlogStatus::Published);
    }

    /** تاریخ خوانا برای نمایش (تاریخ انتشار یا تاریخ ثبت) */
    public function displayDate(): string
    {
        return fa_date($this->published_at ?: $this->created_at);
    }

    /** تعیین تاریخ انتشار هنگام تغییر وضعیت به منتشر شده */
    public function syncPublishDate(): void
    {
        if ($this->status === BlogStatus::Published && $this->published_at === null) {
            $this->published_at = now();
        }
    }

    /**
     * تولید متادیتای داینامیک سئو + Schema.org (Article + BreadcrumbList) برای ralphjsmit/laravel-seo
     */
    public function getDynamicSEOData(): SEOData
    {
        $settings = app(SiteSettings::class);
        $siteName = $settings->site_name ?: config('app.name');

        $plainBody = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $this->body)) ?? '');
        $description = trim((string) ($this->excerpt ?: $this->subtitle ?: Str::limit($plainBody, 160)));
        if ($description === '') {
            $description = "{$this->title} - بلاگ {$siteName}";
        }

        $postUrl = route('blog.show', $this);
        $authorName = $this->author?->displayName() ?: $siteName;
        $image = $this->cover_path ? 'uploads/'.ltrim($this->cover_path, '/') : null;

        $schema = SchemaCollection::initialize()
            ->addArticle()
            ->addBreadcrumbs(fn (BreadcrumbListSchema $breadcrumbs): BreadcrumbListSchema => $breadcrumbs->prependBreadcrumbs([
                'خانه' => route('home'),
                'بلاگ' => route('blog.index'),
            ]));

        return new SEOData(
            title: $this->seo?->title ?: $this->title,
            description: $this->seo?->description ?: $description,
            author: $this->seo?->author ?: $authorName,
            image: $this->seo?->image ?: $image,
            url: $postUrl,
            published_time: $this->published_at ?? $this->created_at,
            modified_time: $this->updated_at,
            articleBody: $plainBody !== '' ? Str::limit($plainBody, 500) : null,
            section: 'بلاگ',
            schema: $schema,
            type: 'article',
            site_name: $siteName,
            locale: 'fa_IR',
            robots: $this->seo?->robots ?: null,
            canonical_url: $this->seo?->canonical_url ?: $postUrl,
        );
    }

    public function toFeedItem(): FeedItem
    {
        $settings = app(SiteSettings::class);
        $summary = trim((string) ($this->excerpt ?: $this->subtitle ?: Str::limit(
            preg_replace('/\s+/u', ' ', strip_tags((string) $this->body)) ?? '',
            220
        )));

        return FeedItem::create()
            ->id(route('blog.show', $this))
            ->title($this->title)
            ->summary($summary !== '' ? $summary : $this->title)
            ->updated($this->updated_at ?? $this->published_at ?? $this->created_at ?? now())
            ->link(route('blog.show', $this))
            ->authorName($this->author?->displayName() ?: ($settings->site_name ?: config('app.name')));
    }

    public static function getFeedItems(): Collection
    {
        return static::published()
            ->with('author')
            ->latest('published_at')
            ->latest('id')
            ->limit(30)
            ->get();
    }
}
