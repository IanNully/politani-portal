{{--
    Footer publik. Seluruh konten diambil dari config/portal.php.
--}}
@php
    $institusi = config('portal.institusi');
    $footer = config('portal.footer');
@endphp
<footer class="bg-primary text-primary-container">
    <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg">
        <div class="md:col-span-5 flex flex-col gap-3">
            <img src="{{ asset('images/logo-horizontal-putih.svg') }}" alt="{{ $institusi['nama'] }}" class="h-12 w-auto self-start object-contain">
            <p class="font-body text-body-md max-w-prose">{{ $footer['alamat'] }}</p>
        </div>

        <div class="md:col-span-4 flex flex-col gap-2">
            <h3 class="font-label text-label-lg text-on-primary">Kontak Resmi</h3>
            <p class="font-body text-body-md">Telepon: {{ $footer['telepon'] }}</p>
            <p class="font-body text-body-md">Email: {{ $footer['email'] }}</p>
            <p class="font-body text-body-md">Layanan TEFA: {{ $footer['jam_layanan'] }}</p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-2">
            <h3 class="font-label text-label-lg text-on-primary">Tautan Cepat</h3>
            @foreach ($footer['tautan_cepat'] as $tautan)
                <a href="{{ url($tautan['href']) }}" class="inline-flex items-center min-h-11 font-body text-body-md hover:text-on-primary focus-visible:outline-2 focus-visible:outline-on-primary rounded">{{ $tautan['label'] }}</a>
            @endforeach
        </div>
    </div>

    <div class="border-t border-secondary">
        <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <p class="font-body text-body-md">{{ $footer['hak_cipta'] }}</p>
            <p class="font-label text-label-sm">{{ $institusi['keterangan_akademik'] }}</p>
        </div>
    </div>
</footer>
