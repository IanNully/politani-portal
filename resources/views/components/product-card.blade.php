{{--
    Kartu produk TEFA yang dipakai ulang di Beranda dan Katalog.
--}}
@props(['produk'])

@php
    $urlGambar = $produk->path_gambar ? \Illuminate\Support\Facades\Storage::url($produk->path_gambar) : null;
@endphp

<article class="group rounded-xl bg-surface border border-outline-variant overflow-hidden flex flex-col hover:border-secondary transition-colors duration-state-change ease-state-change">
    <a href="{{ url('/produk/'.$produk->slug) }}" class="flex flex-col flex-1 focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-primary">
        <div class="relative aspect-[4/3] bg-surface-variant overflow-hidden">
            @if ($urlGambar)
                <img
                    src="{{ $urlGambar }}"
                    alt="{{ $produk->nama }}"
                    class="w-full h-full object-cover group-hover:scale-[1.02] transition-transform duration-state-change ease-state-change"
                    loading="lazy"
                >
            @else
                <div class="w-full h-full flex flex-col items-center justify-center gap-2 text-secondary">
                    <span class="material-symbols-outlined text-[40px]" aria-hidden="true">inventory_2</span>
                    <span class="font-label text-label-sm">Foto Segera Hadir</span>
                </div>
            @endif

            @if ($produk->status === \App\Enums\ProductStatus::OutOfStock)
                <div class="absolute top-3 left-3">
                    <x-badge status="out_of_stock" />
                </div>
            @elseif ($produk->unggulan)
                <div class="absolute top-3 left-3">
                    <x-badge status="featured" />
                </div>
            @endif
        </div>

        <div class="p-gutter-md md:p-gutter-lg flex flex-col flex-1 gap-2">
            <p class="font-label text-label-sm text-secondary">
                {{ $produk->kategori->label() }}
            </p>

            <h3 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors duration-state-change ease-state-change">
                {{ $produk->nama }}
            </h3>

            <div class="mt-auto pt-2 flex items-baseline gap-1">
                <span class="font-mono text-title-md text-primary">
                    Rp{{ number_format($produk->harga, 0, ',', '.') }}
                </span>
                <span class="font-body text-body-md text-on-surface-variant">
                    / {{ $produk->satuan }}
                </span>
            </div>
        </div>
    </a>
</article>
