<?php

namespace App\Models;

use App\Enums\CommentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseComment extends Model
{
    protected $fillable = [
        'course_id',
        'user_id',
        'parent_id',
        'body',
        'status',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => CommentStatus::class,
            'approved_at' => 'datetime',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->oldest();
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', CommentStatus::Approved);
    }

    /** آیا این نظر پاسخ مدیریت است؟ */
    public function isStaffReply(): bool
    {
        return $this->user?->isAdmin() ?? false;
    }

    /** آیا کاربر فعلی حق حذف این نظر را دارد؟ */
    public function canBeDeletedBy(User $user): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // کاربر فقط نظرهای خودش که هنوز منتشر نشده‌اند را می‌تواند حذف کند
        return $this->user_id === $user->id && $this->status !== CommentStatus::Approved;
    }
}
