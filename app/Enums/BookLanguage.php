<?php

namespace App\Enums;

enum BookLanguage: string
{
    case ENGLISH = 'English';
    case INDONESIA = 'Indonesia';
    case JAPANESE = 'Jepang';

    // mengembalikan semua nilai dan menghasilkan array
    public static function options(): array
    {
        return collect(self::cases())->map(fn ($item) => [

            'label' => $item->name,
            'value' => $item->value,
        ])->values()->toArray();

    }
}
