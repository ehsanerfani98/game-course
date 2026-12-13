<?php

namespace App\Enums;

enum FileSource: string
{
    case Local = 'local';
    case External = 'external';

    public function label(): string
    {
        return match ($this) {
            self::Local => 'فایل سرور',
            self::External => 'لینک خارجی',
        };
    }
}
