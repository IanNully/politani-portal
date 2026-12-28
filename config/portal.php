<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Data Statis Institusi (Politani Lembah Banua)
    |--------------------------------------------------------------------------
    | Seluruh konten statis portal publik (hero, sambutan, visi-misi,
    | program studi, fasilitas, dan footer) disimpan di sini agar tidak
    | memenuhi database.
    */

    'institusi' => [
        'nama' => 'Politeknik Pertanian Negeri Lembah Banua',
        'singkatan' => 'Politani Lembah Banua',
        'tagline' => 'Belajar di Lahan, Berkarya untuk Negeri.',
        'keterangan_akademik' => 'Proyek akademik, data fiktif.',
    ],

    'hero' => [
        'gambar' => 'images/hero-kampus.jpg',
        'badge' => 'Pendidikan Vokasi Pertanian & Teaching Factory',
        'judul' => 'Politeknik Pertanian Negeri Lembah Banua',
        'subjudul' => 'Belajar di Lahan, Berkarya untuk Negeri. Pendidikan vokasi pertanian terapan berbasis Teaching Factory & Farm.',
        'cta_utama' => [
            'label' => 'Lihat Produk TEFA',
            'url' => '/produk',
        ],
        'cta_sekunder' => [
            'label' => 'Program Studi',
            'url' => '#program-studi',
        ],
    ],

    'sambutan' => [
        'foto' => 'images/direktur.jpg',
        'nama_direktur' => 'Dr. Ir. Hendra Kusuma, M.P.',
        'jabatan' => 'Direktur Politani Lembah Banua',
        'isi' => [
            'Selamat datang di Portal Resmi Politeknik Pertanian Negeri Lembah Banua. Sebagai perguruan tinggi vokasi, kami berkomitmen menghadirkan pendidikan yang dekat dengan dunia kerja dan kebutuhan nyata sektor pertanian.',
            'Melalui Teaching Factory (TEFA) dan Teaching Farm, mahasiswa belajar langsung mulai dari budidaya, pengolahan hasil, hingga pemasaran produk berkualitas bersama dosen dan mitra industri. Semoga portal ini menjadi jembatan informasi dan kolaborasi bagi calon mahasiswa, masyarakat, serta mitra usaha.',
        ],
    ],

    'visi_misi' => [
        'visi' => 'Menjadi politeknik pertanian unggul yang menghasilkan lulusan terampil, mandiri, dan berwawasan keberlanjutan.',
        'misi' => [
            'Menyelenggarakan pendidikan vokasi berbasis praktik dan standar industri.',
            'Mengembangkan penelitian terapan untuk pertanian berkelanjutan.',
            'Menguatkan kewirausahaan melalui Teaching Factory.',
            'Memberdayakan masyarakat dan bermitra dengan industri.',
        ],
        'tujuan' => [
            'Menghasilkan lulusan vokasi yang siap kerja, adaptif, dan berdaya saing.',
            'Meningkatkan hilirisasi produk riset dan inovasi unit usaha kampus.',
            'Memperluas jejaring kemitraan strategis dengan dunia usaha dan pemerintah daerah.',
        ],
    ],

    'program_studi' => [
        [
            'nama' => 'Teknologi Produksi Tanaman Hortikultura',
            'jenjang' => 'D4',
            'deskripsi' => 'Budidaya sayuran, buah, dan tanaman hias secara modern termasuk sistem hidroponik dan rumah kaca.',
        ],
        [
            'nama' => 'Agribisnis Pangan',
            'jenjang' => 'D4',
            'deskripsi' => 'Manajemen rantai pasok, pemasaran, dan kewirausahaan komoditas pangan dari hulu ke hilir.',
        ],
        [
            'nama' => 'Teknologi Rekayasa Alat dan Mesin Pertanian',
            'jenjang' => 'D4',
            'deskripsi' => 'Perancangan, pengoperasian, perawatan, dan otomasi alat serta mesin pertanian tepat guna.',
        ],
        [
            'nama' => 'Teknologi Perbenihan',
            'jenjang' => 'D3',
            'deskripsi' => 'Produksi, pengujian mutu, sertifikasi benih unggul, serta teknik perbanyakan vegetatif.',
        ],
        [
            'nama' => 'Teknologi Pengolahan Hasil Pertanian',
            'jenjang' => 'D3',
            'deskripsi' => 'Pengolahan, pengemasan, dan pengendalian mutu pangan olahan bernilai tambah tinggi.',
        ],
        [
            'nama' => 'Budidaya Perikanan',
            'jenjang' => 'D3',
            'deskripsi' => 'Teknik pembenihan, pembesaran, manajemen kualitas air, dan produksi pakan ikan air tawar.',
        ],
    ],

    'fasilitas' => [
        [
            'nama' => 'Laboratorium Terpadu',
            'deskripsi' => 'Fasilitas uji tanah, mutu benih, analisis pangan, dan mikrobiologi pertanian.',
        ],
        [
            'nama' => 'Greenhouse & Hidroponik',
            'deskripsi' => 'Rumah kaca terkontrol untuk praktik budidaya hortikultura presisi sepanjang tahun.',
        ],
        [
            'nama' => 'Lahan Praktik & Teaching Farm',
            'deskripsi' => 'Areal budidaya tanaman pangan, perkebunan, dan pengujian varietas seluas belasan hektare.',
        ],
        [
            'nama' => 'Kolam & Kandang Praktik',
            'deskripsi' => 'Unit perikanan air tawar dan peternakan terpadu sebagai sarana belajar mahasiswa.',
        ],
        [
            'nama' => 'Unit Teaching Factory (TEFA)',
            'deskripsi' => 'Pusat produksi dan etalase resmi produk olahan, saprotan, benih, dan layanan alsintan.',
        ],
    ],

    'footer' => [
        'alamat' => 'Jl. Raya Lembah Banua Km. 12, Kecamatan Agraria Makmur, Kabupaten Lembah Banua, Kalimantan Selatan 70714.',
        'telepon' => '(0511) 555-0192',
        'email' => 'info@politani-lembahbanua.ac.id',
        'jam_layanan' => 'Senin–Jumat, 08.00–16.00 WITA',
        'hak_cipta' => '© 2026 Politeknik Pertanian Negeri Lembah Banua. Hak cipta dilindungi.',
        'tautan_cepat' => [
            ['label' => 'Beranda', 'href' => '/'],
            ['label' => 'Program Studi', 'href' => '/#program-studi'],
            ['label' => 'Katalog Produk TEFA', 'href' => '/produk'],
            ['label' => 'Berita & Pengumuman', 'href' => '/berita'],
            ['label' => 'Fasilitas Kampus', 'href' => '/#fasilitas'],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi Seeder (dibaca dari .env agar tetap aman saat config:cache)
    |--------------------------------------------------------------------------
    */
    'seeder' => [
        'admin_email' => env('ADMIN_EMAIL', 'admin@politani.ac.id'),
        'admin_password' => env('ADMIN_PASSWORD', ''),
        'contact_wa' => env('CONTACT_WA', '6281234567890'),
    ],
];
