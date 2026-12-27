<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostType;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Daftar seluruh berita & pengumuman (termasuk draft) untuk admin, 10 per halaman.
     */
    public function index(Request $request): View
    {
        $kataKunci = trim((string) $request->query('q', ''));
        $jenis = (string) $request->query('type', '');
        $status = (string) $request->query('status', '');

        $jenisValid = in_array($jenis, PostType::values(), true) ? $jenis : '';
        $statusValid = in_array($status, ['published', 'draft'], true) ? $status : '';

        $publikasi = Post::query()
            ->cari($kataKunci)
            ->when($jenisValid !== '', fn ($query) => $query->where('jenis', $jenisValid))
            ->when($statusValid === 'published', fn ($query) => $query->terbit())
            ->when($statusValid === 'draft', function ($query) {
                $query->where(function ($sub) {
                    $sub->whereNull('terbit_pada')
                        ->orWhere('terbit_pada', '>', now());
                });
            })
            ->orderByDesc('diperbarui_pada')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'publikasi' => $publikasi,
            'daftarJenis' => PostType::cases(),
            'kataKunci' => $kataKunci,
            'jenisAktif' => $jenisValid,
            'statusAktif' => $statusValid,
            'adaFilter' => $kataKunci !== '' || $jenisValid !== '' || $statusValid !== '',
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.create', [
            'daftarJenis' => PostType::cases(),
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['id_pengguna'] = Auth::id();

        $publikasi = Post::query()->create($data);

        return redirect()
            ->route('admin.posts.index')
            ->with('sukses', "Publikasi \"{$publikasi->judul}\" berhasil ditambahkan.");
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', [
            'publikasi' => $post,
            'daftarJenis' => PostType::cases(),
        ]);
    }

    public function update(StorePostRequest $request, Post $post): RedirectResponse
    {
        $post->update($request->validated());

        return redirect()
            ->route('admin.posts.index')
            ->with('sukses', "Publikasi \"{$post->judul}\" berhasil diperbarui.");
    }

    public function destroy(Post $post): RedirectResponse
    {
        $judul = $post->judul;
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('sukses', "Publikasi \"{$judul}\" berhasil dihapus.");
    }
}
