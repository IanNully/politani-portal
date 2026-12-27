{{-- Halaman uji komponen (hanya environment local). Dihapus/diabaikan di produksi. --}}
<x-layouts.app title="Uji Komponen">
    <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl py-section flex flex-col gap-gutter-xl">
        <h1 class="font-display text-display-lg-mobile md:text-display-lg text-primary">Uji Komponen</h1>

        <section class="flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-md">Tipografi</h2>
            <p class="font-headline text-headline-lg">Headline LG (Ubuntu)</p>
            <p class="font-title text-title-md">Title MD (Plus Jakarta Sans)</p>
            <p class="font-body text-body-lg">Body LG: Belajar di Lahan, Berkarya untuk Negeri.</p>
            <p class="font-mono text-mono-md">Mono MD: Rp38.000 / pack</p>
        </section>

        <section class="flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-md">Tombol</h2>
            <div class="flex flex-wrap gap-gutter-md">
                <x-button>Lihat Produk TEFA</x-button>
                <x-button variant="secondary">Program Studi</x-button>
                <x-button variant="accent">Produk TEFA</x-button>
                <x-button variant="whatsapp">Pesan via WhatsApp</x-button>
                <x-button variant="danger">Hapus</x-button>
                <x-button disabled>Simpan Produk</x-button>
            </div>
        </section>

        <section class="flex flex-col gap-gutter-md">
            <h2 class="font-headline text-headline-md">Badge</h2>
            <div class="flex flex-wrap gap-gutter-md">
                <x-badge status="available" />
                <x-badge status="out_of_stock" />
                <x-badge status="draft" />
                <x-badge status="featured" />
            </div>
        </section>

        <section class="flex flex-col gap-gutter-md max-w-md">
            <h2 class="font-headline text-headline-md">Input</h2>
            <x-input name="name" label="Nama Produk" hint="Gunakan nama produk yang jelas beserta ukuran kemasan." placeholder="Contoh: Kopi Robusta Bubuk 200 g" />
            <x-input name="q" type="search" icon="search" label="Cari Produk TEFA" placeholder="Cari produk..." />
        </section>
    </div>
</x-layouts.app>
