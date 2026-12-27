<?php

namespace Tests\Feature;

use App\Enums\PostType;
use App\Enums\ProductCategory;
use App\Enums\ProductStatus;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SkemaDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_tabel_dan_kolom_sesuai_database_md(): void
    {
        $this->assertTrue(Schema::hasColumns('users', ['id_pengguna', 'name', 'email', 'password', 'role', 'remember_token']));
        $this->assertTrue(Schema::hasColumns('produk', [
            'id_produk', 'id_pengguna', 'nama', 'slug', 'kategori', 'nama_unit', 'harga', 'satuan',
            'stok', 'status', 'unggulan', 'deskripsi', 'path_gambar', 'kontak_wa', 'dibuat_pada', 'diperbarui_pada',
        ]));
        $this->assertTrue(Schema::hasColumns('publikasi', [
            'id_publikasi', 'id_pengguna', 'jenis', 'judul', 'slug', 'isi', 'terbit_pada', 'dibuat_pada', 'diperbarui_pada',
        ]));
    }

    public function test_menghapus_pengguna_mengosongkan_fk_bukan_menghapus_produk(): void
    {
        $idPengguna = DB::table('users')->insertGetId([
            'name' => 'Admin', 'email' => 'admin@contoh.test', 'password' => 'x', 'role' => 'admin',
        ], 'id_pengguna');

        DB::table('produk')->insert([
            'id_pengguna' => $idPengguna, 'nama' => 'Kopi', 'slug' => 'kopi', 'kategori' => 'pangan_olahan',
            'nama_unit' => 'TEFA', 'harga' => 1000, 'satuan' => 'pack', 'stok' => 1, 'deskripsi' => 'x',
            'kontak_wa' => '6281234567890',
        ]);

        DB::table('users')->where('id_pengguna', $idPengguna)->delete();

        $produk = DB::table('produk')->where('slug', 'kopi')->first();
        $this->assertNotNull($produk);
        $this->assertNull($produk->id_pengguna);
        // Nilai default sesuai DATABASE.md
        $this->assertSame('draft', $produk->status);
        $this->assertEquals(0, $produk->unggulan);
    }

    public function test_slug_produk_harus_unik(): void
    {
        $data = [
            'nama' => 'Kopi', 'slug' => 'kopi', 'kategori' => 'pangan_olahan', 'nama_unit' => 'TEFA',
            'harga' => 1000, 'satuan' => 'pack', 'deskripsi' => 'x', 'kontak_wa' => '6281234567890',
        ];
        DB::table('produk')->insert($data);

        $this->expectException(QueryException::class);
        DB::table('produk')->insert($data);
    }

    public function test_nilai_enum_sesuai_prd(): void
    {
        $this->assertSame(
            ['budidaya_hortikultura', 'perbenihan_pembibitan', 'pangan_olahan', 'saprotan', 'jasa_alsintan'],
            ProductCategory::values(),
        );
        $this->assertSame(['available', 'out_of_stock', 'draft'], ProductStatus::values());
        $this->assertSame(['news', 'announcement'], PostType::values());
        $this->assertSame('Habis', ProductStatus::OutOfStock->label());
    }
}
