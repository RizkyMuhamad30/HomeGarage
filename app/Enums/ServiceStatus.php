<?php

namespace App\Enums;

enum ServiceStatus: string
{
    case PENDING = 'pending';
    case DIAGNOSED = 'diagnosed';
    case REPAIRING = 'repairing';
    case DONE = 'done';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
