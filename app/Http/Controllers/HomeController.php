<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman Beranda publik portal Politani Lembah Banua.
     */
    public function index(): View
    {
        return view('home', [
            'institusi' => config('portal.institusi'),
            'hero' => config('portal.hero'),
            'sambutan' => config('portal.sambutan'),
            'visiMisi' => config('portal.visi_misi'),
            'programStudi' => config('portal.program_studi'),
            'fasilitas' => config('portal.fasilitas'),
        ]);
    }
}
