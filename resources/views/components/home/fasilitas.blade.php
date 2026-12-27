{{--
    Bagian Fasilitas Kampus Beranda. Sumber data: config('portal.fasilitas').
--}}
@props(['fasilitas'])

@php
    $ikonFasilitas = ['science', 'psychiatry', 'landscape', 'water', 'storefront'];
@endphp

<section id="fasilitas" class="bg-surface-variant/60 py-section border-t border-outline-variant scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-gutter-xl">
        <div class="max-w-2xl flex flex-col gap-2">
            <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Sarana &amp; Prasarana</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                Fasilitas Kampus
            </h2>
            <p class="font-body text-body-lg text-on-surface-variant">
                Mendukung pembelajaran terapan mahasiswa dan produksi unit usaha kampus.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @foreach ($fasilitas as $index => $item)
                <article class="rounded-xl bg-surface border border-outline-variant p-gutter-lg flex flex-col gap-3">
                    <div class="w-11 h-11 rounded-lg bg-primary-container text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">{{ $ikonFasilitas[$index] ?? 'apartment' }}</span>
                    </div>

                    <h3 class="font-title text-title-md text-on-surface">
                        {{ $item['nama'] }}
                    </h3>

                    <p class="font-body text-body-md text-on-surface-variant">
                        {{ $item['deskripsi'] }}
                    </p>
                </article>
            @endforeach
        </div>
    </div>
</section>
