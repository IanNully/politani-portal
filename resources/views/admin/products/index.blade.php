<x-layouts.admin title="Kelola Produk">
    <div x-data="{ modalHapus: false, hapusUrl: '', hapusNama: '' }" class="flex flex-col gap-gutter-lg">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-on-surface">
                    Kelola Produk TEFA
                </h1>
                <p class="font-body text-body-md text-on-surface-variant">
                    Tambah, perbarui, atau atur status produk dan jasa unit usaha kampus.
                </p>
            </div>

            <x-button variant="primary" :href="route('admin.products.create')" class="self-start sm:self-auto shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
                <span>Tambah Produk</span>
            </x-button>
        </div>

        <form method="GET" action="{{ route('admin.products.index') }}" class="rounded-xl bg-surface border border-outline-variant p-gutter-md grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-5 flex flex-col gap-1">
                <label for="q" class="font-label text-label-sm text-on-surface">Cari nama produk</label>
                <input
                    id="q"
                    name="q"
                    type="search"
                    value="{{ $kataKunci }}"
                    placeholder="Contoh: kopi, bibit..."
                    class="w-full min-h-11 px-3.5 py-2 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                >
            </div>

            <div class="md:col-span-3 flex flex-col gap-1">
                <label for="category" class="font-label text-label-sm text-on-surface">Kategori</label>
                <select
                    id="category"
                    name="category"
                    class="w-full min-h-11 px-3.5 py-2 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20"
                >
                    <option value="">Semua kategori</option>
                    @foreach ($daftarKategori as $kategori)
                        <option value="{{ $kategori->value }}" @selected($kategoriAktif === $kategori->value)>
                            {{ $kategori->label() }}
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
                    @foreach ($daftarStatus as $status)
                        <option value="{{ $status->value }}" @selected($statusAktif === $status->value)>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex gap-2">
                <x-button type="submit" variant="primary" class="flex-1">Filter</x-button>
                @if ($adaFilter)
                    <x-button variant="secondary" :href="route('admin.products.index')" aria-label="Reset filter" class="px-3">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">filter_alt_off</span>
                    </x-button>
                @endif
            </div>
        </form>

        @if ($produk->isEmpty())
            <div class="rounded-xl bg-surface border border-outline-variant p-gutter-xl text-center flex flex-col items-center gap-3">
                <span class="material-symbols-outlined text-[36px] text-secondary" aria-hidden="true">inventory_2</span>
                <p class="font-body text-body-lg text-on-surface-variant">Belum ada produk yang cocok.</p>
                @if ($adaFilter)
                    <x-button variant="secondary" :href="route('admin.products.index')">Reset filter</x-button>
                @endif
            </div>
        @else
            {{-- Tampilan tabel untuk desktop (>= md) --}}
            <div class="hidden md:block rounded-xl bg-surface border border-outline-variant overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-variant border-b border-outline-variant">
                        <tr class="font-label text-label-sm text-on-surface-variant">
                            <th class="px-4 py-3">Produk</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Harga</th>
                            <th class="px-4 py-3">Stok</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($produk as $item)
                            @php
                                $urlGambar = $item->path_gambar ? \Illuminate\Support\Facades\Storage::url($item->path_gambar) : null;
                            @endphp
                            <tr class="hover:bg-background/60">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-lg bg-surface-variant border border-outline-variant overflow-hidden shrink-0 flex items-center justify-center text-secondary">
                                            @if ($urlGambar)
                                                <img src="{{ $urlGambar }}" alt="{{ $item->nama }}" class="w-full h-full object-cover">
                                            @else
                                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">inventory_2</span>
                                            @endif
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-body text-body-md font-semibold text-on-surface truncate">{{ $item->nama }}</p>
                                            <div class="flex items-center gap-2">
                                                <span class="font-body text-label-sm text-on-surface-variant truncate">{{ $item->nama_unit }}</span>
                                                @if ($item->unggulan)
                                                    <x-badge status="featured" />
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 font-body text-body-md text-on-surface-variant">
                                    {{ $item->kategori->label() }}
                                </td>
                                <td class="px-4 py-3 font-mono text-body-md text-on-surface whitespace-nowrap">
                                    Rp{{ number_format($item->harga, 0, ',', '.') }}
                                    <span class="font-body text-label-sm text-on-surface-variant">/{{ $item->satuan }}</span>
                                </td>
                                <td class="px-4 py-3 font-mono text-body-md text-on-surface">
                                    {{ $item->stok }}
                                </td>
                                <td class="px-4 py-3">
                                    <x-badge :status="$item->status->value" />
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <x-button variant="secondary" :href="route('admin.products.edit', $item)" class="px-3">
                                            Edit
                                        </x-button>
                                        <x-button
                                            variant="danger"
                                            class="px-3"
                                            data-url="{{ route('admin.products.destroy', $item) }}"
                                            data-nama="{{ $item->nama }}"
                                            @click="hapusUrl = $el.dataset.url; hapusNama = $el.dataset.nama; modalHapus = true"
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

            {{-- Tampilan kartu untuk mobile (< md, 360 px) --}}
            <div class="md:hidden flex flex-col gap-3">
                @foreach ($produk as $item)
                    @php
                        $urlGambar = $item->path_gambar ? \Illuminate\Support\Facades\Storage::url($item->path_gambar) : null;
                    @endphp
                    <article class="rounded-xl bg-surface border border-outline-variant p-4 flex flex-col gap-3">
                        <div class="flex items-start gap-3">
                            <div class="w-16 h-16 rounded-lg bg-surface-variant border border-outline-variant overflow-hidden shrink-0 flex items-center justify-center text-secondary">
                                @if ($urlGambar)
                                    <img src="{{ $urlGambar }}" alt="{{ $item->nama }}" class="w-full h-full object-cover">
                                @else
                                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">inventory_2</span>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1 flex flex-col gap-1">
                                <p class="font-title text-title-md text-on-surface">{{ $item->nama }}</p>
                                <p class="font-label text-label-sm text-secondary">{{ $item->kategori->label() }}</p>
                                <div class="flex flex-wrap items-center gap-1.5 pt-0.5">
                                    <x-badge :status="$item->status->value" />
                                    @if ($item->unggulan)
                                        <x-badge status="featured" />
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between border-t border-outline-variant pt-3 text-body-md">
                            <span class="font-mono text-primary">
                                Rp{{ number_format($item->harga, 0, ',', '.') }}/{{ $item->satuan }}
                            </span>
                            <span class="font-mono text-on-surface-variant">Stok: {{ $item->stok }}</span>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <x-button variant="secondary" :href="route('admin.products.edit', $item)" class="w-full">
                                Edit
                            </x-button>
                            <x-button
                                variant="danger"
                                class="w-full"
                                data-url="{{ route('admin.products.destroy', $item) }}"
                                data-nama="{{ $item->nama }}"
                                @click="hapusUrl = $el.dataset.url; hapusNama = $el.dataset.nama; modalHapus = true"
                            >
                                Hapus
                            </x-button>
                        </div>
                    </article>
                @endforeach
            </div>

            <div>
                {{ $produk->links() }}
            </div>
        @endif

        {{-- Modal konfirmasi hapus Alpine.js --}}
        <div
            x-show="modalHapus"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="judul-modal-hapus"
            @keydown.escape.window="modalHapus = false"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-on-background/50"
        >
            <div @click.outside="modalHapus = false" class="w-full max-w-md rounded-xl bg-surface border border-outline-variant p-gutter-lg flex flex-col gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-status-soldout text-on-status-soldout flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">delete</span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <h2 id="judul-modal-hapus" class="font-headline text-headline-sm text-on-surface">
                            Hapus produk?
                        </h2>
                        <p class="font-body text-body-md text-on-surface-variant">
                            Anda yakin ingin menghapus <strong class="text-on-surface" x-text="hapusNama"></strong>? Tindakan ini tidak dapat dibatalkan dan berkas gambar akan ikut dihapus.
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
