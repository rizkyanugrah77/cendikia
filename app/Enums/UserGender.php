<?php


namespace App\Enums;


enum UserGender: string{

    case MALE = 'Laki-laki';
    case FEMALE = "Perempuan";

    // mengembalikan semua nilai dan menghasilkan array

    public static function options(): array
    {
        return collect(self::cases())->map(fn ($item) => [

            'label' => $item->label,
            'value' => $item->value,
        ])->values()->toArray();

    }
}
