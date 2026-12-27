<x-layouts.admin title="Edit Publikasi">
    <div class="max-w-3xl flex flex-col gap-gutter-lg">
        <div class="flex flex-col gap-1">
            <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center gap-1 font-label text-label-sm text-secondary hover:text-primary self-start py-1">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Daftar Berita &amp; Pengumuman</span>
            </a>
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                Edit Berita / Pengumuman
            </h1>
            <p class="font-body text-body-md text-on-surface-variant">
                Slug URL (<span class="font-mono">{{ $publikasi->slug }}</span>) tetap dipertahankan agar tautan lama tetap valid.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.posts.update', $publikasi) }}" class="rounded-xl bg-surface border border-outline-variant p-gutter-lg flex flex-col gap-gutter-lg">
            @csrf
            @method('PUT')

            @include('admin.posts._form')

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2 border-t border-outline-variant">
                <x-button variant="secondary" :href="route('admin.posts.index')">Batal</x-button>
                <x-button type="submit" variant="primary">Simpan Perubahan</x-button>
            </div>
        </form>
    </div>
</x-layouts.admin>
