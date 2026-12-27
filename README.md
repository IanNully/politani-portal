# Portal Institusi — Politeknik Pertanian Negeri Lembah Banua

**Proyek 16 (Tugas UAS Mata Kuliah IMK):** Portal Institusi Politeknik Pertanian Negeri Lembah Banua (*Politani Lembah Banua*) dengan modul khusus **Produk Unit Usaha Kampus / Teaching Factory (TEFA)**.

> *"Belajar di Lahan, Berkarya untuk Negeri."*
> Catatan: Seluruh identitas institusi, nama tokoh, berita, pengumuman, dan produk pada proyek ini bersifat **fiktif** untuk keperluan akademik.

| Atribut | Keterangan |
|---|---|
| Pengembang | Miftakul Huda Septian Eka Saputra (`C030325070`) |
| URL Produksi (Live) | https://politani-portal-iannully.vercel.app |
| Stack | Laravel 13 (PHP 8.3+), Blade, Tailwind CSS 4, Alpine.js |
| Database | MySQL (lokal) · PostgreSQL Supabase (produksi) |
| Storage Gambar | Disk `public` (lokal) · Supabase Storage S3-compatible (produksi) |
| Deployment | Vercel (`vercel-php@0.9.0`) |

---

## 1. Ringkasan Fitur (Prioritas P1)

### Portal Publik (Tanpa Login)
- **Beranda (`/`)**: Navbar responsif (menu hamburger Alpine.js), Hero + CTA, Sambutan Direktur, Visi & Misi, 6 Program Studi (D3/D4), maks. 6 Produk Unggulan TEFA (tanpa `draft`), 3 Berita & 5 Pengumuman terbaru, Fasilitas Kampus, dan Footer. Data statis institusi dikelola melalui `config/portal.php`.
- **Katalog Produk (`/produk`)**: Pencarian *case-insensitive* (`whereLike` untuk MySQL & PostgreSQL), filter 5 kategori & status (`available`/`out_of_stock`), paginasi 9 produk/halaman (`withQueryString()`), *empty state*, dan tombol reset filter.
- **Detail Produk (`/produk/{slug}`)**: Menampilkan foto, kategori, unit TEFA pengelola, harga/satuan, stok, status, deskripsi, dan tombol WhatsApp dinamis (`Pesan via WhatsApp` / `Tanya Ketersediaan via WhatsApp`). Produk berstatus `draft` atau slug tidak valid mengembalikan halaman **404** kustom.

### Panel Admin (`/admin`)
- **Autentikasi (`/admin/login`)**: Dilindungi *rate limiting* `throttle:5,1`, CSRF, pesan galat generik, regenerasi session, dan middleware `auth` + `admin` (`403` untuk non-admin).
- **Dashboard (`/admin`)**: 4 kartu statistik (Total, Tersedia, Habis, Draft) dan pintasan cepat.
- **CRUD Produk (`/admin/products`)**: Pencarian & filter (termasuk `draft`), paginasi 10/halaman, tabel desktop → **kartu mobile (`360 px`)**, validasi sisi server (`StoreProductRequest`: harga/stok `min:0`, normalisasi WA `0` → `62`, unggah gambar `jpg/png/webp` maks. 2 MB), pratinjau gambar & modal konfirmasi hapus Alpine.js, slug unik tetap saat update, aturan stok `0` → `out_of_stock`, serta penghapusan otomatis gambar lama saat ganti/hapus.

---

## 2. Cara Menjalankan di Lokal (MySQL)

### Prasyarat
- PHP `8.3+` (dengan ekstensi `pdo_mysql`, `pdo_pgsql`, `mbstring`, `openssl`, `gd`, `fileinfo`, `intl`)
- Composer `2.x`
- Node.js `20.x` / `22.x` & npm
- MySQL `8.x` (buat database lokal, mis. `politani_portal` dan `politani_portal_test` untuk pengujian)

### Langkah Instalasi

```powershell
# 1. Clone repositori
git clone https://github.com/IanNully/politani-portal.git
cd politani-portal

# 2. Pasang dependensi backend & frontend
composer install
npm install

# 3. Salin konfigurasi lingkungan
Copy-Item .env.example .env
```

Buka `.env` dan isi nilai lokal yang diperlukan (jangan pernah commit `.env`):
- `DB_DATABASE=politani_portal`, `DB_USERNAME`, `DB_PASSWORD`
- `ADMIN_EMAIL` dan `ADMIN_PASSWORD` (dipakai oleh `DatabaseSeeder` untuk membuat akun admin awal)
- `CONTACT_WA` (nomor WhatsApp format `62...` untuk data contoh)

Lanjutkan inisialisasi aplikasi:

```powershell
# 4. Buat APP_KEY, migrasi + isi data awal, dan tautkan storage lokal
php artisan key:generate
php artisan migrate --seed
php artisan storage:link

# 5. Build aset frontend (atau `npm run dev` untuk mode pengembangan)
npm run build

# 6. Jalankan server lokal
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser, dan `/admin/login` untuk masuk dengan `ADMIN_EMAIL` / `ADMIN_PASSWORD` yang Anda atur di `.env`.

---

## 3. Pengujian & Pemeriksaan Kualitas

```powershell
# Feature & unit tests (memakai database MySQL `politani_portal_test` di phpunit.xml)
php artisan test

# Analisis statis PHPStan (level 7, wajib --memory-limit=1G di Windows)
vendor\bin\phpstan analyse --memory-limit=1G

# Format kode Laravel Pint
vendor\bin\pint --test

# Build produksi Vite + Tailwind 4
npm run build
```

---

## 4. Ringkasan Deployment Produksi (Vercel + Supabase)

Aplikasi di-deploy pada Vercel menggunakan arsitektur berikut:
- **Entry point & konfigurasi:** `api/index.php`, `vercel.json` (`vercel-php@0.9.0`, `buildCommand: "npm run build"`, `outputDirectory: "public"`), dan `.vercelignore`.
- **Filesystem *read-only*:** Seluruh cache bootstrap dan kompilasi Blade diarahkan ke `/tmp` (`VIEW_COMPILED_PATH=/tmp/views`, `APP_*_CACHE=/tmp/*.php`); log dikirim ke `stderr`; session & cache memakai driver `database`.
- **Pengaturan Project Vercel:** Node.js `22.x`, Fluid Compute dimatikan (`fluid: false`, kompatibel dengan handler Lambda klasik `vercel-php`), dan SSO Protection dimatikan agar tautan publik dapat dibuka dari jendela *incognito*.
- **Database PostgreSQL (Supabase):** Terhubung via **Session Pooler (port `5432`, IPv4)** dengan `DB_SSLMODE=require`. Migrasi dijalankan dari lokal menggunakan `php artisan migrate --seed --force`. **Row Level Security (RLS)** diaktifkan pada seluruh tabel di schema `public` agar Data API publik Supabase tetap tertutup sementara Laravel mengakses langsung via role `postgres`.
- **Storage Gambar (Supabase Storage S3):** Menggunakan bucket publik `produk` dengan `FILESYSTEM_DISK=s3`, `AWS_USE_PATH_STYLE_ENDPOINT=true`, `AWS_ENDPOINT`, dan `AWS_URL`.
- **Keamanan Kredensial:** Seluruh nilai rahasia (`APP_KEY`, `DB_PASSWORD`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`) disimpan sebagai *sensitive environment variables* di Dashboard Vercel dan tidak pernah masuk ke repositori. Lihat `.env.example` untuk daftar lengkap nama variabel.

---

## 5. Struktur Direktori & Dokumentasi Proyek

| Path | Isi |
|---|---|
| `app/Enums/` | `ProductCategory`, `ProductStatus`, `PostType` (pengganti ENUM database) |
| `app/Http/Controllers/` | `HomeController`, `ProductController`, `Admin\AuthController`, `Admin\DashboardController`, `Admin\ProductController` |
| `app/Http/Middleware/` | `EnsureUserIsAdmin` (menolak non-admin dengan HTTP `403`) |
| `app/Http/Requests/` | `StoreProductRequest` (validasi produk, normalisasi WA, batas unggah 2 MB) |
| `app/Models/` | `Product` (`produk`), `Post` (`publikasi`), `User` (`users`, PK `id_pengguna`) |
| `config/portal.php` | Data statis institusi (hero, sambutan, visi-misi, 6 prodi, fasilitas, footer) |
| `resources/views/` | Layout & komponen Blade (`x-navbar`, `x-footer`, `x-product-card`, `x-badge`, `x-button`, `x-input`) |
| `api/index.php` & `vercel.json` | Konfigurasi deployment serverless `vercel-php` |
| `docs/PRD.md` | Spesifikasi fitur, skema, dan Acceptance Criteria (AC-01 – AC-24) |
| `docs/AGENTS.md` | Aturan kerja akademik UAS & batasan arsitektur MVC standar |
| `docs/DATABASE.md` | Kamus data, relasi ERD, dan aturan penamaan |
| `docs/roadmap.md` | Roadmap pengembangan bertahap dan strategi branching |
| `docs/prompt-desain.md` | Prompt Google Stitch (8 layar × desktop & mobile) dan ringkasan revisi |
| `docs/prompt-frontend.md` | Prompt & panduan translasi desain Stitch ke Blade + Tailwind 4 + Alpine.js |
| `docs/revisi-desain.md` | Catatan rinci revisi desain beserta bukti tangkapan layar |
| `docs/bahan-demo.md` | Skrip alur demo UAS dan daftar pertanyaan penguji per modul |
| `design/` | Ekspor desain Google Stitch (16 layar HTML, 5 komponen, `DESIGN.md`, tokens, `screenshots/`) |
