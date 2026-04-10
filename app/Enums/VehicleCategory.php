<?php

namespace App\Enums;

enum VehicleCategory: string
{
    case SPORT = 'sport';
    case BEBEK = 'bebek';
    case MATIC = 'matic';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
