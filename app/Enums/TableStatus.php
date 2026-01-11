<?php

namespace App\Enums;

enum TableStatus: string
{
    case FREE = 'free';
    case OCCUPIED = 'occupied';
    case HELP_REQUESTED = 'help_requested';

    public function label(): string
    {
        return match($this) {
            self::FREE => 'Free',
            self::OCCUPIED => 'Occupied',
            self::HELP_REQUESTED => 'Help Requested',
        };
    }
}
