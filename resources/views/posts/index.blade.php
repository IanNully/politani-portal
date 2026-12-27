<x-layouts.app title="Berita & Pengumuman">
    <section class="bg-primary text-on-primary py-gutter-xl md:py-section">
        <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-2">
            <span class="font-label text-label-sm text-primary-container uppercase tracking-wider">Informasi Kampus</span>
            <h1 class="font-headline text-display-lg-mobile md:text-display-lg text-on-primary">
                Berita &amp; Pengumuman
            </h1>
            <p class="font-body text-body-lg text-primary-container max-w-2xl">
                Ikuti perkembangan kegiatan akademik, kelulusan mahasiswa, penerimaan mahasiswa baru, dan jadwal layanan kampus Politani Lembah Banua.
            </p>
        </div>
    </section>

    <section class="bg-background py-section">
        <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-gutter-xl">
            <form method="GET" action="{{ route('posts.index') }}" class="rounded-xl bg-surface border border-outline-variant p-gutter-md md:p-gutter-lg grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-6 flex flex-col gap-1.5">
                    <label for="q" class="font-label text-label-lg text-on-surface">Cari judul berita atau pengumuman</label>
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ $kataKunci }}"
                        placeholder="Contoh: kelulusan, penerimaan mahasiswa baru..."
                        class="w-full min-h-11 px-3.5 py-2.5 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                </div>

                <div class="md:col-span-4 flex flex-col gap-1.5">
                    <label for="type" class="font-label text-label-lg text-on-surface">Jenis Publikasi</label>
                    <select
                        id="type"
                        name="type"
                        class="w-full min-h-11 px-3.5 py-2.5 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                    >
                        <option value="">Semua jenis</option>
                        @foreach ($daftarJenis as $jenis)
                            <option value="{{ $jenis->value }}" @selected($jenisAktif === $jenis->value)>
                                {{ $jenis->label() }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <x-button type="submit" variant="primary" class="w-full">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
                        <span>Terapkan</span>
                    </x-button>
                </div>
            </form>

            @if ($adaFilter)
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="font-body text-body-md text-on-surface-variant">
                        Menampilkan <strong class="font-mono text-on-surface">{{ $publikasi->total() }}</strong> publikasi sesuai filter.
                    </p>
                    <x-button variant="secondary" :href="route('posts.index')">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_alt_off</span>
                        <span>Reset filter</span>
                    </x-button>
                </div>
            @endif

            @if ($publikasi->isEmpty())
                <div class="rounded-xl bg-surface border border-outline-variant p-gutter-xl text-center flex flex-col items-center gap-4">
                    <div class="w-14 h-14 rounded-full bg-surface-variant text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[30px]" aria-hidden="true">newspaper</span>
                    </div>
                    <div class="flex flex-col gap-1 max-w-md">
                        <h2 class="font-headline text-headline-sm text-on-surface">Publikasi tidak ditemukan</h2>
                        <p class="font-body text-body-md text-on-surface-variant">
                            Coba ubah kata kunci pencarian atau pilih jenis publikasi lain.
                        </p>
                    </div>
                    @if ($adaFilter)
                        <x-button variant="primary" :href="route('posts.index')">
                            Reset filter
                        </x-button>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg">
                    @foreach ($publikasi as $item)
                        <article class="group rounded-xl bg-surface border border-outline-variant p-gutter-lg flex flex-col gap-3 hover:border-secondary transition-colors duration-state-change ease-state-change">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $item->jenis === \App\Enums\PostType::News ? 'bg-primary-container text-on-primary-container' : 'bg-accent-container text-on-accent-container' }}">
                                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">{{ $item->jenis === \App\Enums\PostType::News ? 'newspaper' : 'campaign' }}</span>
                                    <span>{{ $item->jenis->label() }}</span>
                                </span>

                                <time datetime="{{ $item->terbit_pada?->toDateString() }}" class="font-label text-label-sm text-on-surface-variant">
                                    {{ $item->terbit_pada?->translatedFormat('d F Y') }}
                                </time>
                            </div>

                            <h2 class="font-title text-title-md text-on-surface group-hover:text-primary transition-colors duration-state-change">
                                <a href="{{ route('posts.show', $item) }}" class="focus-visible:outline-2 focus-visible:outline-primary rounded">
                                    {{ $item->judul }}
                                </a>
                            </h2>

                            <p class="font-body text-body-md text-on-surface-variant line-clamp-3">
                                {{ $item->isi }}
                            </p>

                            <div class="mt-auto pt-2">
                                <a href="{{ route('posts.show', $item) }}" class="inline-flex items-center gap-1 min-h-11 font-label text-label-lg text-primary hover:text-secondary">
                                    <span>Baca selengkapnya</span>
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="pt-2">
                    {{ $publikasi->links() }}
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
