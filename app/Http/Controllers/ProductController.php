<?php

namespace App\Http\Controllers;

use App\Enums\ProductCategory;
use App\Enums\ProductStatus;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Menampilkan katalog produk TEFA publik dengan pencarian, filter, dan paginasi.
     */
    public function index(Request $request): View
    {
        $kataKunci = trim((string) $request->query('q', ''));
        $kategori = (string) $request->query('category', '');
        $status = (string) $request->query('status', '');

        $kategoriValid = in_array($kategori, ProductCategory::values(), true) ? $kategori : '';
        $statusPublik = [ProductStatus::Available->value, ProductStatus::OutOfStock->value];
        $statusValid = in_array($status, $statusPublik, true) ? $status : '';

        $produk = Product::query()
            ->terlihatPublik()
            ->cari($kataKunci)
            ->when($kategoriValid !== '', fn ($query) => $query->where('kategori', $kategoriValid))
            ->when($statusValid !== '', fn ($query) => $query->where('status', $statusValid))
            ->orderByDesc('unggulan')
            ->orderByDesc('diperbarui_pada')
            ->paginate(9)
            ->withQueryString();

        return view('products.index', [
            'produk' => $produk,
            'daftarKategori' => ProductCategory::cases(),
            'kataKunci' => $kataKunci,
            'kategoriAktif' => $kategoriValid,
            'statusAktif' => $statusValid,
            'adaFilter' => $kataKunci !== '' || $kategoriValid !== '' || $statusValid !== '',
        ]);
    }
}
