<?php

namespace Tests\Feature;

use App\Enums\PostType;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPostCrudTest extends TestCase
{
    use RefreshDatabase;

    private function buatAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_akses_admin_posts_wajib_login_dan_role_admin(): void
    {
        $this->get(route('admin.posts.index'))
            ->assertRedirect(route('login'));

        $nonAdmin = User::factory()->create(['role' => 'guest']);
        $this->actingAs($nonAdmin)
            ->get(route('admin.posts.index'))
            ->assertForbidden();
    }

    public function test_admin_index_menampilkan_draft_filter_dan_paginasi_sepuluh(): void
    {
        $admin = $this->buatAdmin();

        Post::factory()->count(11)->berita()->create();
        $draft = Post::factory()->pengumuman()->belumTerbit()->create([
            'judul' => 'Pengumuman Draft Khusus',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.posts.index', ['status' => 'draft']))
            ->assertOk()
            ->assertSee($draft->judul);

        $this->actingAs($admin)
            ->get(route('admin.posts.index'))
            ->assertOk()
            ->assertViewHas('publikasi', fn ($p): bool => $p->count() === 10);
    }

    public function test_admin_dapat_menambah_publikasi_terbit_dan_draft(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), [
                'judul' => 'Kelulusan Angkatan Pertama D3 Uji',
                'jenis' => PostType::News->value,
                'isi' => 'Isi berita kelulusan uji.',
                'terbit_pada' => now()->subHour()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('admin.posts.index'));

        $terbit = Post::query()->where('judul', 'Kelulusan Angkatan Pertama D3 Uji')->firstOrFail();
        $this->assertSame($admin->id_pengguna, $terbit->id_pengguna);

        $this->get(route('posts.show', $terbit))
            ->assertOk()
            ->assertSee('Kelulusan Angkatan Pertama D3 Uji');

        // Publikasi tanpa terbit_pada menjadi draft (404 di publik).
        $this->actingAs($admin)
            ->post(route('admin.posts.store'), [
                'judul' => 'Pengumuman PMB Draft',
                'jenis' => PostType::Announcement->value,
                'isi' => 'Belum terbit.',
                'terbit_pada' => null,
            ])
            ->assertRedirect(route('admin.posts.index'));

        $draft = Post::query()->where('judul', 'Pengumuman PMB Draft')->firstOrFail();
        $this->get(route('posts.show', $draft))->assertNotFound();
    }

    public function test_admin_dapat_mengubah_publikasi_dengan_slug_tetap(): void
    {
        $admin = $this->buatAdmin();
        $post = Post::factory()->berita()->create([
            'judul' => 'Judul Awal Berita',
            'slug' => 'judul-awal-berita',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.posts.update', $post), [
                'judul' => 'Judul Berita Diperbarui',
                'jenis' => PostType::Announcement->value,
                'isi' => 'Isi diperbarui.',
                'terbit_pada' => now()->subHour()->format('Y-m-d\TH:i'),
            ])
            ->assertRedirect(route('admin.posts.index'));

        $post->refresh();
        $this->assertSame('judul-awal-berita', $post->slug);
        $this->assertSame('Judul Berita Diperbarui', $post->judul);
        $this->assertSame(PostType::Announcement, $post->jenis);
    }

    public function test_admin_dapat_menghapus_publikasi(): void
    {
        $admin = $this->buatAdmin();
        $post = Post::factory()->berita()->create();

        $this->actingAs($admin)
            ->delete(route('admin.posts.destroy', $post))
            ->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseMissing('publikasi', ['id_publikasi' => $post->id_publikasi]);
    }

    public function test_validasi_menolak_input_tidak_valid(): void
    {
        $admin = $this->buatAdmin();

        $this->actingAs($admin)
            ->post(route('admin.posts.store'), [
                'judul' => '',
                'jenis' => 'tidak_valid',
                'isi' => '',
                'terbit_pada' => 'bukan-tanggal',
            ])
            ->assertSessionHasErrors(['judul', 'jenis', 'isi', 'terbit_pada']);
    }

    public function test_form_edit_publikasi_terisi_otomatis_dan_rollback_saat_validasi_gagal(): void
    {
        $admin = $this->buatAdmin();
        $post = Post::factory()->berita()->create([
            'judul' => 'Judul Awal Publikasi',
            'isi' => 'Isi awal publikasi.',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.posts.edit', $post))
            ->assertOk()
            ->assertSee('value="Judul Awal Publikasi"', false)
            ->assertSee('Isi awal publikasi.');

        $this->actingAs($admin)
            ->from(route('admin.posts.edit', $post))
            ->followingRedirects()
            ->put(route('admin.posts.update', $post), [
                'judul' => 'Judul Gagal Update',
                'jenis' => 'jenis_salah',
                'isi' => 'Isi gagal update.',
                'terbit_pada' => 'bukan-tanggal',
            ])
            ->assertOk()
            ->assertSee('value="Judul Awal Publikasi"', false)
            ->assertSee('Isi awal publikasi.')
            ->assertDontSee('value="Judul Gagal Update"', false)
            ->assertDontSee('Isi gagal update.');
    }
}
