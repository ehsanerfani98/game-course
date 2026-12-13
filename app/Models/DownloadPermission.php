<?php

namespace App\Models;

use App\Enums\PermissionStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function grantedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'granted_by');
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isExhausted(): bool
    {
        return $this->max_downloads !== null && $this->used_downloads >= $this->max_downloads;
    }

    public function isUsable(): bool
    {
        return $this->status === PermissionStatus::Active
            && ! $this->isExpired()
            && ! $this->isExhausted();
    }

    public function remainingDownloads(): ?int
    {
        if ($this->max_downloads === null) {
            return null;
        }

        return max(0, $this->max_downloads - $this->used_downloads);
    }
}
