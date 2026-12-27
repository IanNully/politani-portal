<?php

namespace App\Http\Controllers;

use App\Enums\PostType;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Daftar berita dan pengumuman terbit dengan pencarian, filter jenis, dan paginasi.
     */
    public function index(Request $request): View
    {
        $kataKunci = trim((string) $request->query('q', ''));
        $jenis = (string) $request->query('type', '');

        $jenisValid = in_array($jenis, PostType::values(), true) ? $jenis : '';

        // Hanya publikasi yang sudah terbit (terbit_pada <= now()) yang tampil di publik.
        $publikasi = Post::query()
            ->terbit()
            ->cari($kataKunci)
            ->when($jenisValid !== '', fn ($query) => $query->where('jenis', $jenisValid))
            ->orderByDesc('terbit_pada')
            ->paginate(9)
            ->withQueryString();

        return view('posts.index', [
            'publikasi' => $publikasi,
            'daftarJenis' => PostType::cases(),
            'kataKunci' => $kataKunci,
            'jenisAktif' => $jenisValid,
            'adaFilter' => $kataKunci !== '' || $jenisValid !== '',
        ]);
    }

    /**
     * Detail artikel berita atau pengumuman berdasarkan slug.
     * Publikasi yang belum terbit (draft/jadwal masa depan) mengembalikan 404.
     */
    public function show(Post $post): View
    {
        if (! $post->sudahTerbit()) {
            abort(404);
        }

        $post->load('pengguna');

        $publikasiLainnya = Post::query()
            ->terbit()
            ->where('id_publikasi', '!=', $post->id_publikasi)
            ->orderByDesc('terbit_pada')
            ->limit(3)
            ->get();

        return view('posts.show', [
            'publikasi' => $post,
            'publikasiLainnya' => $publikasiLainnya,
        ]);
    }
}
