{{--
    Bagian Sambutan Direktur. Sumber data: config('portal.sambutan').
--}}
@props(['sambutan'])

<section id="profil" class="bg-surface py-section border-b border-outline-variant scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-xl items-center">
        <div class="md:col-span-4 flex justify-center md:justify-start">
            <div class="w-full max-w-xs aspect-[4/5] rounded-xl bg-surface-variant border border-outline-variant flex flex-col items-center justify-center gap-3 p-6 text-center">
                <div class="w-24 h-24 rounded-full bg-primary-container text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[48px]" aria-hidden="true">person</span>
                </div>
                <div>
                    <p class="font-title text-title-md text-on-surface">{{ $sambutan['nama_direktur'] }}</p>
                    <p class="font-body text-body-md text-on-surface-variant">{{ $sambutan['jabatan'] }}</p>
                </div>
            </div>
        </div>

        <div class="md:col-span-8 flex flex-col gap-gutter-md">
            <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Sambutan Direktur</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                {{ $sambutan['nama_direktur'] }}
            </h2>
            <div class="flex flex-col gap-4 max-w-prose">
                @foreach ($sambutan['isi'] as $paragraf)
                    <p class="font-body text-body-lg text-on-surface-variant">{{ $paragraf }}</p>
                @endforeach
            </div>
            <p class="font-label text-label-lg text-primary pt-1">{{ $sambutan['jabatan'] }}</p>
        </div>
    </div>
</section>
