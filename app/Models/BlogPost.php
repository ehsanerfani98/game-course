<?php

namespace App\Models;

use App\Enums\BlogStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlogPost extends Model
{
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
}
