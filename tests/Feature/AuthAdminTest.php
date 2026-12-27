<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_akses_admin_tanpa_login_dialihkan_ke_halaman_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_dapat_login_dan_logout(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@politani.test',
            'password' => 'rahasia123',
            'role' => 'admin',
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'rahasia123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin TEFA');

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_login_salah_menampilkan_pesan_galat_generik(): void
    {
        User::factory()->create([
            'email' => 'admin@politani.test',
            'password' => 'rahasia123',
            'role' => 'admin',
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'admin@politani.test',
                'password' => 'password-salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors(['email' => 'Email atau password salah']);

        $this->assertGuest();
    }

    public function test_pengguna_non_admin_mendapat_403(): void
    {
        $penggunaBiasa = User::factory()->create(['role' => 'user']);

        $this->actingAs($penggunaBiasa)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_login_dibatasi_maksimal_lima_percobaan_per_menit(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'email' => 'admin@politani.test',
                'password' => 'salah',
            ])->assertStatus(302);
        }

        $this->post(route('login.store'), [
            'email' => 'admin@politani.test',
            'password' => 'salah',
        ])->assertStatus(429);
    }
}
