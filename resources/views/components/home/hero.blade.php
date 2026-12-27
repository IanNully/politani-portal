{{--
    Bagian Hero Beranda. Sumber data: config('portal.hero').
--}}
@props(['hero'])

<section class="relative bg-primary text-on-primary overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl py-section md:py-20 grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
        <div class="lg:col-span-7 flex flex-col gap-gutter-md">
            <span class="inline-flex items-center gap-2 self-start px-3 py-1.5 rounded-full bg-secondary text-primary-container font-label text-label-sm">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">eco</span>
                {{ $hero['badge'] }}
            </span>

            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-primary">
                {{ $hero['judul'] }}
            </h1>

            <p class="font-body text-body-lg text-primary-container max-w-2xl">
                {{ $hero['subjudul'] }}
            </p>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <x-button variant="accent" :href="url($hero['cta_utama']['url'])">
                    <span>{{ $hero['cta_utama']['label'] }}</span>
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_forward</span>
                </x-button>

                <x-button variant="secondary" :href="url($hero['cta_sekunder']['url'])">
                    <span>{{ $hero['cta_sekunder']['label'] }}</span>
                </x-button>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="rounded-xl border border-secondary bg-secondary/40 p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-md">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-lg bg-primary-container text-on-primary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[28px]" aria-hidden="true">agriculture</span>
                    </div>
                    <div>
                        <p class="font-label text-label-sm text-primary-container">Kampus Vokasi</p>
                        <p class="font-headline text-headline-sm text-on-primary">Teaching Factory &amp; Farm</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <div class="rounded-lg bg-primary/60 border border-secondary p-4">
                        <p class="font-mono text-headline-md text-on-primary">6</p>
                        <p class="font-body text-body-md text-primary-container">Program Studi D3/D4</p>
                    </div>
                    <div class="rounded-lg bg-primary/60 border border-secondary p-4">
                        <p class="font-mono text-headline-md text-on-primary">5</p>
                        <p class="font-body text-body-md text-primary-container">Kategori Produk TEFA</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
