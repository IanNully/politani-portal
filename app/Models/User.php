<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Primary key bernama id_pengguna (lihat docs/DATABASE.md). */
    protected $primaryKey = 'id_pengguna';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Produk TEFA yang dibuat oleh pengguna ini.
     *
     * @return HasMany<Product, $this>
     */
    public function produk(): HasMany
    {
        return $this->hasMany(Product::class, 'id_pengguna', 'id_pengguna');
    }

    /**
     * Publikasi (berita/pengumuman) yang ditulis oleh pengguna ini.
     *
     * @return HasMany<Post, $this>
     */
    public function publikasi(): HasMany
    {
        return $this->hasMany(Post::class, 'id_pengguna', 'id_pengguna');
    }
}
