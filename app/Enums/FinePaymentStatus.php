<?php


namespace App\Enums;

enum FinePaymentStatus: string
{
    case PENDING = 'Pending';
    case SUCCESS = 'Sukses';
    case FAILED = 'Gagal';

    // mengembalikan semua nilai dan menghasilkan array
    public static function options(): array
    {
        return collect(self::cases())->map(fn ($item) => [

            'label' => $item->value,
            'value' => $item->value,
        ])->values()->toArray();

    }
}
