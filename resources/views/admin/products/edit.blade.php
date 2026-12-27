<x-layouts.admin title="Ubah Produk">
    <div class="max-w-3xl flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-1">
            <a href="{{ route('admin.products.index') }}" class="font-label text-label-sm text-secondary hover:text-primary self-start py-1">
                ← Kembali ke Daftar Produk
            </a>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                Ubah Produk: {{ $produk->nama }}
            </h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Slug URL: <code class="font-mono text-primary">{{ $produk->slug }}</code> (tidak berubah saat nama diedit).
            </p>
        </div>

        <form method="POST" action="{{ route('admin.products.update', $produk) }}" enctype="multipart/form-data" class="rounded-xl bg-surface border border-outline-variant p-gutter-md md:p-gutter-lg flex flex-col gap-gutter-lg">
            @csrf
            @method('PUT')

            @include('admin.products._form')

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2 border-t border-outline-variant">
                <x-button variant="secondary" :href="route('admin.products.index')">Batal</x-button>
                <x-button type="submit" variant="primary">Simpan Perubahan</x-button>
            </div>
        </form>
    </div>
</x-layouts.admin>
