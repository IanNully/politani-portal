<x-layouts.app :title="$produk->nama">
    @php
        $urlGambar = $produk->path_gambar ? \Illuminate\Support\Facades\Storage::url($produk->path_gambar) : null;
        $jamLayanan = config('portal.footer.jam_layanan');
    @endphp

    <section class="bg-background py-gutter-lg md:py-section">
        <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-gutter-lg">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 font-label text-label-sm text-on-surface-variant">
                <a href="{{ route('home') }}" class="inline-flex items-center min-h-11 px-1.5 hover:text-primary focus-visible:outline-2 focus-visible:outline-primary rounded">Beranda</a>
                <span aria-hidden="true" class="px-0.5">/</span>
                <a href="{{ route('products.index') }}" class="inline-flex items-center min-h-11 px-1.5 hover:text-primary focus-visible:outline-2 focus-visible:outline-primary rounded">Produk TEFA</a>
                <span aria-hidden="true" class="px-0.5">/</span>
                <span class="px-1.5 text-on-surface">{{ $produk->nama }}</span>
            </nav>

            {{-- Blok utama 2 kolom: Foto di kiri, informasi & tombol WhatsApp di kanan --}}
            <div class="rounded-xl bg-surface border border-outline-variant shadow-sm p-gutter-md md:p-gutter-xl grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">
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

                    <dl class="rounded-xl bg-background border border-outline-variant divide-y divide-outline-variant">
                        <div class="p-4 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">storefront</span>
                            </div>
                            <div class="min-w-0">
                                <dt class="font-label text-label-sm text-on-surface-variant">Unit TEFA Pengelola</dt>
                                <dd class="font-body text-body-md font-semibold text-on-surface">{{ $produk->nama_unit }}</dd>
                            </div>
                        </div>

                        <div class="p-4 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-primary-container text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">inventory_2</span>
                            </div>
                            <div class="min-w-0">
                                <dt class="font-label text-label-sm text-on-surface-variant">Stok / Kuota</dt>
                                <dd class="font-mono text-body-md font-semibold text-on-surface">{{ $produk->stok }} {{ $produk->satuan }}</dd>
                            </div>
                        </div>
                    </dl>

                    {{-- Tombol WhatsApp: hijau solid saat tersedia, gaya sekunder/outline saat habis (PRD §C.2.3) --}}
                    <div class="pt-1 flex flex-col gap-3">
                        <div class="flex flex-col sm:flex-row gap-3">
                            <x-button
                                :variant="$sedangHabis ? 'secondary' : 'whatsapp'"
                                :href="$urlWa"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="w-full sm:flex-1"
                            >
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chat</span>
                                <span>{{ $sedangHabis ? 'Tanya Ketersediaan via WhatsApp' : 'Pesan via WhatsApp' }}</span>
                            </x-button>

                            <x-button variant="secondary" :href="route('products.index')" class="w-full sm:w-auto">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                                <span>Kembali ke Katalog</span>
                            </x-button>
                        </div>

                        @if ($jamLayanan)
                            <p class="font-body text-label-sm text-on-surface-variant">
                                Layanan pemesanan &amp; pengambilan kampus: {{ $jamLayanan }}.
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Kartu terpisah untuk Deskripsi Lengkap sesuai design/screens/detail-produk-tefa-*.html --}}
            <div class="rounded-xl bg-surface border border-outline-variant shadow-sm p-gutter-md md:p-gutter-xl flex flex-col gap-3">
                <h2 class="font-headline text-headline-sm text-on-surface">Deskripsi Lengkap</h2>
                <p class="font-body text-body-lg text-on-surface-variant leading-relaxed whitespace-pre-line max-w-4xl">
                    {{ $produk->deskripsi }}
                </p>
            </div>
        </div>
    </section>
</x-layouts.app>
