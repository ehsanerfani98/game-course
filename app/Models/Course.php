<?php

namespace App\Models;

use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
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
}
