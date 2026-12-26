<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class KomponenUiTest extends TestCase
{
    public function test_badge_menampilkan_label_sesuai_status(): void
    {
        $this->assertStringContainsString('Tersedia', Blade::render('<x-badge status="available" />'));
        $this->assertStringContainsString('Habis', Blade::render('<x-badge status="out_of_stock" />'));
        $this->assertStringContainsString('Draft', Blade::render('<x-badge status="draft" />'));
    }

    public function test_button_dengan_href_menjadi_tautan(): void
    {
        $html = Blade::render('<x-button href="/produk">Lihat</x-button>');

        $this->assertStringContainsString('<a href="/produk"', $html);
    }

    public function test_navbar_dan_footer_punya_tautan_produk(): void
    {
        $html = Blade::render('<x-navbar /><x-footer />');

        $this->assertStringContainsString('/produk', $html);
        $this->assertStringContainsString('Proyek akademik, data fiktif.', $html);
    }
}
