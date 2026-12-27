<?php

namespace App\Enums;

/**
 * Jenis publikasi di kolom `publikasi.jenis`.
 */
enum PostType: string
{
    case News = 'news';
    case Announcement = 'announcement';

    public function label(): string
    {
        return match ($this) {
            self::News => 'Berita',
            self::Announcement => 'Pengumuman',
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
