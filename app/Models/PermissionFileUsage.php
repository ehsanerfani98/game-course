<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مصرف دانلود هر فایل (لینک) در قالب یک مجوز — سهمیه دانلود برای هر لینک جدا محاسبه می‌شود
 */
class PermissionFileUsage extends Model
{
    protected $fillable = [
        'permission_id',
        'file_id',
        'used_downloads',
    ];

    public function permission(): BelongsTo
    {
        return $this->belongsTo(DownloadPermission::class, 'permission_id');
    }

    public function file(): BelongsTo
    {
        return $this->belongsTo(CourseFile::class, 'file_id');
    }
}
