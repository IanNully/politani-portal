<x-layouts.app title="Katalog Produk TEFA">
    <section class="bg-primary text-on-primary py-gutter-xl md:py-section">
        <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-2">
            <span class="font-label text-label-sm text-primary-container uppercase tracking-wider">Unit Usaha Kampus</span>
            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-primary">
                Katalog Produk TEFA
            </h1>
            <p class="font-body text-body-lg text-primary-container max-w-2xl">
                Temukan produk budidaya, benih unggul, pangan olahan, saprotan, dan layanan alsintan karya mahasiswa serta dosen Politani Lembah Banua.
            </p>
        </div>
    </section>

    <section class="bg-background py-section">
        <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-gutter-xl">
            <form method="GET" action="{{ route('products.index') }}" class="rounded-xl bg-surface border border-outline-variant p-gutter-md md:p-gutter-lg grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-5 flex flex-col gap-1.5">
                    <label for="q" class="font-label text-label-lg text-on-surface">Cari produk</label>
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ $kataKunci }}"
                        placeholder="Contoh: kopi, bibit durian..."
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
                        <option value="">Semua kategori</option>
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
                        <option value="">Semua status</option>
                        <option value="available" @selected($statusAktif === 'available')>Tersedia</option>
                        <option value="out_of_stock" @selected($statusAktif === 'out_of_stock')>Habis</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex flex-col sm:flex-row md:flex-col gap-2">
                    <x-button type="submit" variant="primary" class="w-full">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                        <span>Terapkan</span>
                    </x-button>
                </div>
            </form>

            @if ($adaFilter)
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="font-body text-body-md text-on-surface-variant">
                        Menampilkan <strong class="font-mono text-on-surface">{{ $produk->total() }}</strong> produk sesuai filter.
                    </p>
                    <x-button variant="secondary" :href="route('products.index')">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_alt_off</span>
                        <span>Reset filter</span>
                    </x-button>
                </div>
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
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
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
