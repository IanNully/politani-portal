{{--
    Bagian Berita (3 terbaru) dan Pengumuman (5 terbaru) di Beranda.
    Sumber data: tabel publikasi via HomeController.
--}}
@props(['berita', 'pengumuman'])

<section id="berita" class="bg-surface py-section border-t border-outline-variant scroll-mt-20">
    <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-gutter-xl">
        <div class="max-w-2xl flex flex-col gap-2">
            <span class="font-label text-label-sm text-secondary uppercase tracking-wider">Informasi Kampus</span>
            <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                Berita &amp; Pengumuman
            </h2>
            <p class="font-body text-body-lg text-on-surface-variant">
                Kabar terbaru seputar kegiatan akademik, Teaching Factory, dan jadwal layanan kampus.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl">
            <div class="lg:col-span-7 flex flex-col gap-gutter-md">
                <div class="flex items-center gap-2 text-primary">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">newspaper</span>
                    <h3 class="font-headline text-headline-sm text-on-surface">Berita Terbaru</h3>
                </div>

                @if ($berita->isEmpty())
                    <div class="rounded-xl bg-background border border-outline-variant p-gutter-lg">
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada berita yang diterbitkan.</p>
                    </div>
                @else
                    <div class="flex flex-col gap-4">
                        @foreach ($berita as $item)
                            <article class="rounded-xl bg-background border border-outline-variant p-gutter-lg flex flex-col gap-2">
                                <time datetime="{{ $item->terbit_pada?->toDateString() }}" class="font-label text-label-sm text-secondary">
                                    {{ $item->terbit_pada?->translatedFormat('d F Y') }}
                                </time>
                                <h4 class="font-title text-title-md text-on-surface">
                                    {{ $item->judul }}
                                </h4>
                                <p class="font-body text-body-md text-on-surface-variant line-clamp-2">
                                    {{ $item->isi }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <div class="flex items-center gap-2 text-primary">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">campaign</span>
                    <h3 class="font-headline text-headline-sm text-on-surface">Pengumuman</h3>
                </div>

                @if ($pengumuman->isEmpty())
                    <div class="rounded-xl bg-background border border-outline-variant p-gutter-lg">
                        <p class="font-body text-body-md text-on-surface-variant">Belum ada pengumuman terbaru.</p>
                    </div>
                @else
                    <ul class="rounded-xl bg-background border border-outline-variant divide-y divide-outline-variant">
                        @foreach ($pengumuman as $item)
                            <li class="p-gutter-md md:px-gutter-lg flex flex-col gap-1">
                                <time datetime="{{ $item->terbit_pada?->toDateString() }}" class="font-label text-label-sm text-secondary">
                                    {{ $item->terbit_pada?->translatedFormat('d F Y') }}
                                </time>
                                <p class="font-body text-body-md font-semibold text-on-surface">
                                    {{ $item->judul }}
                                </p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</section>
