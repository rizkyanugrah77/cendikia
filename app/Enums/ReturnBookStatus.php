<?php


namespace App\Enums;


enum ReturnBookStatus: string
{
    case RETURNED = 'Dikembalikan';
    case CHECKED = 'Pengecekan';
    case FINE = 'Denda';

    // mengembalikan semua nilai dan menghasilkan array
    public static function options(): array
    {
        return collect(self::cases())->map(fn ($item) => [
            'label' => $item->label,
            'value' => $item->value,
        ])->values()->toArray();

    }
}
