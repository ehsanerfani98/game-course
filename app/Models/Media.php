<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'uploaded_by',
        'path',
        'original_name',
        'mime',
        'size_bytes',
        'width',
        'height',
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /** آیا این آیتم تصویر است؟ */
    public function isImage(): bool
    {
        return str_starts_with((string) $this->mime, 'image/');
    }

    /**
     * آیا این مسیر مربوط به کتابخانه رسانه است؟
     * فایل‌های کتابخانه رسانه فقط از خود بخش رسانه حذف می‌شوند؛
     * جایگزینی کاور دوره یا تصویر هیرو نباید فایل کتابخانه را پاک کند.
     */
    public static function isLibraryPath(?string $path): bool
    {
        if ($path === null || $path === '' || str_contains($path, '..')) {
            return false;
        }

        return self::query()->where('path', $path)->exists();
    }
}
