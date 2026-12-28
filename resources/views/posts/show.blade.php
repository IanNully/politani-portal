<x-layouts.app :title="$publikasi->judul">
    <section class="bg-background py-gutter-lg md:py-section">
        <div class="max-w-4xl mx-auto px-4 md:px-gutter-xl flex flex-col gap-gutter-xl">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 font-label text-label-sm text-on-surface-variant">
                <a href="{{ route('home') }}" class="inline-flex items-center min-h-11 px-1.5 hover:text-primary focus-visible:outline-2 focus-visible:outline-primary rounded">Beranda</a>
                <span aria-hidden="true" class="px-0.5">/</span>
                <a href="{{ route('posts.index') }}" class="inline-flex items-center min-h-11 px-1.5 hover:text-primary focus-visible:outline-2 focus-visible:outline-primary rounded">Berita &amp; Pengumuman</a>
                <span aria-hidden="true" class="px-0.5">/</span>
                <span class="px-1.5 text-on-surface line-clamp-1">{{ $publikasi->judul }}</span>
            </nav>

            <article class="rounded-xl bg-surface border border-outline-variant p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
                <header class="flex flex-col gap-3 border-b border-outline-variant pb-gutter-lg">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full font-label text-label-sm {{ $publikasi->jenis === \App\Enums\PostType::News ? 'bg-primary-container text-on-primary-container' : 'bg-accent-container text-on-accent-container' }}">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">{{ $publikasi->jenis === \App\Enums\PostType::News ? 'newspaper' : 'campaign' }}</span>
                            <span>{{ $publikasi->jenis->label() }}</span>
                        </span>

                        <time datetime="{{ $publikasi->terbit_pada?->toIso8601String() }}" class="font-label text-label-sm text-on-surface-variant">
                            Diterbitkan {{ $publikasi->terbit_pada?->translatedFormat('d F Y') }}
                        </time>

                        @if ($publikasi->pengguna)
                            <span class="font-label text-label-sm text-on-surface-variant">
                                &middot; Oleh {{ $publikasi->pengguna->name }}
                            </span>
                        @endif
                    </div>

                    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                        {{ $publikasi->judul }}
                    </h1>
                </header>

                <div class="font-body text-body-lg text-on-surface leading-relaxed whitespace-pre-line">
                    {{ $publikasi->isi }}
                </div>

                <footer class="pt-gutter-md border-t border-outline-variant flex flex-wrap items-center justify-between gap-3">
                    <x-button variant="secondary" :href="route('posts.index')">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Berita &amp; Pengumuman</span>
                    </x-button>

                    <x-button variant="primary" :href="route('products.index')">
                        <span>Lihat Produk TEFA</span>
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">storefront</span>
                    </x-button>
                </footer>
            </article>

            @if ($publikasiLainnya->isNotEmpty())
                <section class="flex flex-col gap-gutter-md">
                    <h2 class="font-headline text-headline-sm text-on-surface">Publikasi Terbaru Lainnya</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-md">
                        @foreach ($publikasiLainnya as $lain)
                            <article class="rounded-xl bg-surface border border-outline-variant p-gutter-md flex flex-col gap-2 hover:border-secondary transition-colors">
                                <span class="font-label text-label-sm text-secondary">
                                    {{ $lain->jenis->label() }} &middot; {{ $lain->terbit_pada?->translatedFormat('d M Y') }}
                                </span>
                                <h3 class="font-title text-body-lg font-semibold text-on-surface">
                                    <a href="{{ route('posts.show', $lain) }}" class="hover:text-primary focus-visible:outline-2 focus-visible:outline-primary rounded">
                                        {{ $lain->judul }}
                                    </a>
                                </h3>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </section>
</x-layouts.app>
