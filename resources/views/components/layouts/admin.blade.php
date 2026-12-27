<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Panel Admin' }} | Admin Politani Lembah Banua</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-mark.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@600;700&family=Plus+Jakarta+Sans:wght@400;600&family=Ubuntu+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-background text-on-background flex flex-col" x-data="{ sidebarOpen: false }">
    <header class="sticky top-0 z-30 bg-primary text-on-primary border-b border-secondary">
        <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    @click="sidebarOpen = !sidebarOpen"
                    class="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-lg hover:bg-secondary focus-visible:outline-2 focus-visible:outline-on-primary"
                    aria-label="Toggle menu navigasi admin"
                    :aria-expanded="sidebarOpen.toString()"
                >
                    <span class="material-symbols-outlined text-[24px]" x-text="sidebarOpen ? 'close' : 'menu'" aria-hidden="true">menu</span>
                </button>

                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-headline text-title-md text-on-primary">
                    <img src="{{ asset('images/logo-mark.svg') }}" alt="Logo" class="h-8 w-8 object-contain">
                    <span class="truncate">Admin TEFA</span>
                </a>
            </div>

            <nav class="hidden md:flex items-center gap-1" aria-label="Navigasi admin">
                <a href="{{ route('admin.dashboard') }}" class="min-h-11 px-3 inline-flex items-center rounded-lg font-label text-label-lg hover:bg-secondary {{ request()->routeIs('admin.dashboard') ? 'bg-secondary' : '' }}">
                    Dashboard
                </a>
                <a href="{{ url('/admin/products') }}" class="min-h-11 px-3 inline-flex items-center rounded-lg font-label text-label-lg hover:bg-secondary {{ request()->is('admin/products*') ? 'bg-secondary' : '' }}">
                    Produk TEFA
                </a>
                <a href="{{ route('admin.posts.index') }}" class="min-h-11 px-3 inline-flex items-center rounded-lg font-label text-label-lg hover:bg-secondary {{ request()->is('admin/posts*') ? 'bg-secondary' : '' }}">
                    Berita &amp; Pengumuman
                </a>
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="min-h-11 px-3 inline-flex items-center gap-1.5 rounded-lg font-label text-label-lg text-primary-container hover:bg-secondary">
                    <span>Lihat Portal</span>
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
                </a>
            </nav>

            <div class="flex items-center gap-2">
                <span class="hidden sm:inline font-body text-body-md text-primary-container truncate max-w-[180px]">
                    {{ auth()->user()?->name }}
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="min-h-11 px-3 inline-flex items-center gap-1.5 rounded-lg bg-secondary hover:opacity-90 font-label text-label-sm text-on-primary cursor-pointer focus-visible:outline-2 focus-visible:outline-on-primary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>

        <nav
            x-show="sidebarOpen"
            x-cloak
            @click.outside="sidebarOpen = false"
            class="md:hidden border-t border-secondary bg-primary px-4 py-3 flex flex-col gap-1"
            aria-label="Navigasi admin mobile"
        >
            <a href="{{ route('admin.dashboard') }}" class="min-h-11 px-3 flex items-center rounded-lg font-label text-label-lg hover:bg-secondary {{ request()->routeIs('admin.dashboard') ? 'bg-secondary' : '' }}">
                Dashboard
            </a>
            <a href="{{ url('/admin/products') }}" class="min-h-11 px-3 flex items-center rounded-lg font-label text-label-lg hover:bg-secondary {{ request()->is('admin/products*') ? 'bg-secondary' : '' }}">
                Produk TEFA
            </a>
            <a href="{{ route('admin.posts.index') }}" class="min-h-11 px-3 flex items-center rounded-lg font-label text-label-lg hover:bg-secondary {{ request()->is('admin/posts*') ? 'bg-secondary' : '' }}">
                Berita &amp; Pengumuman
            </a>
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer" class="min-h-11 px-3 flex items-center gap-2 rounded-lg font-label text-label-lg text-primary-container hover:bg-secondary">
                <span>Lihat Portal</span>
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_new</span>
            </a>
        </nav>
    </header>

    <main class="flex-1 w-full max-w-7xl mx-auto px-4 md:px-gutter-xl py-gutter-lg md:py-gutter-xl flex flex-col gap-gutter-lg">
        @if (session('sukses'))
            <div role="status" class="rounded-xl bg-status-available border border-on-status-available/20 px-4 py-3 flex items-center gap-2.5 text-on-status-available font-body text-body-md">
                <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">check_circle</span>
                <span>{{ session('sukses') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div role="alert" class="rounded-xl bg-status-soldout border border-on-status-soldout/20 px-4 py-3 flex items-center gap-2.5 text-on-status-soldout font-body text-body-md">
                <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">error</span>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{ $slot }}
    </main>
</body>
</html>
