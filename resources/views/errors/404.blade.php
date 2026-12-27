<x-layouts.app title="Halaman Tidak Ditemukan">
    <section class="bg-background py-section">
        <div class="max-w-lg mx-auto px-4 text-center flex flex-col items-center gap-4">
            <p class="font-mono text-display-lg text-primary">404</p>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                Halaman tidak ditemukan
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant">
                Tautan yang Anda buka mungkin salah, sudah dihapus, atau produk belum dipublikasikan.
            </p>
            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <x-button variant="primary" :href="route('home')">Kembali ke Beranda</x-button>
                <x-button variant="secondary" :href="route('products.index')">Lihat Katalog Produk</x-button>
            </div>
        </div>
    </section>
</x-layouts.app>
