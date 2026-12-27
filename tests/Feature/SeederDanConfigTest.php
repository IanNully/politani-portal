<?php

namespace Tests\Feature;

use App\Enums\PostType;
use App\Enums\ProductStatus;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeederDanConfigTest extends TestCase
{
    use RefreshDatabase;

    public function test_config_portal_memuat_seluruh_bagian_wajib(): void
    {
        $this->assertNotEmpty(config('portal.institusi.nama'));
        $this->assertNotEmpty(config('portal.hero.judul'));
        $this->assertNotEmpty(config('portal.sambutan.nama_direktur'));
        $this->assertNotEmpty(config('portal.visi_misi.visi'));
        $this->assertCount(6, config('portal.program_studi'));
        $this->assertCount(5, config('portal.fasilitas'));
        $this->assertNotEmpty(config('portal.footer.alamat'));
    }

    public function test_database_seeder_mengisi_data_sesuai_prd_dan_idempotent(): void
    {
        config([
            'portal.seeder.admin_email' => 'admin@uji.test',
            'portal.seeder.admin_password' => 'rahasia-uji-123',
            'portal.seeder.contact_wa' => '6281234567890',
        ]);

        $this->seed(DatabaseSeeder::class);
        // Dijalankan dua kali tidak boleh menggandakan data.
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, User::query()->where('role', 'admin')->count());
        $this->assertSame(12, Product::query()->count());
        $this->assertGreaterThanOrEqual(4, Product::query()->terlihatPublik()->unggulan()->count());
        $this->assertSame(1, Product::query()->where('status', ProductStatus::Draft)->count());
        $this->assertGreaterThanOrEqual(1, Product::query()->where('status', ProductStatus::OutOfStock)->count());
        $this->assertSame(3, Post::query()->where('jenis', PostType::News)->count());
        $this->assertSame(5, Post::query()->where('jenis', PostType::Announcement)->count());
    }

    public function test_footer_merender_data_dari_config_portal(): void
    {
        $view = $this->blade('<x-footer />');

        $view->assertSee(config('portal.footer.alamat'));
        $view->assertSee(config('portal.footer.telepon'));
        $view->assertSee(config('portal.institusi.keterangan_akademik'));
    }
}
