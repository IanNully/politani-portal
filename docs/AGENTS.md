# AGENTS.md — Panduan Kerja Agen AI

Dokumen ini adalah panduan wajib bagi seluruh agen AI (seperti Antigravity IDE, OpenCode, atau asisten coding lainnya) yang membantu pengembangan proyek **Portal Institusi Politeknik Pertanian Negeri Lembah Banua (Proyek 16)**.

---

## 1. Aturan Khusus UAS (WAJIB DIPATUHI)

Proyek ini adalah tugas Ujian Akhir Semester (UAS) dengan aturan akademik ketat:
1. **Mahasiswa wajib menjelaskan seluruh kode miliknya saat demo dan menjawab pertanyaan penguji.**
2. **Alat bantu (dokumentasi, tutorial, AI) boleh digunakan untuk belajar, tetapi mahasiswa wajib memahami seluruh pekerjaannya. Kode yang tidak dapat dijelaskan dinilai tidak orisinal.**

### Konsekuensi bagi Agen AI:
* **Dilarang membuat kode yang "terlalu pintar" atau rumit:** Gunakan arsitektur **MVC standar Laravel** saja. Jangan menambahkan *Repository Pattern*, *Service Layer* berlapis, *Action Classes*, *DTO*, *Livewire*, atau *Filament*.
* **Jelaskan setiap perubahan:** Setiap kali membuat atau mengubah kode, berikan ringkasan singkat yang menjelaskan:
  * File apa yang dibuat/diubah.
  * Bagaimana alur kerjanya (Route → Controller → Model/Config → Blade View).
  * Mengapa pendekatan tersebut dipilih.
* **Kerjakan secara bertahap (inkremental):** Jangan men-generate seluruh fitur sekaligus dalam satu respons besar tanpa konfirmasi. Pecah pekerjaan per fitur/modul agar mahasiswa sempat membaca, menguji, dan memahami kodenya.
* **Komentar seperlunya pada logika penting:** Berikan komentar singkat dalam Bahasa Indonesia pada bagian logika bisnis yang sering ditanyakan penguji (misalnya: normalisasi nomor WhatsApp, pembuatan slug unik, aturan stok 0 → `out_of_stock`, dan perbedaan disk penyimpanan lokal vs produksi).
* **Siapkan mahasiswa untuk demo:** Jika diminta atau setelah menyelesaikan satu modul, bantu mahasiswa memahami potensi pertanyaan penguji terkait modul tersebut.

---

## 2. Ringkasan Proyek & Prioritas

* **Institusi (Fiktif):** Politeknik Pertanian Negeri Lembah Banua (Politani Lembah Banua).
* **Tagline:** *"Belajar di Lahan, Berkarya untuk Negeri."*
* **Modul Khusus:** Produk Unit Usaha Kampus / Teaching Factory (TEFA) pada tabel `products`.
* **Prioritas:**
  * **P1 (Wajib selesai & lulus uji sebelum demo):** Portal publik (`/`), katalog & detail produk (`/produk`, `/produk/{slug}`), autentikasi admin (`/admin/login`), dashboard admin (`/admin`), dan CRUD produk (`/admin/products`).
  * **P2 (Opsional, dikerjakan hanya setelah seluruh P1 selesai):** Halaman berita publik (`/berita`, `/berita/{slug}`) dan CRUD berita/pengumuman di admin.
* **Di Luar Ruang Lingkup:** Jangan membuat keranjang belanja, pembayaran online, registrasi publik, pelacakan pesanan, atau PMB online. Transaksi hanya melalui tombol WhatsApp.

---

## 3. Stack Teknologi & Batasan Deployment

| Lapisan | Ketentuan |
|---|---|
| Framework | Laravel 13 (PHP 8.3+) |
| Frontend | Blade, Tailwind CSS, Alpine.js (ikuti hasil desain di folder `design/`) |
| Database | Lokal: MySQL. Produksi: PostgreSQL (Supabase) |
| Storage Gambar | Lokal: disk `public`. Produksi: Supabase Storage (S3-compatible) |
| Deployment | Vercel (`vercel-php`) |

### Aturan Kompatibilitas MySQL, PostgreSQL, & Vercel:
1. **Tanpa tipe `ENUM` database:** Di migration, simpan `category`, `status`, dan `type` sebagai `string`. Validasi dan daftar nilai dikelola menggunakan **PHP Enum** dan validasi Laravel.
2. **Pencarian *case-insensitive*:** Gunakan `whereLike` agar pencarian bekerja seragam di MySQL maupun PostgreSQL.
3. **Nilai *unsigned* di PostgreSQL:** PostgreSQL tidak memiliki tipe *unsigned*, jadi selalu cegah nilai negatif pada `price` dan `stock` di validasi sisi server (`min:0`).
4. **Batas unggah Vercel (~4,5 MB):** Validasi gambar wajib dibatasi **maksimal 2 MB** (`max:2048`), format `jpg,png,webp`.
5. **Filesystem *read-only* di Vercel:** Jangan pernah menyimpan unggahan ke disk lokal di produksi. Gunakan `config/filesystems.php` yang bergantung pada `.env` (disk `public` di lokal, `s3`/Supabase di produksi). Folder tulis sementara di Vercel hanya `/tmp` (`VIEW_COMPILED_PATH=/tmp`).
6. **Konfigurasi Produksi:** Aktifkan *trusted proxies* agar HTTPS berjalan benar; gunakan `LOG_CHANNEL=stderr`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, dan koneksi **Supabase session pooler (port 5432, IPv4)**.

---

## 4. Struktur Data & Aturan Bisnis Wajib

### Sumber Data:
* **Data statis institusi** (hero, sambutan direktur, visi-misi, 6 program studi, fasilitas kampus, footer) disimpan di `config/portal.php` — **bukan** di database.
* **Database:** Tabel `products`, `users`, `posts`, serta tabel bawaan Laravel (`sessions`, `cache`).

### Aturan Bisnis Modul Produk (`products`):
1. **5 Kategori Produk:**
   * `budidaya_hortikultura` → Hasil Budidaya & Hortikultura
   * `perbenihan_pembibitan` → Perbenihan & Pembibitan
   * `pangan_olahan` → Pangan Olahan
   * `saprotan` → Sarana Produksi Pertanian (Saprotan)
   * `jasa_alsintan` → Jasa & Alsintan
2. **Slug Otomatis:** Dibuat dari `name` saat create. Jika duplikat, tambahkan akhiran angka (`kopi-robusta-2`). **Slug tidak boleh berubah saat produk diedit** agar tautan lama tetap valid.
3. **Stok & Status:** Jika admin memilih `status = available` tetapi `stock = 0`, sistem wajib menyimpan status sebagai `out_of_stock`.
4. **Visibilitas `draft`:** Produk berstatus `draft` tidak boleh tampil di Beranda maupun Katalog. Akses langsung ke `/produk/{slug}` untuk produk `draft` wajib mengembalikan **404**.
5. **Nomor WhatsApp (`contact_wa`):** Normalisasi awalan `0` menjadi `62` sebelum validasi/simpan, dan wajib lolos regex `^62[0-9]{8,13}$`.
6. **Manajemen File Gambar:** Saat gambar produk diganti pada *update*, atau saat produk dihapus pada *delete*, hapus berkas gambar lama dari storage agar tidak menumpuk.
7. **Katalog & Paginasi:** Publik menampilkan 9 produk/halaman; Admin menampilkan 10 produk/halaman. Paginasi wajib mempertahankan parameter filter dan pencarian (`withQueryString()`).

---

## 5. Keamanan & Kebersihan Repositori

* **Dilarang keras** menulis, meng-commit, atau menampilkan isi `.env`, API key, password database, atau kredensial rahasia lainnya ke dalam repositori.
* Pastikan `.env.example` selalu diperbarui dengan nama variabel yang dibutuhkan tanpa nilai rahasia.
* Semua form wajib menyertakan `@csrf`.
* Login admin (`/admin/login`) wajib menggunakan *rate limiting* maksimal **5 percobaan per menit** dan menampilkan pesan galat umum (`Email atau password salah`).
* Grup route `/admin` (selain login) wajib dilindungi middleware `auth` dan middleware `admin` (yang mengembalikan HTTP `403` jika `role !== 'admin'`).
* Semua tampilan wajib responsif pada lebar **360 px** (tanpa *horizontal scroll*, tabel admin berubah menjadi kartu) dan **1366 px**, serta memenuhi aksesibilitas dasar (`alt` gambar, label input, target sentuh minimal 44 × 44 px).

---

## 6. Referensi Dokumen Proyek

Sebelum menulis kode, selalu rujuk dokumen berikut di dalam repositori:
* `docs/PRD.md` — Spesifikasi lengkap fitur, route, skema tabel, data seeder, dan *Acceptance Criteria* (AC-01 s.d. AC-24).
* `docs/prompt-desain.md` — Panduan desain antarmuka untuk Google Stitch.
* `design/` — Hasil ekspor desain dari Google Stitch yang menjadi acuan implementasi Blade & Tailwind CSS.
* `design/DESIGN.md` — Dokumentasi design system Politani Lembah Banua