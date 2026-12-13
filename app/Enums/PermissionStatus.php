<?php

namespace App\Enums;

enum PermissionStatus: string
{
    case Active = 'active';
    case Revoked = 'revoked';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'فعال',
            self::Revoked => 'لغو شده',
        };
    }
}
