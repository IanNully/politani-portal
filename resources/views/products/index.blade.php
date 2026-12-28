<x-layouts.app title="Katalog Produk & Jasa TEFA">
    <section class="bg-surface border-b border-outline-variant py-gutter-xl md:py-12">
        <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-2">
            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-surface">
                Katalog Produk &amp; Jasa TEFA
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant max-w-2xl">
                Jelajahi hasil budidaya, benih unggul, pangan olahan, sarana produksi, serta layanan jasa laboratorium unit Teaching Factory Politani Lembah Banua.
            </p>
        </div>
    </section>

    <section class="bg-background py-gutter-xl md:py-section">
        <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-gutter-xl">
            <form method="GET" action="{{ route('products.index') }}" class="rounded-xl bg-surface border border-outline-variant shadow-sm p-gutter-md md:p-gutter-lg grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-4 flex flex-col gap-1.5">
                    <label for="q" class="font-label text-label-lg text-on-surface">Pencarian</label>
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ $kataKunci }}"
                        placeholder="Cari produk..."
                        class="w-full min-h-11 px-3.5 py-2.5 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                </div>

                <div class="md:col-span-3 flex flex-col gap-1.5">
                    <label for="category" class="font-label text-label-lg text-on-surface">Kategori</label>
                    <select
                        id="category"
                        name="category"
                        class="w-full min-h-11 px-3.5 py-2.5 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                        <option value="">Semua Kategori</option>
                        @foreach ($daftarKategori as $kategori)
                            <option value="{{ $kategori->value }}" @selected($kategoriAktif === $kategori->value)>
                                {{ $kategori->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2 flex flex-col gap-1.5">
                    <label for="status" class="font-label text-label-lg text-on-surface">Ketersediaan</label>
                    <select
                        id="status"
                        name="status"
                        class="w-full min-h-11 px-3.5 py-2.5 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                        <option value="">Semua</option>
                        <option value="available" @selected($statusAktif === 'available')>Tersedia</option>
                        <option value="out_of_stock" @selected($statusAktif === 'out_of_stock')>Habis</option>
                    </select>
                </div>

                <div class="md:col-span-3 flex flex-col sm:flex-row gap-2">
                    <x-button type="submit" variant="primary" class="w-full sm:flex-1">
                        <span>Terapkan</span>
                    </x-button>
                    <a
                        href="{{ route('products.index') }}"
                        class="inline-flex items-center justify-center min-h-11 px-4 py-2.5 rounded-lg font-label text-label-lg text-primary hover:bg-surface-variant focus-visible:outline-2 focus-visible:outline-primary transition-colors whitespace-nowrap"
                    >
                        Reset Filter
                    </a>
                </div>
            </form>

            @if ($adaFilter)
                <p class="font-body text-body-md text-on-surface-variant -mt-2">
                    Menampilkan <strong class="font-mono text-on-surface">{{ $produk->total() }}</strong> produk sesuai filter.
                </p>
            @endif

            @if ($produk->isEmpty())
                <div class="rounded-xl bg-surface border border-outline-variant p-gutter-xl text-center flex flex-col items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-surface-variant text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[30px]" aria-hidden="true">search_off</span>
                    </div>
                    <div class="flex flex-col gap-1 max-w-md">
                        <h2 class="font-headline text-headline-sm text-on-surface">Produk tidak ditemukan</h2>
                        <p class="font-body text-body-md text-on-surface-variant">
                            Coba ubah kata kunci pencarian atau pilih kategori lain.
                        </p>
                    </div>
                    <x-button variant="primary" :href="route('products.index')">
                        Reset filter
                    </x-button>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-gutter-lg">
                    @foreach ($produk as $item)
                        <x-product-card :produk="$item" />
                    @endforeach
                </div>

                <div class="pt-2">
                    {{ $produk->links() }}
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
