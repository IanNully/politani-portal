{{--
    Kartu produk TEFA yang dipakai ulang di Beranda dan Katalog.
    Mobile (< md, 360 px): tata letak horizontal ringkas sesuai Revisi 2 Stitch
    (foto persegi di kiri; badge kategori, status, nama, dan harga di kanan).
    Desktop (>= md, 1366 px): kartu vertikal grid 3 kolom dengan rasio foto 4:3.
--}}
@props(['produk'])

@php
    $urlGambar = $produk->path_gambar ? \Illuminate\Support\Facades\Storage::url($produk->path_gambar) : null;
@endphp

<article class="group rounded-xl bg-surface border border-outline-variant overflow-hidden flex flex-col hover:border-secondary transition-colors duration-state-change ease-state-change">
    <a href="{{ url('/produk/'.$produk->slug) }}" class="flex flex-row items-center gap-3 p-3 md:flex-col md:items-stretch md:gap-0 md:p-0 flex-1 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-primary">
        <div class="relative w-24 h-24 shrink-0 rounded-lg md:w-full md:h-auto md:aspect-[4/3] md:rounded-none bg-surface-variant overflow-hidden">
            @if ($urlGambar)
                <img
                    src="{{ $urlGambar }}"
                    alt="{{ $produk->nama }}"
                    class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-state-change ease-state-change"
                    loading="lazy"
                >
            @else
                <div class="w-full h-full flex flex-col items-center justify-center gap-1 md:gap-2 text-secondary">
                    <span class="material-symbols-outlined text-[28px] md:text-[40px]" aria-hidden="true">inventory_2</span>
                    <span class="hidden md:inline font-label text-label-sm">Foto Segera Hadir</span>
                </div>
            @endif

            @if ($produk->status === \App\Enums\ProductStatus::OutOfStock)
                <div class="hidden md:block absolute top-3 left-3">
                    <x-badge status="out_of_stock" />
                </div>
            @elseif ($produk->unggulan)
                <div class="hidden md:block absolute top-3 left-3">
                    <x-badge status="featured" />
                </div>
            @endif
        </div>

        <div class="min-w-0 flex-1 flex flex-col gap-1 md:gap-2 md:p-gutter-lg">
            {{-- Badge kategori & status sejajar pada tampilan mobile (Revisi 2 Stitch) --}}
            <div class="flex flex-wrap items-center gap-1.5 md:hidden">
                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-surface-variant font-label text-[11px] leading-tight text-secondary truncate max-w-full">
                    {{ $produk->kategori->label() }}
                </span>
                <x-badge :status="$produk->status->value" class="px-2! py-0.5! text-[11px]! leading-tight" />
            </div>

            {{-- Label kategori pada tampilan desktop --}}
            <p class="hidden md:block font-label text-label-sm text-secondary">
                {{ $produk->kategori->label() }}
            </p>

            <h3 class="font-title text-body-lg md:text-title-md font-semibold text-on-surface leading-snug line-clamp-2 group-hover:text-primary transition-colors duration-state-change ease-state-change">
                {{ $produk->nama }}
            </h3>

            <div class="mt-0.5 md:mt-auto md:pt-2 flex items-baseline gap-1 flex-wrap">
                <span class="font-mono text-body-md md:text-title-md font-semibold text-primary">
                    Rp{{ number_format($produk->harga, 0, ',', '.') }}
                </span>
                <span class="font-body text-label-sm md:text-body-md text-on-surface-variant">
                    / {{ $produk->satuan }}
                </span>
            </div>
        </div>
    </a>
</article>
