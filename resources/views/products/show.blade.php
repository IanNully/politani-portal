<x-layouts.app :title="$produk->nama">
    @php
        $urlGambar = $produk->path_gambar ? \Illuminate\Support\Facades\Storage::url($produk->path_gambar) : null;
    @endphp

    <section class="bg-background py-gutter-lg md:py-section">
        <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-label text-label-sm text-on-surface-variant">
                <a href="{{ route('home') }}" class="hover:text-primary py-1">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('products.index') }}" class="hover:text-primary py-1">Katalog Produk</a>
                <span aria-hidden="true">/</span>
                <span class="text-on-surface">{{ $produk->nama }}</span>
            </nav>

            <div class="rounded-xl bg-surface border border-outline-variant p-gutter-md md:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
                <div class="lg:col-span-5">
                    <div class="aspect-[4/3] rounded-xl bg-surface-variant overflow-hidden border border-outline-variant">
                        @if ($urlGambar)
                            <img
                                src="{{ $urlGambar }}"
                                alt="{{ $produk->nama }}"
                                class="w-full h-full object-cover"
                            >
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center gap-2 text-secondary">
                                <span class="material-symbols-outlined text-[48px]" aria-hidden="true">inventory_2</span>
                                <span class="font-label text-label-sm">Foto Segera Hadir</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-surface-variant text-secondary font-label text-label-sm">
                            {{ $produk->kategori->label() }}
                        </span>
                        <x-badge :status="$produk->status->value" />
                        @if ($produk->unggulan)
                            <x-badge status="featured" />
                        @endif
                    </div>

                    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                        {{ $produk->nama }}
                    </h1>

                    <div class="flex items-baseline gap-1.5">
                        <span class="font-mono text-display-lg-mobile md:text-headline-lg text-primary">
                            Rp{{ $hargaFormat }}
                        </span>
                        <span class="font-body text-body-lg text-on-surface-variant">
                            / {{ $produk->satuan }}
                        </span>
                    </div>

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 rounded-lg bg-background border border-outline-variant p-4">
                        <div class="flex flex-col gap-0.5">
                            <dt class="font-label text-label-sm text-on-surface-variant">Unit Pengelola</dt>
                            <dd class="font-body text-body-md font-semibold text-on-surface">{{ $produk->nama_unit }}</dd>
                        </div>
                        <div class="flex flex-col gap-0.5">
                            <dt class="font-label text-label-sm text-on-surface-variant">Stok / Kuota</dt>
                            <dd class="font-mono text-body-md text-on-surface">{{ $produk->stok }} {{ $produk->satuan }}</dd>
                        </div>
                    </dl>

                    <div class="flex flex-col gap-1.5">
                        <h2 class="font-title text-title-md text-on-surface">Deskripsi Produk</h2>
                        <p class="font-body text-body-lg text-on-surface-variant whitespace-pre-line">{{ $produk->deskripsi }}</p>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row gap-3">
                        <x-button
                            variant="whatsapp"
                            :href="$urlWa"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="w-full sm:w-auto"
                        >
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
                            <span>{{ $sedangHabis ? 'Tanya Ketersediaan via WhatsApp' : 'Pesan via WhatsApp' }}</span>
                        </x-button>

                        <x-button variant="secondary" :href="route('products.index')" class="w-full sm:w-auto">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Katalog</span>
                        </x-button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
