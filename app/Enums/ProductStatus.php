<?php

namespace App\Enums;

/**
 * Status produk di kolom `produk.status`.
 * `draft` tidak tampil di halaman publik (detailnya mengembalikan 404).
 */
enum ProductStatus: string
{
    case Available = 'available';
    case OutOfStock = 'out_of_stock';
    case Draft = 'draft';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Tersedia',
            self::OutOfStock => 'Habis',
            self::Draft => 'Draft',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
