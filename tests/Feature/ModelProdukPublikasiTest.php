<?php

namespace Tests\Feature;

use App\Enums\PostType;
use App\Enums\ProductCategory;
use App\Enums\ProductStatus;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelProdukPublikasiTest extends TestCase
{
    use RefreshDatabase;

    public function test_slug_produk_dibuat_unik_dan_tidak_berubah_saat_update(): void
    {
        $pertama = Product::factory()->create(['nama' => 'Kopi Robusta Banua']);
        $kedua = Product::factory()->create(['nama' => 'Kopi Robusta Banua']);
        $ketiga = Product::factory()->create(['nama' => 'Kopi Robusta Banua']);

        $this->assertSame('kopi-robusta-banua', $pertama->slug);
        $this->assertSame('kopi-robusta-banua-2', $kedua->slug);
        $this->assertSame('kopi-robusta-banua-3', $ketiga->slug);

        // Saat nama diubah, slug wajib tetap sama agar tautan lama tidak rusak.
        $pertama->update(['nama' => 'Kopi Arabika Premium']);
        $this->assertSame('kopi-robusta-banua', $pertama->fresh()->slug);
    }

    public function test_normalisasi_kontak_wa(): void
    {
        $produk1 = Product::factory()->create(['kontak_wa' => '0812-3456-7890']);
        $produk2 = Product::factory()->create(['kontak_wa' => '+62 812 3456 7891']);
        $produk3 = Product::factory()->create(['kontak_wa' => '6281234567892']);

        $this->assertSame('6281234567890', $produk1->kontak_wa);
        $this->assertSame('6281234567891', $produk2->kontak_wa);
        $this->assertSame('6281234567892', $produk3->kontak_wa);
    }

    public function test_stok_nol_dengan_status_available_otomatis_menjadi_out_of_stock(): void
    {
        $produk = Product::factory()->create([
            'status' => ProductStatus::Available,
            'stok' => 0,
        ]);

        $this->assertSame(ProductStatus::OutOfStock, $produk->fresh()->status);

        // Saat produk diedit menjadi stok 0 dan status available, ikut berubah.
        $produkAktif = Product::factory()->create([
            'status' => ProductStatus::Available,
            'stok' => 10,
        ]);
        $produkAktif->update(['stok' => 0, 'status' => ProductStatus::Available]);
        $this->assertSame(ProductStatus::OutOfStock, $produkAktif->fresh()->status);

        // Produk draft dengan stok 0 tetap draft.
        $draft = Product::factory()->create([
            'status' => ProductStatus::Draft,
            'stok' => 0,
        ]);
        $this->assertSame(ProductStatus::Draft, $draft->fresh()->status);
    }

    public function test_scope_terlihat_publik_unggulan_dan_pencarian_case_insensitive(): void
    {
        $publik = Product::factory()->unggulan()->create([
            'nama' => 'Biji Kopi Robusta',
            'status' => ProductStatus::Available,
            'kategori' => ProductCategory::PanganOlahan,
        ]);
        $habis = Product::factory()->habis()->create([
            'nama' => 'Bibit Cabai Rawit',
        ]);
        $draft = Product::factory()->draft()->unggulan()->create([
            'nama' => 'Kopi Draft Rahasia',
        ]);

        $idsPublik = Product::query()->terlihatPublik()->pluck('id_produk')->all();
        $this->assertContains($publik->id_produk, $idsPublik);
        $this->assertContains($habis->id_produk, $idsPublik);
        $this->assertNotContains($draft->id_produk, $idsPublik);

        $idsUnggulan = Product::query()->terlihatPublik()->unggulan()->pluck('id_produk')->all();
        $this->assertSame([$publik->id_produk], $idsUnggulan);

        // Pencarian KOPI harus cocok dengan "Biji Kopi Robusta" (case-insensitive).
        $hasilCari = Product::query()->terlihatPublik()->cari('KOPI')->pluck('id_produk')->all();
        $this->assertSame([$publik->id_produk], $hasilCari);
    }

    public function test_relasi_pengguna_ke_produk_dan_publikasi(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $produk = Product::factory()->create(['id_pengguna' => $admin->id_pengguna]);
        $post = Post::factory()->create(['id_pengguna' => $admin->id_pengguna]);

        $this->assertTrue($produk->pengguna->is($admin));
        $this->assertTrue($post->pengguna->is($admin));
        $this->assertCount(1, $admin->produk);
        $this->assertCount(1, $admin->publikasi);
    }

    public function test_model_post_slug_unik_cast_dan_scope_terbit(): void
    {
        $terbit = Post::factory()->berita()->create([
            'judul' => 'Panen Raya TEFA',
            'terbit_pada' => now()->subHour(),
        ]);
        $duplikat = Post::factory()->pengumuman()->create([
            'judul' => 'Panen Raya TEFA',
            'terbit_pada' => null,
        ]);
        $masaDepan = Post::factory()->berita()->create([
            'judul' => 'Jadwal Wisuda',
            'terbit_pada' => now()->addDay(),
        ]);

        $this->assertSame('panen-raya-tefa', $terbit->slug);
        $this->assertSame('panen-raya-tefa-2', $duplikat->slug);
        $this->assertSame(PostType::News, $terbit->jenis);
        $this->assertSame(PostType::Announcement, $duplikat->jenis);

        $idsTerbit = Post::query()->terbit()->pluck('id_publikasi')->all();
        $this->assertSame([$terbit->id_publikasi], $idsTerbit);
        $this->assertNotContains($duplikat->id_publikasi, $idsTerbit);
        $this->assertNotContains($masaDepan->id_publikasi, $idsTerbit);
    }
}
