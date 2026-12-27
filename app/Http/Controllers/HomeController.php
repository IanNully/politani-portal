<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman Beranda publik portal Politani Lembah Banua.
     */
    public function index(): View
    {
        // Maksimal 6 produk unggulan selain draft, diurutkan dari yang terakhir diperbarui.
        $produkUnggulan = Product::query()
            ->terlihatPublik()
            ->unggulan()
            ->orderByDesc('diperbarui_pada')
            ->limit(6)
            ->get();

        return view('home', [
            'institusi' => config('portal.institusi'),
            'hero' => config('portal.hero'),
            'sambutan' => config('portal.sambutan'),
            'visiMisi' => config('portal.visi_misi'),
            'programStudi' => config('portal.program_studi'),
            'produkUnggulan' => $produkUnggulan,
            'fasilitas' => config('portal.fasilitas'),
        ]);
    }
}
