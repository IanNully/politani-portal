{{--
    Footer publik. Isi sementara statis; pada Tahap 1 dipindah ke config/portal.php.
--}}
<footer class="bg-primary text-primary-container">
    <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl py-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-gutter-lg">
        <div class="md:col-span-5 flex flex-col gap-3">
            <img src="{{ asset('images/logo-horizontal-putih.svg') }}" alt="Politeknik Pertanian Negeri Lembah Banua" class="h-12 w-auto self-start object-contain">
            <p class="font-body text-body-md max-w-prose">Jl. Raya Lembah Banua Km. 12, Kecamatan Agraria Makmur, Kabupaten Lembah Banua, Kalimantan Selatan 70714.</p>
        </div>

        <div class="md:col-span-4 flex flex-col gap-2">
            <h3 class="font-label text-label-lg text-on-primary">Kontak Resmi</h3>
            <p class="font-body text-body-md">Telepon: (0511) 555-0192</p>
            <p class="font-body text-body-md">Email: info@politani-lembahbanua.ac.id</p>
            <p class="font-body text-body-md">Layanan TEFA: Senin–Jumat, 08.00–16.00 WITA</p>
        </div>

        <div class="md:col-span-3 flex flex-col gap-2">
            <h3 class="font-label text-label-lg text-on-primary">Tautan Cepat</h3>
            <a href="{{ route('home') }}" class="font-body text-body-md hover:text-on-primary py-1">Beranda</a>
            <a href="{{ route('home') }}#program-studi" class="font-body text-body-md hover:text-on-primary py-1">Program Studi</a>
            <a href="{{ url('/produk') }}" class="font-body text-body-md hover:text-on-primary py-1">Katalog Produk TEFA</a>
            <a href="{{ route('home') }}#fasilitas" class="font-body text-body-md hover:text-on-primary py-1">Fasilitas Kampus</a>
        </div>
    </div>

    <div class="border-t border-secondary">
        <div class="max-w-7xl mx-auto px-4 md:px-gutter-xl py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
            <p class="font-body text-body-md">© 2026 Politeknik Pertanian Negeri Lembah Banua. Hak cipta dilindungi.</p>
            <p class="font-label text-label-sm">Proyek akademik, data fiktif.</p>
        </div>
    </div>
</footer>
