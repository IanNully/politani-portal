<?php

namespace Tests\Feature;

use App\Enums\ProductCategory;
use App\Enums\ProductStatus;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminProdukCrudTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_statistik_dashboard_sesuai_jumlah_data(): void
    {
        $admin = $this->admin();
        Product::factory()->count(3)->create(['status' => ProductStatus::Available]);
        Product::factory()->count(2)->habis()->create();
        Product::factory()->count(1)->draft()->create();

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalProduk', 6)
            ->assertViewHas('totalTersedia', 3)
            ->assertViewHas('totalHabis', 2)
            ->assertViewHas('totalDraft', 1);
    }

    public function test_admin_index_menampilkan_draft_filter_dan_paginasi_sepuluh(): void
    {
        $admin = $this->admin();
        Product::factory()->count(11)->create(['status' => ProductStatus::Available]);
        $draft = Product::factory()->draft()->create(['nama' => 'Produk Draft Admin']);

        $this->actingAs($admin)
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertViewHas('produk', fn ($p): bool => $p->count() === 10 && $p->total() === 12);

        $this->actingAs($admin)
            ->get(route('admin.products.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee($draft->nama);
    }

    public function test_admin_dapat_menambah_produk_dengan_gambar_dan_tampil_di_publik(): void
    {
        Storage::fake();
        $admin = $this->admin();
        $gambar = UploadedFile::fake()->image('kopi.jpg', 400, 300);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'nama' => 'Kopi Robusta Spesial',
                'kategori' => ProductCategory::PanganOlahan->value,
                'nama_unit' => 'TEFA Pengolahan',
                'harga' => 45000,
                'satuan' => 'pack',
                'stok' => 15,
                'status' => ProductStatus::Available->value,
                'unggulan' => '1',
                'deskripsi' => 'Kopi robusta sangrai pilihan.',
                'kontak_wa' => '0812-3456-7890',
                'gambar' => $gambar,
            ])
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('sukses');

        $produk = Product::query()->where('nama', 'Kopi Robusta Spesial')->firstOrFail();
        $this->assertSame($admin->id_pengguna, $produk->id_pengguna);
        $this->assertSame('6281234567890', $produk->kontak_wa);
        $this->assertTrue($produk->unggulan);
        $this->assertNotNull($produk->path_gambar);
        Storage::assertExists($produk->path_gambar);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee($produk->nama);
    }

    public function test_admin_dapat_mengubah_produk_hapus_gambar_lama_dan_slug_tetap(): void
    {
        Storage::fake();
        $admin = $this->admin();
        $gambarLama = UploadedFile::fake()->image('lama.jpg')->store('produk');
        $produk = Product::factory()->create([
            'nama' => 'Keripik Pisang',
            'path_gambar' => $gambarLama,
            'stok' => 10,
            'status' => ProductStatus::Available,
        ]);
        $slugAwal = $produk->slug;

        $this->actingAs($admin)
            ->put(route('admin.products.update', $produk), [
                'nama' => 'Keripik Pisang Cokelat',
                'kategori' => $produk->kategori->value,
                'nama_unit' => $produk->nama_unit,
                'harga' => 25000,
                'satuan' => 'pack',
                'stok' => 0,
                'status' => ProductStatus::Available->value,
                'deskripsi' => 'Diperbarui dengan rasa cokelat.',
                'kontak_wa' => '6281234567890',
                'gambar' => UploadedFile::fake()->image('baru.png'),
            ])
            ->assertRedirect(route('admin.products.index'));

        $produk->refresh();
        $this->assertSame($slugAwal, $produk->slug);
        $this->assertSame(ProductStatus::OutOfStock, $produk->status);
        $this->assertSame(25000, $produk->harga);
        Storage::assertMissing($gambarLama);
        Storage::assertExists((string) $produk->path_gambar);
    }

    public function test_admin_dapat_menghapus_produk_beserta_gambar(): void
    {
        Storage::fake();
        $admin = $this->admin();
        $path = UploadedFile::fake()->image('hapus.webp')->store('produk');
        $produk = Product::factory()->create(['path_gambar' => $path]);

        $this->actingAs($admin)
            ->delete(route('admin.products.destroy', $produk))
            ->assertRedirect(route('admin.products.index'))
            ->assertSessionHas('sukses');

        $this->assertDatabaseMissing('produk', ['id_produk' => $produk->id_produk]);
        Storage::assertMissing($path);
    }

    public function test_validasi_menolak_harga_negatif_wa_salah_dan_gambar_lebih_dari_2mb(): void
    {
        Storage::fake();
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'nama' => 'Produk Tidak Valid',
                'kategori' => ProductCategory::Saprotan->value,
                'nama_unit' => 'TEFA',
                'harga' => -100,
                'satuan' => 'kg',
                'stok' => -5,
                'status' => ProductStatus::Available->value,
                'deskripsi' => 'Uji validasi.',
                'kontak_wa' => '12345',
                'gambar' => UploadedFile::fake()->image('besar.jpg')->size(2500),
            ])
            ->assertSessionHasErrors(['harga', 'stok', 'kontak_wa', 'gambar']);
    }

    public function test_form_ubah_produk_terisi_otomatis_dan_rollback_saat_validasi_gagal(): void
    {
        $admin = $this->admin();
        $produk = Product::factory()->create([
            'nama' => 'Kopi Arabika Lembah',
            'kategori' => ProductCategory::PanganOlahan,
            'nama_unit' => 'TEFA Pengolahan Pangan',
            'harga' => 42000,
            'satuan' => 'pack',
            'stok' => 18,
            'status' => ProductStatus::Available,
            'unggulan' => true,
            'deskripsi' => 'Deskripsi awal kopi arabika.',
            'kontak_wa' => '6281234567890',
        ]);

        // 1. Halaman edit terisi otomatis tanpa atribut value="" duplikat.
        $editResponse = $this->actingAs($admin)
            ->get(route('admin.products.edit', $produk))
            ->assertOk();

        $html = $editResponse->getContent();
        $this->assertIsString($html);
        $this->assertStringNotContainsString('name="nama"'."\n".'            type="text"'."\n".'            value=""', $html);
        $editResponse->assertSee('value="Kopi Arabika Lembah"', false);
        $editResponse->assertSee('value="TEFA Pengolahan Pangan"', false);
        $editResponse->assertSee('value="42000"', false);
        $editResponse->assertSee('value="pack"', false);
        $editResponse->assertSee('value="18"', false);
        $editResponse->assertSee('value="6281234567890"', false);
        $editResponse->assertSee('Deskripsi awal kopi arabika.');

        // 2. Jika galat validasi saat update, nilai form kembali ke data awal database.
        $gagalResponse = $this->actingAs($admin)
            ->from(route('admin.products.edit', $produk))
            ->followingRedirects()
            ->put(route('admin.products.update', $produk), [
                'nama' => 'Nama Baru Tidak Jadi',
                'kategori' => ProductCategory::Saprotan->value,
                'nama_unit' => 'Unit Baru',
                'harga' => -5000,
                'satuan' => 'karung',
                'stok' => 99,
                'status' => ProductStatus::Draft->value,
                'deskripsi' => 'Deskripsi gagal simpan.',
                'kontak_wa' => '12345',
            ])
            ->assertOk();

        $gagalResponse->assertSee('value="Kopi Arabika Lembah"', false);
        $gagalResponse->assertSee('value="42000"', false);
        $gagalResponse->assertSee('Deskripsi awal kopi arabika.');
        $gagalResponse->assertDontSee('value="Nama Baru Tidak Jadi"', false);
        $gagalResponse->assertDontSee('Deskripsi gagal simpan.');
    }
}
