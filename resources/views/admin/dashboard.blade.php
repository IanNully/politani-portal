<x-layouts.admin title="Dashboard">
    <div class="flex flex-col gap-2">
        <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
            Dashboard Admin TEFA
        </h1>
        <p class="font-body text-body-lg text-on-surface-variant">
            Selamat datang, {{ auth()->user()?->name }}. Ringkasan statistik dan pengelolaan produk akan tersedia pada Tahap 5.
        </p>
    </div>
</x-layouts.admin>
