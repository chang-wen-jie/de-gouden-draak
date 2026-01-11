<?php

namespace App\Enums;

enum OrderStatus: string
{
    case OPEN = 'open';
    case PAID = 'paid';
    case PREPARED = 'prepared';

    public function label(): string
    {
        return match($this) {
            self::OPEN => 'Free',
            self::PAID => 'Paid',
            self::PREPARED => 'Prepared',
        };
    }
}
