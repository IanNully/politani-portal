<?php

namespace App\Models;

use App\Enums\ProductCategory;
use App\Enums\ProductStatus;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Model Produk Unit Usaha Kampus / Teaching Factory (TEFA).
 *
 * @property ProductCategory $kategori
 * @property ProductStatus $status
 */
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    protected $table = 'produk';

    protected $primaryKey = 'id_produk';

    public const CREATED_AT = 'dibuat_pada';

    public const UPDATED_AT = 'diperbarui_pada';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_pengguna',
        'nama',
        'slug',
        'kategori',
        'nama_unit',
        'harga',
        'satuan',
        'stok',
        'status',
        'unggulan',
        'deskripsi',
        'path_gambar',
        'kontak_wa',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kategori' => ProductCategory::class,
            'status' => ProductStatus::class,
            'unggulan' => 'boolean',
            'harga' => 'integer',
            'stok' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Slug dibuat otomatis hanya saat produk pertama kali dibuat (create),
        // dan tidak berubah saat update agar tautan publik lama tetap valid.
        static::creating(function (Product $product): void {
            if (empty($product->slug)) {
                $product->slug = static::buatSlugUnik($product->nama);
            }
        });

        // Aturan bisnis stok 0: produk berstatus tersedia dengan stok 0
        // otomatis disimpan sebagai habis (out_of_stock).
        static::saving(function (Product $product): void {
            if ($product->status === ProductStatus::Available && (int) $product->stok === 0) {
                $product->status = ProductStatus::OutOfStock;
            }
        });
    }

    /**
     * Buat slug unik dari nama produk. Bila sudah dipakai, tambahkan akhiran -2, -3, dst.
     */
    public static function buatSlugUnik(string $nama): string
    {
        $dasar = Str::slug($nama);
        $dasar = $dasar !== '' ? $dasar : 'produk';
        $slug = $dasar;
        $counter = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = "{$dasar}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Normalisasi nomor WhatsApp: hapus spasi/tanda baca dan ubah awalan 0 menjadi 62.
     * Validasi format akhir (^62[0-9]{8,13}$) dilakukan di FormRequest.
     *
     * @return Attribute<string, string>
     */
    protected function kontakWa(): Attribute
    {
        return Attribute::make(
            set: function (?string $value): string {
                $bersih = preg_replace('/\D+/', '', (string) $value) ?? '';

                if (str_starts_with($bersih, '0')) {
                    $bersih = '62'.substr($bersih, 1);
                }

                return $bersih;
            },
        );
    }

    /**
     * Hanya produk selain draft yang boleh tampil di halaman publik.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeTerlihatPublik(Builder $query): Builder
    {
        return $query->where('status', '!=', ProductStatus::Draft);
    }

    /**
     * Filter produk yang ditandai unggulan untuk Beranda.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeUnggulan(Builder $query): Builder
    {
        return $query->where('unggulan', true);
    }

    /**
     * Pencarian nama produk yang case-insensitive di MySQL maupun PostgreSQL.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeCari(Builder $query, ?string $kataKunci): Builder
    {
        $kataKunci = trim((string) $kataKunci);

        if ($kataKunci === '') {
            return $query;
        }

        return $query->whereLike('nama', "%{$kataKunci}%");
    }

    /**
     * Admin (pengguna) yang membuat produk ini.
     *
     * @return BelongsTo<User, $this>
     */
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna', 'id_pengguna');
    }
}
