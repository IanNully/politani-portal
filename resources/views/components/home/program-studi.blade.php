{{--
    Bagian Program Studi Beranda (6 prodi D3/D4). Sumber data: config('portal.program_studi').
--}}
@props(['programStudi'])

<section id="program-studi" class="bg-surface py-section border-y border-outline-variant scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-gutter-xl">
        <div class="max-w-2xl flex flex-col gap-2">
            <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Pendidikan Vokasi</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                Program Studi Unggulan
            </h2>
            <p class="font-body text-body-lg text-on-surface-variant">
                Kurikulum berbasis praktik langsung di lahan, laboratorium, dan unit Teaching Factory.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
            @foreach ($programStudi as $prodi)
                <article class="rounded-xl bg-background border border-outline-variant p-gutter-lg flex flex-col gap-3 hover:border-secondary transition-colors duration-state-change ease-state-change">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full font-label text-label-sm {{ $prodi['jenjang'] === 'D4' ? 'bg-primary-container text-on-primary-container' : 'bg-accent-container text-on-accent-container' }}">
                            {{ $prodi['jenjang'] }}
                        </span>
                        <span class="material-symbols-outlined text-[22px] text-secondary" aria-hidden="true">school</span>
                    </div>

                    <h3 class="font-title text-title-md text-on-surface">
                        {{ $prodi['nama'] }}
                    </h3>

                    <p class="font-body text-body-md text-on-surface-variant">
                        {{ $prodi['deskripsi'] }}
                    </p>
                </article>
            @endforeach
        </div>
    </div>
</section>
