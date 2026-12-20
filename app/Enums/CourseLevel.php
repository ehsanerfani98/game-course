<?php

namespace App\Enums;

enum CourseLevel: string
{
    case Beginner = 'beginner';
    case Intermediate = 'intermediate';
    case Advanced = 'advanced';

    public function label(): string
    {
        return match ($this) {
            self::Beginner => 'مقدماتی',
            self::Intermediate => 'متوسط',
            self::Advanced => 'پیشرفته',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Beginner => 'emerald',
            self::Intermediate => 'amber',
            self::Advanced => 'rose',
        };
    }
}
