<?php

namespace App\Models;

use App\Enums\FileSource;
use App\Enums\FileType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseFile extends Model
{
    protected $fillable = [
        'course_id',
        'chapter_id',
        'title',
        'description',
        'type',
        'source',
        'file_path',
        'external_url',
        'original_name',
        'size_bytes',
        'sort',
    ];

    protected function casts(): array
    {
        return [
            'type' => FileType::class,
            'source' => FileSource::class,
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(CourseChapter::class);
    }

    public function isLocal(): bool
    {
        return $this->source === FileSource::Local;
    }
}
