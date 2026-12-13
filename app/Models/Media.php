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
}
