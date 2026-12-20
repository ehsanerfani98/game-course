<?php

namespace App\Enums;

enum FileType: string
{
    case Video = 'video';
    case Source = 'source';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Video => 'ویدیو',
            self::Source => 'سورس و فایل پروژه',
            self::Other => 'سایر',
        };
    }
}
