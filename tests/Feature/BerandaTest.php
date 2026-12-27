<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BerandaTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_menampilkan_hero_sambutan_dan_visi_misi(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee(config('portal.hero.judul'));
        $response->assertSee(config('portal.hero.cta_utama.label'));
        $response->assertSee(config('portal.sambutan.nama_direktur'));
        $response->assertSee(config('portal.visi_misi.visi'));
        $response->assertSee(config('portal.visi_misi.misi.0'));
        $response->assertSee(config('portal.visi_misi.tujuan.0'));
    }

    public function test_beranda_menampilkan_seluruh_program_studi_dan_fasilitas(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();

        foreach (config('portal.program_studi') as $prodi) {
            $response->assertSee($prodi['nama']);
            $response->assertSee($prodi['jenjang']);
        }

        foreach (config('portal.fasilitas') as $fasilitas) {
            $response->assertSee($fasilitas['nama']);
        }
    }

    public function test_beranda_menampilkan_produk_unggulan_maks_enam_dan_tanpa_draft(): void
    {
        Product::factory()->count(7)->unggulan()->create();
        $habis = Product::factory()->unggulan()->habis()->create([
            'nama' => 'Produk Unggulan Habis',
            'diperbarui_pada' => now()->addMinute(),
        ]);
        $draft = Product::factory()->unggulan()->draft()->create([
            'nama' => 'Produk Draft Rahasia',
            'diperbarui_pada' => now()->addMinutes(5),
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee($habis->nama);
        $response->assertSee('Habis');
        $response->assertDontSee($draft->nama);
        $response->assertViewHas('produkUnggulan', function ($produkUnggulan): bool {
            return $produkUnggulan->count() === 6;
        });
    }
}
