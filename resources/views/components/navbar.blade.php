{{--
    Navbar publik. Menu hamburger di mobile dikontrol Alpine.js (x-data="{ open: false }").
    Tautan bagian beranda memakai route('home') agar tetap berfungsi dari halaman lain (mis. /produk).
--}}
@php
    $links = [
        'Beranda' => route('home'),
        'Profil' => route('home') . '#profil',
        'Program Studi' => route('home') . '#program-studi',
        'Fasilitas' => route('home') . '#fasilitas',
        'Berita' => route('home') . '#berita',
    ];
@endphp

<header x-data="{ open: false }" class="sticky top-0 z-40 bg-surface border-b border-outline-variant shadow-sm">
    <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl h-16 flex items-center justify-between gap-gutter-md">
        <a href="{{ route('home') }}" class="flex items-center gap-3 shrink-0" aria-label="Politani Lembah Banua, ke Beranda">
            <img src="{{ asset('images/logo-mark.svg') }}" alt="" class="w-9 h-9 md:w-10 md:h-10">
            <span class="font-headline text-headline-sm text-primary leading-tight">Politani<br class="md:hidden"> Lembah Banua</span>
        </a>

        {{-- Menu desktop --}}
        <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-gutter-lg">
            @foreach ($links as $label => $url)
                <a href="{{ $url }}" class="font-label text-label-lg text-on-surface-variant hover:text-primary transition-colors duration-state-change py-1">{{ $label }}</a>
            @endforeach
        </nav>

        {{-- Dibungkus div: kelas `hidden` pada x-button kalah dari `inline-flex` bawaan komponen --}}
        <div class="hidden md:block shrink-0">
            <x-button variant="accent" :href="url('/produk')">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">storefront</span>
                Produk TEFA
            </x-button>
        </div>

        {{-- Tombol hamburger (mobile) --}}
        <button type="button" @click="open = !open" :aria-expanded="open" aria-controls="menu-mobile" aria-label="Buka menu navigasi"
            class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-lg bg-surface text-on-surface border border-outline-variant hover:bg-surface-variant focus-visible:outline-2 focus-visible:outline-primary cursor-pointer">
            <span class="material-symbols-outlined" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    {{-- Menu mobile --}}
    <nav id="menu-mobile" x-show="open" x-cloak x-transition.opacity.duration.250ms aria-label="Navigasi Seluler"
        class="md:hidden border-t border-outline-variant bg-surface px-4 py-gutter-md flex flex-col gap-1">
        @foreach ($links as $label => $url)
            <a href="{{ $url }}" @click="open = false" class="flex items-center min-h-11 px-2 font-label text-label-lg text-on-surface hover:text-primary">{{ $label }}</a>
        @endforeach
        <x-button variant="accent" :href="url('/produk')" class="mt-2">Produk TEFA</x-button>
    </nav>
</header>
