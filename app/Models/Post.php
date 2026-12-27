<?php

namespace App\Models;

use App\Enums\PostType;
use Carbon\CarbonInterface;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Model Publikasi (berita dan pengumuman institusi).
 *
 * @property PostType $jenis
 * @property CarbonInterface|null $terbit_pada
 */
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    protected $table = 'publikasi';

    protected $primaryKey = 'id_publikasi';

    public const CREATED_AT = 'dibuat_pada';

    public const UPDATED_AT = 'diperbarui_pada';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'id_pengguna',
        'jenis',
        'judul',
        'slug',
        'isi',
        'terbit_pada',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'jenis' => PostType::class,
            'terbit_pada' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Slug dibuat otomatis saat create dan tidak diubah saat update.
        static::creating(function (Post $post): void {
            if (empty($post->slug)) {
                $post->slug = static::buatSlugUnik($post->judul);
            }
        });
    }

    /**
     * Buat slug unik dari judul publikasi. Bila sudah dipakai, tambahkan akhiran -2, -3, dst.
     */
    public static function buatSlugUnik(string $judul): string
    {
        $dasar = Str::slug($judul);
        $dasar = $dasar !== '' ? $dasar : 'publikasi';
        $slug = $dasar;
        $counter = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = "{$dasar}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    /**
     * Hanya publikasi yang sudah memiliki tanggal terbit dan tidak di masa depan.
     *
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopeTerbit(Builder $query): Builder
    {
        return $query
            ->whereNotNull('terbit_pada')
            ->where('terbit_pada', '<=', now());
    }

    /**
     * Pencarian judul publikasi yang case-insensitive di MySQL maupun PostgreSQL.
     *
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopeCari(Builder $query, ?string $kataKunci): Builder
    {
        $kataKunci = trim((string) $kataKunci);

        if ($kataKunci === '') {
            return $query;
        }

        return $query->whereLike('judul', "%{$kataKunci}%");
    }

    /**
     * Memeriksa apakah publikasi sudah terbit dan boleh dilihat pengunjung publik.
     */
    public function sudahTerbit(): bool
    {
        return $this->terbit_pada !== null && $this->terbit_pada->lessThanOrEqualTo(now());
    }

    /**
     * Penulis (pengguna) yang membuat publikasi ini.
     *
     * @return BelongsTo<User, $this>
     */
    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna', 'id_pengguna');
    }
}
