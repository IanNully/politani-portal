{{--
    Navbar publik. Menu hamburger di mobile dikontrol Alpine.js (x-data="{ open: false }").
    Tautan bagian beranda memakai route('home') agar tetap berfungsi dari halaman lain (mis. /produk).
--}}
@php
    $links = [
        ['label' => 'Beranda', 'url' => route('home'), 'aktif' => request()->routeIs('home')],
        ['label' => 'Profil', 'url' => route('home') . '#profil', 'aktif' => false],
        ['label' => 'Program Studi', 'url' => route('home') . '#program-studi', 'aktif' => false],
        ['label' => 'Fasilitas', 'url' => route('home') . '#fasilitas', 'aktif' => false],
        ['label' => 'Berita', 'url' => route('posts.index'), 'aktif' => request()->routeIs('posts.*')],
    ];
    $produkAktif = request()->routeIs('products.*');
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-40 bg-surface border-b border-outline-variant shadow-sm">
    <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl h-16 flex items-center justify-between gap-3 md:gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 md:gap-3 min-w-0 shrink-0 min-h-11" aria-label="Politani Lembah Banua, ke Beranda">
            <img src="{{ asset('images/logo-mark.svg') }}" alt="" class="w-9 h-9 md:w-10 md:h-10 shrink-0">
            <div class="flex flex-col">
                <span class="font-headline text-[17px] md:text-headline-sm text-primary leading-tight whitespace-nowrap">Politani Lembah Banua</span>
                <span class="hidden md:block font-body text-[11px] leading-tight text-on-surface-variant">Politeknik Pertanian Negeri</span>
            </div>
        </a>

        {{-- Menu desktop --}}
        <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-gutter-lg">
            @foreach ($links as $item)
                <a
                    href="{{ $item['url'] }}"
                    @if ($item['aktif']) aria-current="page" @endif
                    class="font-label text-label-lg transition-colors duration-state-change py-1 {{ $item['aktif'] ? 'text-primary font-bold border-b-2 border-primary' : 'text-on-surface-variant hover:text-primary' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Dibungkus div: kelas `hidden` pada x-button kalah dari `inline-flex` bawaan komponen --}}
        <div class="hidden md:block shrink-0">
            <x-button
                variant="accent"
                :href="route('products.index')"
                :aria-current="$produkAktif ? 'page' : null"
                class="{{ $produkAktif ? 'ring-2 ring-primary ring-offset-2' : '' }}"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">storefront</span>
                Produk TEFA
            </x-button>
        </div>

        {{-- Tombol hamburger (mobile) --}}
        <button type="button" @click="open = !open" :aria-expanded="open" aria-controls="menu-mobile" aria-label="Buka menu navigasi"
            class="md:hidden inline-flex items-center justify-center w-11 h-11 shrink-0 rounded-lg bg-surface text-on-surface border border-outline-variant hover:bg-surface-variant focus-visible:outline-2 focus-visible:outline-primary cursor-pointer">
            <span class="material-symbols-outlined" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    {{-- Menu mobile --}}
    <nav id="menu-mobile" x-show="open" x-cloak x-transition.opacity.duration.250ms aria-label="Navigasi Seluler"
        class="md:hidden border-t border-outline-variant bg-surface px-4 py-gutter-md flex flex-col gap-1">
        @foreach ($links as $item)
            <a
                href="{{ $item['url'] }}"
                @click="open = false"
                @if ($item['aktif']) aria-current="page" @endif
                class="flex items-center min-h-11 px-3 rounded-lg font-label text-label-lg {{ $item['aktif'] ? 'bg-surface-variant text-primary font-bold' : 'text-on-surface hover:text-primary' }}"
            >
                {{ $item['label'] }}
            </a>
        @endforeach
        <x-button
            variant="accent"
            :href="route('products.index')"
            :aria-current="$produkAktif ? 'page' : null"
            class="mt-2 {{ $produkAktif ? 'ring-2 ring-primary' : '' }}"
        >
            Produk TEFA
        </x-button>
    </nav>
</header>
