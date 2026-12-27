<x-layouts.app title="Login Admin">
    <section class="bg-background py-section">
        <div class="max-w-md mx-auto px-4">
            <div class="rounded-xl bg-surface border border-outline-variant p-gutter-lg md:p-gutter-xl flex flex-col gap-gutter-lg">
                <div class="flex flex-col items-center text-center gap-2">
                    <div class="w-12 h-12 rounded-xl bg-primary-container text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[28px]" aria-hidden="true">admin_panel_settings</span>
                    </div>
                    <h1 class="font-headline text-headline-md text-on-surface">Login Admin TEFA</h1>
                    <p class="font-body text-body-md text-on-surface-variant">
                        Masuk untuk mengelola katalog produk Unit Usaha Kampus.
                    </p>
                </div>

                @if (session('sukses'))
                    <div role="status" class="rounded-lg bg-status-available text-on-status-available px-3.5 py-2.5 font-body text-body-md">
                        {{ session('sukses') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4">
                    @csrf

                    <x-input
                        name="email"
                        type="email"
                        label="Email"
                        placeholder="admin@politani.ac.id"
                        autocomplete="email"
                        required
                        autofocus
                    />

                    <x-input
                        name="password"
                        type="password"
                        label="Password"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    />

                    <label class="inline-flex items-center gap-2 font-body text-body-md text-on-surface-variant cursor-pointer min-h-11">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-outline text-primary focus:ring-primary">
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    <x-button type="submit" variant="primary" class="w-full">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">login</span>
                        <span>Masuk</span>
                    </x-button>
                </form>

                <a href="{{ route('home') }}" class="text-center font-label text-label-sm text-secondary hover:text-primary py-1">
                    ← Kembali ke Beranda Portal
                </a>
            </div>
        </div>
    </section>
</x-layouts.app>
