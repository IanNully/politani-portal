<?php

namespace App\Http\Controllers;

use App\Enums\PostType;
use App\Models\Post;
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

        $berita = Post::query()
            ->terbit()
            ->where('jenis', PostType::News)
            ->orderByDesc('terbit_pada')
            ->limit(3)
            ->get();

        $pengumuman = Post::query()
            ->terbit()
            ->where('jenis', PostType::Announcement)
            ->orderByDesc('terbit_pada')
            ->limit(5)
            ->get();

        return view('home', [
            'institusi' => config('portal.institusi'),
            'hero' => config('portal.hero'),
            'sambutan' => config('portal.sambutan'),
            'visiMisi' => config('portal.visi_misi'),
            'programStudi' => config('portal.program_studi'),
            'produkUnggulan' => $produkUnggulan,
            'berita' => $berita,
            'pengumuman' => $pengumuman,
            'fasilitas' => config('portal.fasilitas'),
        ]);
    }
}
