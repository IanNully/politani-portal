<x-layouts.admin title="Kelola Berita & Pengumuman">
    <div x-data="{ modalHapus: false, hapusUrl: '', hapusJudul: '' }" class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                    Kelola Berita &amp; Pengumuman
                </h1>
                <p class="font-body text-body-md text-on-surface-variant">
                    Tambah, perbarui, atau jadwalkan penerbitan berita dan pengumuman kampus.
                </p>
            </div>

            <x-button variant="primary" :href="route('admin.posts.create')" class="self-start sm:self-auto shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
                <span>Tambah Publikasi</span>
            </x-button>
        </div>

        <form method="GET" action="{{ route('admin.posts.index') }}" class="rounded-xl bg-surface border border-outline-variant p-gutter-md grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-5 flex flex-col gap-1">
                <label for="q" class="font-label text-label-sm text-on-surface">Cari judul</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $kataKunci }}"
                    placeholder="Contoh: kelulusan, PMB..."
                    class="w-full min-h-11 px-3.5 py-2 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                >
            </div>

            <div class="md:col-span-3 flex flex-col gap-1">
                <label for="type" class="font-label text-label-sm text-on-surface">Jenis</label>
                <select
                    id="type"
                    name="type"
                    class="w-full min-h-11 px-3.5 py-2 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                >
                    <option value="">Semua jenis</option>
                    @foreach ($daftarJenis as $jenis)
                        <option value="{{ $jenis->value }}" @selected($jenisAktif === $jenis->value)>
                            {{ $jenis->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex flex-col gap-1">
                <label for="status" class="font-label text-label-sm text-on-surface">Status</label>
                <select
                    id="status"
                    name="status"
                    class="w-full min-h-11 px-3.5 py-2 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                >
                    <option value="">Semua status</option>
                    <option value="published" @selected($statusAktif === 'published')>Terbit</option>
                    <option value="draft" @selected($statusAktif === 'draft')>Belum Terbit</option>
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <x-button type="submit" variant="primary" class="flex-1">Filter</x-button>
                @if ($adaFilter)
                    <x-button variant="secondary" :href="route('admin.posts.index')" aria-label="Reset filter" class="px-3">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_alt_off</span>
                    </x-button>
                @endif
            </div>
        </form>

        @if ($publikasi->isEmpty())
            <div class="rounded-xl bg-surface border border-outline-variant p-gutter-xl text-center flex flex-col items-center gap-3">
                <span class="material-symbols-outlined text-[36px] text-secondary" aria-hidden="true">newspaper</span>
                <p class="font-body text-body-lg text-on-surface-variant">Belum ada berita atau pengumuman yang cocok.</p>
                @if ($adaFilter)
                    <x-button variant="secondary" :href="route('admin.posts.index')">Reset filter</x-button>
                @endif
            </div>
        @else
            {{-- Tabel untuk desktop (>= md) --}}
            <div class="hidden md:block rounded-xl bg-surface border border-outline-variant overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-variant border-b border-outline-variant">
                        <tr class="font-label text-label-sm text-on-surface-variant">
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3">Jenis</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Tanggal Terbit</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($publikasi as $item)
                            <tr class="hover:bg-background/60">
                                <td class="px-4 py-3 max-w-md">
                                    <p class="font-body text-body-md font-semibold text-on-surface">{{ $item->judul }}</p>
                                    <p class="font-body text-label-sm text-on-surface-variant line-clamp-1">{{ $item->isi }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $item->jenis === \App\Enums\PostType::News ? 'bg-primary-container text-on-primary-container' : 'bg-accent-container text-on-accent-container' }}">
                                        {{ $item->jenis->label() }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($item->sudahTerbit())
                                        <x-badge status="available">Terbit</x-badge>
                                    @else
                                        <x-badge status="draft">Belum Terbit</x-badge>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-body text-body-md text-on-surface-variant whitespace-nowrap">
                                    {{ $item->terbit_pada?->translatedFormat('d M Y, H:i') ?? '—' }}
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        @if ($item->sudahTerbit())
                                            <x-button variant="secondary" :href="route('posts.show', $item)" target="_blank" rel="noopener noreferrer" class="px-3">
                                                Lihat
                                            </x-button>
                                        @endif
                                        <x-button variant="secondary" :href="route('admin.posts.edit', $item)" class="px-3">
                                            Edit
                                        </x-button>
                                        <x-button
                                            variant="danger"
                                            class="px-3"
                                            data-url="{{ route('admin.posts.destroy', $item) }}"
                                            data-judul="{{ $item->judul }}"
                                            @click="hapusUrl = $el.dataset.url; hapusJudul = $el.dataset.judul; modalHapus = true"
                                        >
                                            Hapus
                                        </x-button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Kartu untuk mobile (< md, 360 px) --}}
            <div class="md:hidden flex flex-col gap-3">
                @foreach ($publikasi as $item)
                    <article class="rounded-xl bg-surface border border-outline-variant p-4 flex flex-col gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $item->jenis === \App\Enums\PostType::News ? 'bg-primary-container text-on-primary-container' : 'bg-accent-container text-on-accent-container' }}">
                                {{ $item->jenis->label() }}
                            </span>
                            @if ($item->sudahTerbit())
                                <x-badge status="available">Terbit</x-badge>
                            @else
                                <x-badge status="draft">Belum Terbit</x-badge>
                            @endif
                        </div>

                        <div class="flex flex-col gap-1">
                            <h2 class="font-title text-title-md text-on-surface">{{ $item->judul }}</h2>
                            <p class="font-body text-label-sm text-on-surface-variant">
                                Terbit: {{ $item->terbit_pada?->translatedFormat('d M Y, H:i') ?? 'Belum dijadwalkan' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-2 border-t border-outline-variant">
                            <x-button variant="secondary" :href="route('admin.posts.edit', $item)" class="w-full">
                                Edit
                            </x-button>
                            <x-button
                                variant="danger"
                                class="w-full"
                                data-url="{{ route('admin.posts.destroy', $item) }}"
                                data-judul="{{ $item->judul }}"
                                @click="hapusUrl = $el.dataset.url; hapusJudul = $el.dataset.judul; modalHapus = true"
                            >
                                Hapus
                            </x-button>
                        </div>
                    </article>
                @endforeach
            </div>

            <div>
                {{ $publikasi->links() }}
            </div>
        @endif

        {{-- Modal konfirmasi hapus Alpine.js --}}
        <div
            x-show="modalHapus"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="judul-modal-hapus-post"
            @keydown.escape.window="modalHapus = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-on-background/50"
        >
            <div @click.outside="modalHapus = false" class="w-full max-w-md rounded-xl bg-surface border border-outline-variant p-gutter-lg flex flex-col gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-status-soldout text-on-status-soldout flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">delete</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h2 id="judul-modal-hapus-post" class="font-headline text-headline-sm text-on-surface">
                            Hapus publikasi?
                        </h2>
                        <p class="font-body text-body-md text-on-surface-variant">
                            Anda yakin ingin menghapus <strong class="text-on-surface" x-text="hapusJudul"></strong>? Tindakan ini tidak dapat dibatalkan.
                        </p>
                    </div>
                </div>

                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-2 pt-2">
                    <x-button variant="secondary" @click="modalHapus = false">
                        Batal
                    </x-button>

                    <form method="POST" :action="hapusUrl">
                        @csrf
                        @method('DELETE')
                        <x-button type="submit" variant="danger" class="w-full sm:w-auto">
                            Hapus
                        </x-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
