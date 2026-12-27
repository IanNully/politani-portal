{{--
    Bagian Produk Unggulan TEFA di Beranda (maks. 6 produk, tanpa draft).
--}}
@props(['produkUnggulan'])

<section id="produk-unggulan" class="bg-background py-section scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-gutter-xl">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="max-w-2xl flex flex-col gap-2">
                <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Unit Usaha Kampus</span>
                <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                    Produk Unggulan TEFA
                </h2>
                <p class="font-body text-body-lg text-on-surface-variant">
                    Pilihan produk dan jasa unggulan hasil karya mahasiswa serta dosen Politani Lembah Banua.
                </p>
            </div>

            <x-button variant="secondary" :href="url('/produk')" class="self-start sm:self-auto shrink-0">
                <span>Lihat Semua Produk</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </x-button>
        </div>

        @if ($produkUnggulan->isEmpty())
            <div class="rounded-xl bg-surface border border-outline-variant p-gutter-xl text-center">
                <p class="font-body text-body-lg text-on-surface-variant">Belum ada produk unggulan yang ditampilkan.</p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
                @foreach ($produkUnggulan as $produk)
                    <x-product-card :produk="$produk" />
                @endforeach
            </div>
        @endif
    </div>
</section>
