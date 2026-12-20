<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Open = 'open';
    case Answered = 'answered';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'در انتظار پاسخ',
            self::Answered => 'پاسخ داده شده',
            self::Closed => 'بسته شده',
        };
    }
}
