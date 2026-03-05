<?php

namespace App\Enums;

enum BannerType: string
{
    case Promotion = 'promotion';
    case Information = 'information';

    public function label(): string
    {
        return match ($this) {
            self::Promotion => 'Promotion',
            self::Information => 'Information',
        };
    }
}
