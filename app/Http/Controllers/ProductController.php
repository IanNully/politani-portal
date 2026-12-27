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

    /**
     * Menampilkan detail produk TEFA. Produk draft wajib mengembalikan 404.
     */
    public function show(Product $product): View
    {
        if ($product->status === ProductStatus::Draft) {
            abort(404);
        }

        $hargaFormat = number_format($product->harga, 0, ',', '.');
        $sedangHabis = $product->status === ProductStatus::OutOfStock;

        // Format pesan otomatis WhatsApp sesuai status ketersediaan produk (PRD §C.2.3).
        $pesanWa = $sedangHabis
            ? "Halo {$product->nama_unit}, apakah {$product->nama} (Rp{$hargaFormat}/{$product->satuan}) akan segera tersedia kembali?"
            : "Halo {$product->nama_unit}, saya ingin memesan {$product->nama} (Rp{$hargaFormat}/{$product->satuan}). Apakah masih tersedia?";

        $urlWa = 'https://wa.me/'.$product->kontak_wa.'?text='.rawurlencode($pesanWa);

        return view('products.show', [
            'produk' => $product,
            'hargaFormat' => $hargaFormat,
            'sedangHabis' => $sedangHabis,
            'urlWa' => $urlWa,
        ]);
    }
}
