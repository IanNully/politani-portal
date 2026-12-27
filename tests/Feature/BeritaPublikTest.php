<?php

namespace Tests\Feature;

use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeritaPublikTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_berita_menampilkan_publikasi_terbit_dan_menyembunyikan_belum_terbit(): void
    {
        $berita = Post::factory()->berita()->create(['judul' => 'Kelulusan Angkatan Pertama D3']);
        $pengumuman = Post::factory()->pengumuman()->create(['judul' => 'Penerimaan Mahasiswa Baru']);
        $draft = Post::factory()->berita()->belumTerbit()->create(['judul' => 'Draft Rahasia']);
        $terjadwal = Post::factory()->berita()->create([
            'judul' => 'Berita Masa Depan',
            'terbit_pada' => now()->addDays(2),
        ]);

        $response = $this->get(route('posts.index'));

        $response->assertOk();
        $response->assertSee($berita->judul);
        $response->assertSee($pengumuman->judul);
        $response->assertDontSee($draft->judul);
        $response->assertDontSee($terjadwal->judul);
    }

    public function test_pencarian_case_insensitive_filter_jenis_dan_paginasi_mempertahankan_filter(): void
    {
        Post::factory()->berita()->create(['judul' => 'Kelulusan Angkatan Pertama Program D3']);
        Post::factory()->pengumuman()->create(['judul' => 'Informasi Penerimaan Mahasiswa Baru']);

        $this->get(route('posts.index', ['q' => 'kelulusan']))
            ->assertOk()
            ->assertSee('Kelulusan Angkatan Pertama Program D3')
            ->assertDontSee('Informasi Penerimaan Mahasiswa Baru');

        $this->get(route('posts.index', ['q' => 'KELULUSAN']))
            ->assertOk()
            ->assertSee('Kelulusan Angkatan Pertama Program D3');

        $this->get(route('posts.index', ['type' => 'announcement']))
            ->assertOk()
            ->assertSee('Informasi Penerimaan Mahasiswa Baru')
            ->assertDontSee('Kelulusan Angkatan Pertama Program D3');

        Post::factory()->count(10)->berita()->create(['judul' => 'Berita Kampus Tambahan']);

        $halaman2 = $this->get(route('posts.index', ['type' => 'news', 'page' => 2]));
        $halaman2->assertOk();
        $halaman2->assertSee('type=news', false);
    }

    public function test_empty_state_dan_reset_filter(): void
    {
        $response = $this->get(route('posts.index', ['q' => 'tidak-ada-sama-sekali']));

        $response->assertOk();
        $response->assertSee('Publikasi tidak ditemukan');
        $response->assertSee('Reset filter');
    }

    public function test_detail_berita_terbit_berhasil_dan_belum_terbit_404(): void
    {
        $terbit = Post::factory()->berita()->create([
            'judul' => 'Kelulusan Angkatan Pertama D3',
            'isi' => 'Isi berita kelulusan perdana.',
        ]);
        $draft = Post::factory()->berita()->belumTerbit()->create([
            'judul' => 'Draft Belum Terbit',
        ]);

        $this->get(route('posts.show', $terbit))
            ->assertOk()
            ->assertSee('Kelulusan Angkatan Pertama D3')
            ->assertSee('Isi berita kelulusan perdana.');

        $this->get(route('posts.show', $draft))->assertNotFound();
        $this->get('/berita/slug-tidak-ada')->assertNotFound();
    }
}
