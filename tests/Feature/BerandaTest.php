<?php

namespace Tests\Feature;

use Tests\TestCase;

class BerandaTest extends TestCase
{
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
}
