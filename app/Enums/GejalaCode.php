<?php

namespace App\Enums;

enum GejalaCode: string
{
    case TENAGA_MELEMAH = 'tenaga_melemah';
    case STARTER_LEMAH = 'starter_lemah';
    case MESIN_TERSENDAT = 'mesin_tersendat';
    case SUARA_KASAR = 'suara_kasar';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
