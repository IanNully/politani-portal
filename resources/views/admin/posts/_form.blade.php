@php
    $modeEdit = isset($publikasi);
    // Pada mode edit, jika validasi gagal nilai form dikembalikan ke data awal sebelum diubah.
    $jenisTerpilih = $modeEdit ? $publikasi->jenis->value : old('jenis', '');
    $terbitNilai = $modeEdit
        ? ($publikasi->terbit_pada ? $publikasi->terbit_pada->format('Y-m-d\TH:i') : '')
        : old('terbit_pada', '');
    $isiNilai = $modeEdit ? $publikasi->isi : old('isi', '');
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <x-input
            name="judul"
            label="Judul Berita / Pengumuman"
            :value="$publikasi->judul ?? ''"
            :use-old="! $modeEdit"
            placeholder="Contoh: Kelulusan Angkatan Pertama Program D3 Politani Lembah Banua"
            required
        />
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="jenis" class="font-label text-label-lg text-on-surface">Jenis Publikasi</label>
        <select
            id="jenis"
            name="jenis"
            required
            class="w-full min-h-11 px-3.5 py-2.5 rounded-lg border bg-surface font-body text-body-md text-on-surface focus:outline-none focus:ring-2 {{ $errors->has('jenis') ? 'border-danger focus:border-danger focus:ring-danger/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
            <option value="">Pilih jenis...</option>
            @foreach ($daftarJenis as $jenis)
                <option value="{{ $jenis->value }}" @selected($jenisTerpilih === $jenis->value)>
                    {{ $jenis->label() }}
                </option>
            @endforeach
        </select>
        @error('jenis')
            <p class="font-body text-label-sm text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col gap-1.5">
        <label for="terbit_pada" class="font-label text-label-lg text-on-surface">Tanggal &amp; Jam Terbit (Opsional)</label>
        <input
            id="terbit_pada"
            name="terbit_pada"
            type="datetime-local"
            value="{{ $terbitNilai }}"
            class="w-full min-h-11 px-3.5 py-2.5 rounded-lg border bg-surface font-body text-body-md text-on-surface focus:outline-none focus:ring-2 {{ $errors->has('terbit_pada') ? 'border-danger focus:border-danger focus:ring-danger/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >
        <p class="font-body text-label-sm text-on-surface-variant">Kosongkan bila ingin disimpan sebagai draft (belum tampil di publik).</p>
        @error('terbit_pada')
            <p class="font-body text-label-sm text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2 flex flex-col gap-1.5">
        <label for="isi" class="font-label text-label-lg text-on-surface">Isi Publikasi</label>
        <textarea
            id="isi"
            name="isi"
            rows="8"
            maxlength="10000"
            required
            class="w-full px-3.5 py-2.5 rounded-lg border bg-surface font-body text-body-md text-on-surface focus:outline-none focus:ring-2 {{ $errors->has('isi') ? 'border-danger focus:border-danger focus:ring-danger/20' : 'border-outline focus:border-primary focus:ring-primary/20' }}"
        >{{ $isiNilai }}</textarea>
        @error('isi')
            <p class="font-body text-label-sm text-danger">{{ $message }}</p>
        @enderror
    </div>
</div>
