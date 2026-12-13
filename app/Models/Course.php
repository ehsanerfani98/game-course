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

    public function permissions(): HasMany
    {
        return $this->hasMany(DownloadPermission::class);
    }

    public function accessRequests(): HasMany
    {
        return $this->hasMany(AccessRequest::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', CourseStatus::Published->value);
    }

    public function isFree(): bool
    {
        return (int) $this->price <= 0;
    }

    public function filesCount(): int
    {
        return (int) ($this->files_count_cache ?? $this->files()->count());
    }
}
