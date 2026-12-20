<?php

namespace App\Models;

use App\Enums\PermissionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DownloadPermission extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'expires_at',
        'max_downloads',
        'used_downloads',
        'status',
        'note',
        'granted_by',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'status' => PermissionStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function fileUsages(): HasMany
    {
        return $this->hasMany(PermissionFileUsage::class, 'permission_id');
    }

    public function grantedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'granted_by');
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    /** مجوز فعال و منقضی‌نشده است؟ (سهمیه به‌تفکیک فایل بررسی می‌شود) */
    public function isUsable(): bool
    {
        return $this->status === PermissionStatus::Active
            && ! $this->isExpired();
    }

    /** تعداد دانلود مصرف‌شده برای یک فایل مشخص */
    public function usedFor(CourseFile $file): int
    {
        $usage = $this->fileUsages->firstWhere('file_id', $file->id);

        return (int) ($usage->used_downloads ?? 0);
    }

    /** سهمیه باقیمانده برای یک فایل مشخص؛ null یعنی نامحدود */
    public function remainingFor(CourseFile $file): ?int
    {
        if ($this->max_downloads === null) {
            return null;
        }

        return max(0, $this->max_downloads - $this->usedFor($file));
    }

    /** آیا برای این فایل سهمیه باقی مانده است؟ */
    public function hasQuotaFor(CourseFile $file): bool
    {
        if ($this->max_downloads === null) {
            return true;
        }

        return $this->usedFor($file) < $this->max_downloads;
    }

    /** سهمیه دانلود کل مجوز (برای نمایش)؛ null یعنی نامحدود */
    public function remainingDownloads(): ?int
    {
        if ($this->max_downloads === null) {
            return null;
        }

        return max(0, $this->max_downloads - $this->used_downloads);
    }
}
