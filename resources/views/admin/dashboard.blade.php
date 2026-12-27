<x-layouts.admin title="Dashboard">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div class="flex flex-col gap-1">
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                Dashboard Admin TEFA
            </h1>
            <p class="font-body text-body-lg text-on-surface-variant">
                Ringkasan katalog produk Unit Usaha Kampus Politani Lembah Banua.
            </p>
        </div>

        <x-button variant="primary" :href="route('admin.products.create')" class="self-start sm:self-auto shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
            <span>Tambah Produk</span>
        </x-button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-md md:gap-gutter-lg">
        <div class="rounded-xl bg-surface border border-outline-variant p-gutter-lg flex flex-col gap-2">
            <div class="flex items-center justify-between text-primary">
                <span class="font-label text-label-sm text-on-surface-variant">Total Produk</span>
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">inventory_2</span>
            </div>
            <p class="font-mono text-display-lg-mobile text-on-surface">{{ $totalProduk }}</p>
        </div>

        <div class="rounded-xl bg-surface border border-outline-variant p-gutter-lg flex flex-col gap-2">
            <div class="flex items-center justify-between text-on-status-available">
                <span class="font-label text-label-sm text-on-surface-variant">Tersedia</span>
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">check_circle</span>
            </div>
            <p class="font-mono text-display-lg-mobile text-on-status-available">{{ $totalTersedia }}</p>
        </div>

        <div class="rounded-xl bg-surface border border-outline-variant p-gutter-lg flex flex-col gap-2">
            <div class="flex items-center justify-between text-on-status-soldout">
                <span class="font-label text-label-sm text-on-surface-variant">Habis</span>
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">remove_shopping_cart</span>
            </div>
            <p class="font-mono text-display-lg-mobile text-on-status-soldout">{{ $totalHabis }}</p>
        </div>

        <div class="rounded-xl bg-surface border border-outline-variant p-gutter-lg flex flex-col gap-2">
            <div class="flex items-center justify-between text-on-status-draft">
                <span class="font-label text-label-sm text-on-surface-variant">Draft</span>
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">edit_note</span>
            </div>
            <p class="font-mono text-display-lg-mobile text-on-status-draft">{{ $totalDraft }}</p>
        </div>
    </div>

    <div class="rounded-xl bg-surface border border-outline-variant p-gutter-lg flex flex-col gap-4">
        <h2 class="font-headline text-headline-sm text-on-surface">Pintasan Cepat</h2>
        <div class="flex flex-col sm:flex-row flex-wrap gap-3">
            <x-button variant="primary" :href="route('admin.products.create')">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add_box</span>
                <span>Tambah Produk</span>
            </x-button>

            <x-button variant="secondary" :href="route('admin.products.index')">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">list_alt</span>
                <span>Kelola Produk</span>
            </x-button>

            <x-button variant="secondary" :href="route('admin.posts.index')">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">newspaper</span>
                <span>Kelola Berita</span>
            </x-button>

            <x-button variant="secondary" :href="route('home')" target="_blank" rel="noopener noreferrer">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">open_in_new</span>
                <span>Lihat Portal</span>
            </x-button>
        </div>
    </div>
</x-layouts.admin>
