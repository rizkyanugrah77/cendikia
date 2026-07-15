<?php


namespace App\Enums;


enum ReturnBookCondition: string
{
    case GOOD = 'Sesuai';
    case DAMAGED = 'Rusak';
    case LOST = 'Hilang';

    // mengembalikan semua nilai dan menghasilkan array
    public static function options(): array
    {
        return collect(self::cases())->map(fn ($item) => [

            'label' => $item->value,
            'value' => $item->value,
        ])->values()->toArray();

    }
}
