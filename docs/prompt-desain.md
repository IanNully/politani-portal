# Prompt Desain UI/UX (Google Stitch) — Portal Politani Lembah Banua

Dokumen ini berisi panduan sistem desain dan prompt terstruktur untuk membuat seluruh layar **Portal Institusi Politeknik Pertanian Negeri Lembah Banua** di **Google Stitch**.

Setiap layar **wajib** dirancang dalam dua ukuran viewport:

* **Mobile:** `360 px` (tanpa *horizontal scroll*, target sentuh minimal `44 × 44 px`)
* **Desktop:** `1366 px`

\---

## 1\. Sistem Desain Global (Design System Prompt)

Gunakan konteks gaya berikut sebagai acuan konsistensi pada seluruh layar di Google Stitch:

> \\\*\\\*Konteks \\\& Identitas Visual:\\\*\\\*
> Desain antarmuka web modern, bersih, kredibel, dan ramah pengguna untuk \\\*\\\*Politeknik Pertanian Negeri Lembah Banua (Politani Lembah Banua)\\\*\\\* dengan tagline \\\*"Belajar di Lahan, Berkarya untuk Negeri."\\\*
>
> \\\*\\\*Palet Warna:\\\*\\\*
> \\\* \\\*\\\*Primary (Hijau Hutan/Agrikultur):\\\*\\\* `#1B4332` (header, tombol utama, aksen institusi)
> \\\* \\\*\\\*Secondary (Hijau Daun Segar):\\\*\\\* `#2D6A4F` (hover state, badge tersedia, aksen kartu)
> \\\* \\\*\\\*Accent (Kuning Panen/Emas Hangat):\\\*\\\* `#D97706` (highlight CTA sekunder, badge unggulan)
> \\\* \\\*\\\*Background:\\\*\\\* `#F8FAF8` (putih kehijauan sangat lembut) dan `#FFFFFF` untuk permukaan kartu
> \\\* \\\*\\\*Teks:\\\*\\\* `#111827` (utama), `#4B5563` (sekunder), kontras tinggi (WCAG AA)
> \\\* \\\*\\\*Status Badge:\\\*\\\* Tersedia (`#DCFCE7` bg / `#166534` teks), Habis (`#FEE2E2` bg / `#991B1B` teks), Draft (`#F3F4F6` bg / `#374151` teks)
>
> \\\*\\\*Tipografi \\\& Gaya:\\\*\\\*
> \\\* Font sans-serif modern yang sangat terbaca (misalnya Plus Jakarta Sans atau Inter).
> \\\* Kartu dengan sudut membulat (`rounded-xl`), bayangan halus, dan jarak antar elemen yang lega.
> \\\* Bahasa seluruh antarmuka: \\\*\\\*Bahasa Indonesia\\\*\\\*.
> \\\* Komponen interaktif menggunakan pola sederhana yang mudah diimplementasikan dengan \\\*\\\*Tailwind CSS + Alpine.js\\\*\\\*.

\---

## 2\. Prompt Per Layar (8 Layar Wajib — PRD D.6)

### Layar 1: Beranda Publik (`/`)

**Prompt Google Stitch:**

> Buatkan desain halaman Beranda responsif (desktop 1366px dan mobile 360px) untuk website resmi \\\*\\\*Politeknik Pertanian Negeri Lembah Banua (Politani Lembah Banua)\\\*\\\* dengan gaya visual agrikultur modern (hijau hutan `#1B4332`, aksen emas panen `#D97706`, latar `#F8FAF8`).
>
> Susun komponen berurutan dari atas ke bawah:
> 1. \\\*\\\*Navbar:\\\*\\\* Logo \\\& nama singkat "Politani Lembah Banua", tautan navigasi (Beranda, Profil, Program Studi, Fasilitas, Berita), tombol menonjol "Produk TEFA". Di mobile 360px, ubah menjadi tombol hamburger.
> 2. \\\*\\\*Hero Section:\\\*\\\* Banner bertema pertanian vokasi modern, judul utama "Politeknik Pertanian Negeri Lembah Banua", tagline "Belajar di Lahan, Berkarya untuk Negeri.", serta 2 tombol CTA: "Lihat Produk TEFA" (primary) dan "Program Studi" (outline).
> 3. \\\*\\\*Sambutan Direktur:\\\*\\\* Foto ilustrasi/potret direktur, nama fiktif "Dr. Ir. H. Ahmad Fauzi, M.P.", dan ringkasan sambutan singkat (\\\~100 kata).
> 4. \\\*\\\*Visi \\\& Misi:\\\*\\\* Kartu terstruktur berisi 1 Visi, 4 poin Misi, dan 3 Tujuan.
> 5. \\\*\\\*Program Studi:\\\*\\\* Grid kartu (3 kolom desktop, 1 kolom mobile) berisi 6 prodi dengan badge jenjang: Teknologi Produksi Tanaman Hortikultura (D4), Agribisnis Pangan (D4), Teknologi Rekayasa Alat dan Mesin Pertanian (D4), Teknologi Perbenihan (D3), Teknologi Pengolahan Hasil Pertanian (D3), dan Budidaya Perikanan (D3).
> 6. \\\*\\\*Produk Unggulan TEFA:\\\*\\\* Judul seksi + grid 6 kartu produk unggulan (foto, badge kategori, nama produk, harga per satuan, dan badge "Habis" pada salah satu produk seperti "Keripik Nangka"). Contoh produk: Selada Hidroponik (Rp12.000/pack), Bibit Durian Okulasi (Rp45.000/batang), Kopi Robusta Bubuk 200 g (Rp38.000/pack), Pupuk Organik Padat (Rp30.000/karung), Uji Kesuburan Tanah (Rp150.000/sampel). Di bawahnya ada tombol "Lihat Semua Produk".
> 7. \\\*\\\*Berita \\\& Pengumuman:\\\*\\\* Layout 2 kolom di desktop (tumpuk di mobile): kiri menampilkan 3 kartu Berita terbaru (judul + tanggal), kanan menampilkan daftar 5 Pengumuman terbaru (judul + tanggal).
> 8. \\\*\\\*Fasilitas Kampus:\\\*\\\* Grid kartu fasilitas: Laboratorium, Greenhouse, Lahan Praktik, Kolam \\\& Kandang, dan Unit TEFA.
> 9. \\\*\\\*Footer:\\\*\\\* Alamat kampus fiktif, kontak, tautan cepat, hak cipta, dan catatan kecil: "Proyek akademik, data fiktif."

\---

### Layar 2: Katalog Produk TEFA (`/produk`)

**Prompt Google Stitch:**

> Buatkan desain halaman \\\*\\\*Katalog Produk TEFA\\\*\\\* responsif (desktop 1366px dan mobile 360px) yang konsisten dengan Beranda Politani Lembah Banua.
>
> Elemen yang harus ada:
> 1. \\\*\\\*Navbar\\\*\\\* yang sama dengan Beranda (menu "Produk TEFA" dalam status aktif).
> 2. \\\*\\\*Header Halaman:\\\*\\\* Judul "Katalog Produk \\\& Jasa TEFA" dan deskripsi singkat.
> 3. \\\*\\\*Bar Pencarian \\\& Filter:\\\*\\\* Input pencarian nama produk ("Cari produk..."), dropdown Kategori (Semua Kategori, Hasil Budidaya \\\& Hortikultura, Perbenihan \\\& Pembibitan, Pangan Olahan, Sarana Produksi Pertanian, Jasa \\\& Alsintan), dropdown Ketersediaan (Semua, Tersedia, Habis), tombol "Terapkan", dan tombol teks "Reset Filter". Di mobile 360px, susun filter secara vertikal agar mudah disentuh (min 44px).
> 4. \\\*\\\*Grid Produk:\\\*\\\* 3 kolom di desktop (1366px) dan 1 kolom di mobile (360px), menampilkan 9 kartu produk. Setiap kartu menampilkan foto produk, label kategori, nama produk, harga per satuan (mis. Rp38.000 / pack), dan badge status "Tersedia" atau "Habis".
> 5. \\\*\\\*Paginasi:\\\*\\\* Navigasi halaman (Sebelumnya, 1, 2, Berikutnya) di bagian bawah.
> 6. \\\*\\\*Variasi Empty State (buat sebagai frame/bagian terpisah):\\\*\\\* Tampilan ketika pencarian tidak menemukan hasil, menampilkan ikon ilustrasi sederhana, teks "Produk tidak ditemukan", keterangan singkat, dan tombol "Reset Filter".
> 7. \\\*\\\*Footer\\\*\\\* yang konsisten.

\---

### Layar 3: Detail Produk (`/produk/{slug}`)

**Prompt Google Stitch:**

> Buatkan desain halaman \\\*\\\*Detail Produk TEFA\\\*\\\* responsif (desktop 1366px dan mobile 360px) untuk Politani Lembah Banua.
>
> Elemen yang harus ada:
> 1. \\\*\\\*Breadcrumb:\\\*\\\* Beranda / Produk TEFA / Kopi Robusta Bubuk 200 g.
> 2. \\\*\\\*Layout Utama (2 kolom di desktop, 1 kolom di mobile):\\\*\\\*
>    \\\* \\\*\\\*Kiri:\\\*\\\* Foto produk besar dengan sudut membulat.
>    \\\* \\\*\\\*Kanan:\\\*\\\* Badge kategori ("Pangan Olahan"), Badge status ("Tersedia" warna hijau), Judul produk ("Kopi Robusta Bubuk 200 g"), Harga menonjol ("Rp38.000 / pack"), informasi Unit TEFA Pengelola ("Unit TEFA Pengolahan Pangan"), informasi Stok ("Stok: 50 pack"), dan tombol utama berwarna hijau WhatsApp dengan ikon WhatsApp: \\\*\\\*"Pesan via WhatsApp"\\\*\\\*.
> 3. \\\*\\\*Deskripsi Lengkap:\\\*\\\* Bagian di bawahnya yang menampilkan deskripsi detail produk dengan tipografi yang nyaman dibaca.
> 4. \\\*\\\*Variasi Status Habis (buat sebagai state kedua):\\\*\\\* Tampilkan kondisi saat produk berstatus "Habis" (misalnya "Ikan Nila Segar", Stok: 0 kg), badge merah "Habis", dan tombol berubah menjadi \\\*\\\*"Tanya Ketersediaan via WhatsApp"\\\*\\\* dengan gaya sekunder/outline.

\---

### Layar 4: Login Admin (`/admin/login`)

**Prompt Google Stitch:**

> Buatkan desain halaman \\\*\\\*Login Admin TEFA\\\*\\\* responsif (desktop 1366px dan mobile 360px) dengan gaya bersih dan profesional.
>
> Elemen yang harus ada:
> 1. Kartu login di tengah layar dengan logo dan judul "Login Pengelola TEFA — Politani Lembah Banua".
> 2. \\\*\\\*Alert Galat (tampilkan sebagai contoh state error):\\\*\\\* Kotak pesan merah lembut di atas form bertuliskan "Email atau password salah."
> 3. Input \\\*\\\*Email\\\*\\\* dengan label jelas.
> 4. Input \\\*\\\*Password\\\*\\\* dengan label jelas.
> 5. Tombol penuh (full-width) "Masuk" warna hijau utama `#1B4332` (tinggi minimal 44px).
> 6. Tautan kecil di bawah kartu: "← Kembali ke Portal Publik".
> 7. Tidak ada tautan registrasi/daftar akun.

\---

### Layar 5: Dashboard Admin (`/admin`)

**Prompt Google Stitch:**

> Buatkan desain halaman \\\*\\\*Dashboard Admin\\\*\\\* responsif (desktop 1366px dan mobile 360px) untuk pengelola TEFA Politani Lembah Banua.
>
> Elemen yang harus ada:
> 1. \\\*\\\*Navigasi Admin:\\\*\\\* Sidebar kiri di desktop (1366px) dan topbar dengan menu drawer/hamburger di mobile (360px). Menu: Dashboard (aktif), Kelola Produk, Lihat Portal (buka tab baru), dan tombol Logout.
> 2. \\\*\\\*Header:\\\*\\\* Sapaan "Selamat datang, Admin TEFA" dan tombol cepat "+ Tambah Produk".
> 3. \\\*\\\*4 Kartu Statistik\\\*\\\* (4 kolom di desktop, 2x2 atau 1 kolom di mobile):
>    \\\* Total Produk (contoh: 12)
>    \\\* Produk Tersedia (contoh: 9)
>    \\\* Produk Habis (contoh: 2)
>    \\\* Draft (contoh: 1)
> 4. \\\*\\\*Kartu Pintasan Cepat:\\\*\\\* Tombol/kartu aksi menuju "Tambah Produk Baru", "Kelola Daftar Produk", dan "Lihat Portal Publik".

\---

### Layar 6: Daftar Produk Admin (`/admin/products`)

**Prompt Google Stitch:**

> Buatkan desain halaman \\\*\\\*Daftar Produk Admin\\\*\\\* responsif (desktop 1366px dan mobile 360px).
>
> Elemen yang harus ada:
> 1. \\\*\\\*Header \\\& Aksi:\\\*\\\* Judul "Kelola Produk TEFA" dan tombol utama "+ Tambah Produk".
> 2. \\\*\\\*Notifikasi Flash (contoh sukses):\\\*\\\* Banner hijau lembut di atas tabel bertuliskan "Produk berhasil diperbarui." dengan tombol tutup.
> 3. \\\*\\\*Bar Pencarian \\\& Filter:\\\*\\\* Input cari nama produk, filter Kategori, filter Status (Semua, Tersedia, Habis, Draft), dan tombol Reset.
> 4. \\\*\\\*Tampilan Desktop (1366px) — Tabel Data:\\\*\\\* Kolom berisi Thumbnail Gambar, Nama Produk, Kategori, Harga/Satuan, Stok, Status (badge), Unggulan (ikon bintang/badge), dan Aksi (tombol "Edit" dan "Hapus").
> 5. \\\*\\\*Tampilan Mobile (360px) — Daftar Kartu (WAJIB, tanpa horizontal scroll):\\\*\\\* Setiap baris produk berubah menjadi kartu ringkas yang menampilkan thumbnail, nama, kategori, harga, stok, badge status \\\& unggulan, serta 2 tombol aksi "Edit" dan "Hapus" yang mudah disentuh (min 44px).
> 6. \\\*\\\*Paginasi:\\\*\\\* Navigasi halaman (10 data per halaman).

\---

### Layar 7: Form Tambah / Ubah Produk (`/admin/products/create` \& `/edit`)

**Prompt Google Stitch:**

> Buatkan desain halaman \\\*\\\*Form Tambah / Ubah Produk\\\*\\\* responsif (desktop 1366px dan mobile 360px) di dalam layout Admin.
>
> Elemen yang harus ada:
> 1. Judul "Tambah Produk Baru" dan tombol kembali "← Kembali ke Daftar Produk".
> 2. Form di dalam kartu putih yang rapi, setiap input memiliki label jelas dan contoh pesan validasi merah di bawah salah satu input (misal: "Ukuran gambar maksimal 2 MB.").
> 3. Field input:
>    \\\* Nama Produk (text)
>    \\\* Kategori (select 5 kategori)
>    \\\* Unit TEFA Pengelola (text)
>    \\\* Harga dalam Rupiah (number) \\\& Satuan Jual (text, contoh: pack, kg, sampel) — sejajar 2 kolom di desktop
>    \\\* Stok / Kuota (number) \\\& Status (select: Tersedia, Habis, Draft) — sejajar 2 kolom di desktop
>    \\\* Nomor WhatsApp Unit (text, placeholder `6281234567890`, teks bantuan: "Awali dengan 62 atau 0")
>    \\\* Checkbox / Toggle "Tampilkan sebagai Produk Unggulan di Beranda"
>    \\\* Deskripsi Lengkap (textarea)
>    \\\* Unggah Foto Produk (file input JPG/PNG/WebP maks 2 MB) dilengkapi area \\\*\\\*pratinjau gambar (image preview)\\\*\\\*.
> 4. Tombol aksi di bagian bawah: "Batal" (sekunder) dan "Simpan Produk" (primary hijau).

\---

### Layar 8: Modal Konfirmasi Hapus

**Prompt Google Stitch:**

> Buatkan desain \\\*\\\*Modal Konfirmasi Hapus Produk\\\*\\\* yang muncul di atas halaman Daftar Produk Admin (desktop 1366px dan mobile 360px) dengan latar belakang overlay gelap transparan.
>
> Elemen yang harus ada:
> 1. Ikon peringatan berwarna merah lembut.
> 2. Judul: "Hapus Produk?"
> 3. Pesan konfirmasi yang menyebut nama produk secara spesifik: \\\*"Apakah Anda yakin ingin menghapus \\\*\\\*Kopi Robusta Bubuk 200 g\\\*\\\*? Data dan gambar produk ini akan dihapus permanen."\\\*
> 4. Dua tombol sejajar: \\\*\\\*"Batal"\\\*\\\* (abu-abu netral) dan \\\*\\\*"Hapus"\\\*\\\* (merah `#DC2626`), masing-masing tinggi minimal 44px.

\---

## 3\. Catatan Revisi Desain (Syarat AC-24: Minimal 2 Revisi)

Gunakan tabel ini untuk mencatat minimal 2 kali iterasi perbaikan desain di Google Stitch, lalu simpan tangkapan layar sebelum \& sesudah di folder `design/`.

|Revisi|Tanggal|Layar yang Direvisi|Masalah yang Ditemukan|Perbaikan yang Dilakukan|Bukti Tangkapan Layar|
|-|-|-|-|-|-|
|Revisi 1|26 Desember 2026|Logo baru (Navbar, Footer, Login)|Logo lama kurang menarik dan belum tersedia varian latar gelap/terang|Membuat 5 varian logo vektor baru (`logo-mark`, `logo-horizontal`, `logo-horizontal-putih`, `logo-stacked`, `logo-mark-mono`) yang selaras dengan palet Politani Lembah Banua|`design/screenshots/revisi-1-logo-beranda-desktop.png`|
|Revisi 2|26 Desember 2026|Layar 2 — Katalog Produk (`360 px`)|Gambar produk terlalu besar pada tampilan `360 px` sehingga daftar terlalu memanjang|Diubah menjadi tata letak horizontal dengan foto persegi di kiri dan badge kategori, status, nama produk, serta harga bersebelahan di kanan pada layar `360 px`|`design/screenshots/revisi-2-katalog-mobile-stitch.png`|

Lihat rincian lengkap beserta bukti implementasi produksi pada `docs/revisi-desain.md`.



