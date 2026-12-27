<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductCategory;
use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Daftar seluruh produk (termasuk draft) untuk admin, 10 per halaman.
     */
    public function index(Request $request): View
    {
        $kataKunci = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('category', '');
        $status = (string) $request->query('status', '');

        $kategoriValid = in_array($kategori, ProductCategory::values(), true) ? $kategori : '';
        $statusValid = in_array($status, ProductStatus::values(), true) ? $status : '';

        $produk = Product::query()
            ->cari($kataKunci)
            ->when($kategoriValid !== '', fn ($query) => $query->where('kategori', $kategoriValid))
            ->when($statusValid !== '', fn ($query) => $query->where('status', $statusValid))
            ->orderByDesc('diperbarui_pada')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', [
            'produk' => $produk,
            'daftarKategori' => ProductCategory::cases(),
            'daftarStatus' => ProductStatus::cases(),
            'kataKunci' => $kataKunci,
            'kategoriAktif' => $kategoriValid,
            'statusAktif' => $statusValid,
            'adaFilter' => $kataKunci !== '' || $kategoriValid !== '' || $statusValid !== '',
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'daftarKategori' => ProductCategory::cases(),
            'daftarStatus' => ProductStatus::cases(),
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();
        unset($data['gambar']);

        // Disk default mengikuti .env: `public` di lokal, `s3` (Supabase Storage) di produksi.
        if ($request->hasFile('gambar')) {
            $data['path_gambar'] = $request->file('gambar')->store('produk');
        }

        $data['id_pengguna'] = Auth::id();

        $produk = Product::query()->create($data);

        return redirect()
            ->route('admin.products.index')
            ->with('sukses', "Produk \"{$produk->nama}\" berhasil ditambahkan.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'produk' => $product,
            'daftarKategori' => ProductCategory::cases(),
            'daftarStatus' => ProductStatus::cases(),
        ]);
    }

    public function update(StoreProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        unset($data['gambar']);

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama agar berkas tidak menumpuk di storage.
            if ($product->path_gambar) {
                Storage::delete($product->path_gambar);
            }

            $data['path_gambar'] = $request->file('gambar')->store('produk');
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('sukses', "Produk \"{$product->nama}\" berhasil diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $nama = $product->nama;

        if ($product->path_gambar) {
            Storage::delete($product->path_gambar);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('sukses', "Produk \"{$nama}\" berhasil dihapus.");
    }
}
