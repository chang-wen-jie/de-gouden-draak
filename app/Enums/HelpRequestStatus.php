<?php

namespace App\Enums;

enum HelpRequestStatus: string
{
    case PENDING = 'pending';
    CASE RESOLVED = 'resolved';

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Pending',
            self::RESOLVED => 'Resolved',
        };
    }
}
