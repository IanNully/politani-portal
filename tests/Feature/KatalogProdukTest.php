<?php

namespace Tests\Feature;

use App\Enums\ProductCategory;
use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KatalogProdukTest extends TestCase
{
    use RefreshDatabase;

    public function test_katalog_tidak_menampilkan_produk_draft(): void
    {
        $aktif = Product::factory()->create(['nama' => 'Selada Hidroponik']);
        $draft = Product::factory()->draft()->create(['nama' => 'Roti Manis Draft']);

        $response = $this->get(route('products.index'));

        $response->assertOk();
        $response->assertSee($aktif->nama);
        $response->assertDontSee($draft->nama);
    }

    public function test_pencarian_nama_case_insensitive(): void
    {
        $kopi = Product::factory()->create([
            'nama' => 'Kopi Robusta Bubuk 200 g',
            'kategori' => ProductCategory::PanganOlahan,
        ]);
        $bibit = Product::factory()->create([
            'nama' => 'Bibit Durian Okulasi',
            'kategori' => ProductCategory::PerbenihanPembibitan,
        ]);

        $this->get(route('products.index', ['q' => 'kopi']))
            ->assertOk()
            ->assertSee($kopi->nama)
            ->assertDontSee($bibit->nama);

        $this->get(route('products.index', ['q' => 'KOPI']))
            ->assertOk()
            ->assertSee($kopi->nama)
            ->assertDontSee($bibit->nama);
    }

    public function test_filter_kategori_status_dan_gabungan(): void
    {
        $kopiTersedia = Product::factory()->create([
            'nama' => 'Kopi Robusta Tersedia',
            'kategori' => ProductCategory::PanganOlahan,
            'status' => ProductStatus::Available,
        ]);
        $keripikHabis = Product::factory()->habis()->create([
            'nama' => 'Keripik Nangka Habis',
            'kategori' => ProductCategory::PanganOlahan,
        ]);
        $pupuk = Product::factory()->create([
            'nama' => 'Pupuk Organik Padat',
            'kategori' => ProductCategory::Saprotan,
        ]);

        $this->get(route('products.index', ['category' => 'saprotan']))
            ->assertOk()
            ->assertSee($pupuk->nama)
            ->assertDontSee($kopiTersedia->nama);

        $this->get(route('products.index', ['status' => 'out_of_stock']))
            ->assertOk()
            ->assertSee($keripikHabis->nama)
            ->assertDontSee($kopiTersedia->nama);

        $this->get(route('products.index', [
            'q' => 'kopi',
            'category' => 'pangan_olahan',
            'status' => 'available',
        ]))
            ->assertOk()
            ->assertSee($kopiTersedia->nama)
            ->assertDontSee($keripikHabis->nama)
            ->assertDontSee($pupuk->nama);
    }

    public function test_paginasi_sembilan_per_halaman_dan_mempertahankan_filter(): void
    {
        Product::factory()->count(11)->create([
            'nama' => 'Pupuk Organik',
            'kategori' => ProductCategory::Saprotan,
        ]);

        $response = $this->get(route('products.index', [
            'q' => 'pupuk',
            'category' => 'saprotan',
        ]));

        $response->assertOk();
        $response->assertViewHas('produk', fn ($produk): bool => $produk->count() === 9 && $produk->total() === 11);
        $response->assertSee('q=pupuk', false);
        $response->assertSee('category=saprotan', false);
    }

    public function test_empty_state_dan_tombol_reset_filter(): void
    {
        Product::factory()->create(['nama' => 'Selada Hidroponik']);

        $response = $this->get(route('products.index', ['q' => 'tidak-ada-xyz']));

        $response->assertOk();
        $response->assertSee('Produk tidak ditemukan');
        $response->assertSee('Reset filter');
    }

    public function test_detail_produk_tersedia_menampilkan_tombol_pesan_wa(): void
    {
        $produk = Product::factory()->create([
            'nama' => 'Kopi Robusta Bubuk 200 g',
            'nama_unit' => 'TEFA Pengolahan Pangan',
            'harga' => 38000,
            'satuan' => 'pack',
            'stok' => 50,
            'status' => ProductStatus::Available,
            'kontak_wa' => '081234567890',
        ]);

        $response = $this->get(route('products.show', $produk->slug));

        $response->assertOk();
        $response->assertSee($produk->nama);
        $response->assertSee($produk->nama_unit);
        $response->assertSee('Rp38.000');
        $response->assertSee('Pesan via WhatsApp');
        $response->assertSee('https://wa.me/6281234567890?text=', false);
    }

    public function test_detail_produk_habis_mengubah_label_tombol_wa(): void
    {
        $produk = Product::factory()->habis()->create([
            'nama' => 'Keripik Nangka',
            'kontak_wa' => '6281234567890',
        ]);

        $response = $this->get(route('products.show', $produk->slug));

        $response->assertOk();
        $response->assertSee('Habis');
        $response->assertSee('Tanya Ketersediaan via WhatsApp');
        $response->assertSee('https://wa.me/6281234567890?text=', false);
    }

    public function test_detail_produk_draft_atau_slug_tidak_ada_mengembalikan_404(): void
    {
        $draft = Product::factory()->draft()->create(['nama' => 'Roti Manis Draft']);

        $this->get(route('products.show', $draft->slug))->assertNotFound();
        $this->get(url('/produk/slug-tidak-pernah-ada'))->assertNotFound();
    }
}
