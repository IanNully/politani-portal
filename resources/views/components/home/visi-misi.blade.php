{{--
    Bagian Visi, Misi, dan Tujuan. Sumber data: config('portal.visi_misi').
--}}
@props(['visiMisi'])

<section id="visi-misi" class="bg-background py-section scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-gutter-xl">
        <div class="max-w-2xl flex flex-col gap-2">
            <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Arah Institusi</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                Visi, Misi &amp; Tujuan
            </h2>
        </div>

        <div class="rounded-xl bg-primary text-on-primary p-gutter-lg md:p-gutter-xl flex flex-col gap-3">
            <div class="inline-flex items-center gap-2 text-primary-container font-label text-label-sm">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                VISI
            </div>
            <p class="font-headline text-headline-sm md:text-headline-md text-on-primary max-w-4xl">
                “{{ $visiMisi['visi'] }}”
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
            <div class="rounded-xl bg-surface border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center gap-2 text-primary">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">flag</span>
                    <h3 class="font-headline text-headline-sm text-on-surface">Misi</h3>
                </div>
                <ol class="flex flex-col gap-3">
                    @foreach ($visiMisi['misi'] as $index => $item)
                        <li class="flex items-start gap-3">
                            <span class="w-7 h-7 rounded-full bg-primary-container text-on-primary-container font-mono text-label-sm flex items-center justify-center shrink-0 mt-0.5">
                                {{ $index + 1 }}
                            </span>
                            <span class="font-body text-body-md text-on-surface-variant">{{ $item }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div class="rounded-xl bg-surface border border-outline-variant p-gutter-lg flex flex-col gap-gutter-md">
                <div class="flex items-center gap-2 text-primary">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">track_changes</span>
                    <h3 class="font-headline text-headline-sm text-on-surface">Tujuan</h3>
                </div>
                <ul class="flex flex-col gap-3">
                    @foreach ($visiMisi['tujuan'] as $item)
                        <li class="flex items-start gap-3">
                            <span class="material-symbols-outlined text-[20px] text-secondary shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-md text-on-surface-variant">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
