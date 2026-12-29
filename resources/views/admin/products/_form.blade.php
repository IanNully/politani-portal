@php
    $modeEdit = isset($produk);
    $urlLama = $modeEdit && $produk->path_gambar
        ? \Illuminate\Support\Facades\Storage::url($produk->path_gambar)
        : '';

    // Pada mode edit, jika validasi gagal nilai form dikembalikan ke data awal sebelum diubah.
    $kategoriTerpilih = $modeEdit ? $produk->kategori->value : old('kategori', '');
    $statusTerpilih = $modeEdit ? $produk->status->value : old('status', 'draft');
    $deskripsiNilai = $modeEdit ? $produk->deskripsi : old('deskripsi', '');
    $unggulanTerpilih = $modeEdit ? $produk->unggulan : (bool) old('unggulan', false);
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <x-input
            name="nama"
            label="Nama Produk"
            :value="$produk->nama ?? ''"
            :use-old="! $modeEdit"
            placeholder="Contoh: Kopi Robusta Bubuk 200 g"
            required
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="kategori" class="font-label text-label-lg text-on-surface">Kategori</label>
        <select
            id="kategori"
            name="kategori"
            required
            class="w-full min-h-11 px-3.5 py-2.5 rounded-lg border bg-surface font-body text-body-md text-on-surface focus:outline-none focus:ring-2 {{ $errors->has('kategori') ? 'border-danger focus:border-danger focus:ring-danger/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
            <option value="">Pilih kategori...</option>
            @foreach ($daftarKategori as $kategori)
                <option value="{{ $kategori->value }}" @selected($kategoriTerpilih === $kategori->value)>
                    {{ $kategori->label() }}
                </option>
            @endforeach
        </select>
        @error('kategori')
            <p class="font-body text-label-sm text-danger">{{ $message }}</p>
        @enderror
    </div>

    <x-input
        name="nama_unit"
        label="Unit TEFA Pengelola"
        :value="$produk->nama_unit ?? ''"
        :use-old="! $modeEdit"
        placeholder="Contoh: TEFA Pengolahan Pangan"
        required
    />

    <x-input
        name="harga"
        type="number"
        label="Harga (Rupiah)"
        :value="$produk->harga ?? ''"
        :use-old="! $modeEdit"
        min="0"
        step="1"
        placeholder="38000"
        required
    />

    <x-input
        name="satuan"
        label="Satuan Jual"
        :value="$produk->satuan ?? ''"
        :use-old="! $modeEdit"
        placeholder="kg, pack, batang, sampel, hari"
        required
    />

    <x-input
        name="stok"
        type="number"
        label="Stok / Kuota"
        :value="$produk->stok ?? 0"
        :use-old="! $modeEdit"
        min="0"
        step="1"
        hint="Jika status Tersedia tetapi stok 0, sistem otomatis menyimpan sebagai Habis."
        required
    />

    <div class="flex flex-col gap-1.5">
        <label for="status" class="font-label text-label-lg text-on-surface">Status</label>
        <select
            id="status"
            name="status"
            required
            class="w-full min-h-11 px-3.5 py-2.5 rounded-lg border bg-surface font-body text-body-md text-on-surface focus:outline-none focus:ring-2 {{ $errors->has('status') ? 'border-danger focus:border-danger focus:ring-danger/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
            @foreach ($daftarStatus as $status)
                <option value="{{ $status->value }}" @selected($statusTerpilih === $status->value)>
                    {{ $status->label() }}
                </option>
            @endforeach
        </select>
        @error('status')
            <p class="font-body text-label-sm text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <x-input
            name="kontak_wa"
            label="Nomor WhatsApp"
            :value="$produk->kontak_wa ?? ''"
            :use-old="! $modeEdit"
            placeholder="081234567890 atau 6281234567890"
            hint="Awalan 0 otomatis diubah menjadi 62."
            required
        />
    </div>

    <div class="md:col-span-2 flex flex-col gap-1.5">
        <label for="deskripsi" class="font-label text-label-lg text-on-surface">Deskripsi Produk</label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="4"
            maxlength="3000"
            required
            class="w-full px-3.5 py-2.5 rounded-lg border bg-surface font-body text-body-md text-on-surface focus:outline-none focus:ring-2 {{ $errors->has('deskripsi') ? 'border-danger focus:border-danger focus:ring-danger/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >{{ $deskripsiNilai }}</textarea>
        @error('deskripsi')
            <p class="font-body text-label-sm text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div
        class="md:col-span-2 flex flex-col gap-2"
        x-data="{ pratinjau: @js($urlLama) }"
    >
        <label for="gambar" class="font-label text-label-lg text-on-surface">Foto Produk (Opsional)</label>
        <input
            id="gambar"
            name="gambar"
            type="file"
            accept="image/jpeg,image/png,image/webp"
            @change="const f = $event.target.files[0]; pratinjau = f ? URL.createObjectURL(f) : @js($urlLama)"
            class="w-full min-h-11 px-3 py-2 rounded-lg border border-outline bg-surface font-body text-body-md text-on-surface file:mr-3 file:rounded-md file:border-0 file:bg-primary-container file:px-3 file:py-1.5 file:font-label file:text-label-sm file:text-on-primary-container"
        >
        <p class="font-body text-label-sm text-on-surface-variant">Format JPG, PNG, atau WebP. Maksimal 2 MB.</p>
        @error('gambar')
            <p class="font-body text-label-sm text-danger">{{ $message }}</p>
        @enderror

        <template x-if="pratinjau">
            <div class="w-48 aspect-[4/3] rounded-lg overflow-hidden border border-outline-variant bg-surface-variant mt-1">
                <img :src="pratinjau" alt="Pratinjau foto produk" class="w-full h-full object-cover">
            </div>
        </template>
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2.5 min-h-11 cursor-pointer font-body text-body-md text-on-surface">
            <input
                type="checkbox"
                name="unggulan"
                value="1"
                @checked($unggulanTerpilih)
                class="w-5 h-5 rounded border-outline text-primary focus:ring-primary"
            >
            <span>Tampilkan sebagai <strong>Produk Unggulan</strong> di Beranda</span>
        </label>
    </div>
</div>
