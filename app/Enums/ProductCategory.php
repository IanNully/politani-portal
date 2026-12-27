<?php

namespace App\Enums;

/**
 * Kategori produk TEFA. Disimpan sebagai string di kolom `produk.kategori`
 * (bukan ENUM database) agar kompatibel dengan MySQL dan PostgreSQL.
 */
enum ProductCategory: string
{
    case BudidayaHortikultura = 'budidaya_hortikultura';
    case PerbenihanPembibitan = 'perbenihan_pembibitan';
    case PanganOlahan = 'pangan_olahan';
    case Saprotan = 'saprotan';
    case JasaAlsintan = 'jasa_alsintan';

    /** Label yang ditampilkan ke pengguna. */
    public function label(): string
    {
        return match ($this) {
            self::BudidayaHortikultura => 'Hasil Budidaya & Hortikultura',
            self::PerbenihanPembibitan => 'Perbenihan & Pembibitan',
            self::PanganOlahan => 'Pangan Olahan',
            self::Saprotan => 'Sarana Produksi Pertanian (Saprotan)',
            self::JasaAlsintan => 'Jasa & Alsintan',
        };
    }

    /**
     * Daftar nilai untuk aturan validasi `Rule::in(...)`.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
