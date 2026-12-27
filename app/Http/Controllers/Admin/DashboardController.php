<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan statistik produk TEFA untuk admin.
     */
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalProduk' => Product::query()->count(),
            'totalTersedia' => Product::query()->where('status', ProductStatus::Available)->count(),
            'totalHabis' => Product::query()->where('status', ProductStatus::OutOfStock)->count(),
            'totalDraft' => Product::query()->where('status', ProductStatus::Draft)->count(),
        ]);
    }
}
