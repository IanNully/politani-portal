# Bahan Demo & Daftar Pertanyaan Penguji UAS

Panduan praktis presentasi demo **Portal Institusi Politeknik Pertanian Negeri Lembah Banua (Proyek 16)** untuk ujian akhir semester (durasi 8–10 menit).

---

## 1. Checklist Persiapan Sebelum Demo

- [ ] Buka tautan produksi di jendela **Incognito**: `https://politani-portal-iannully.vercel.app` (membuktikan AC-20 tanpa login Vercel).
- [ ] Siapkan 1 berkas foto produk uji (`.jpg`/`.png`/`.webp`, ukuran **≤ 2 MB**) dan 1 berkas uji gagal (mis. > 2 MB atau file non-gambar) bila penguji meminta uji validasi.
- [ ] Siapkan akun admin produksi (`ADMIN_EMAIL` / `ADMIN_PASSWORD` — jangan buka `.env` di layar proyektor).
- [ ] Siapkan Chrome DevTools (*Device Toolbar*) dengan preset lebar **`360 px`** (mobile) dan **`1366 px`** (desktop).
- [ ] Opsional: siapkan terminal lokal untuk menunjukkan `php artisan test` (41 passed) dan `git log --all --oneline -- .env` (kosong).

---

## 2. Skrip Alur Demo (8–10 Menit)

### Menit 0:00–1:00 — Pengenalan & Arsitektur
- Perkenalkan proyek: Portal Institusi **Politeknik Pertanian Negeri Lembah Banua** dengan modul khusus **Produk Unit Usaha Kampus (Teaching Factory / TEFA)**.
- Jelaskan arsitektur **MVC standar Laravel 13**: `routes/web.php` → Controller (`HomeController`, `ProductController`, `Admin\*`) → Model (`Product`, `Post`, `User`) + `config/portal.php` → Blade View + Tailwind CSS 4 + Alpine.js.
- Jelaskan pembedaan sumber data: profil institusi statis di `config/portal.php`; data dinamis di database MySQL (lokal) & PostgreSQL Supabase (produksi); gambar di disk `public` (lokal) & Supabase Storage S3 (produksi).

### Menit 1:00–2:30 — Portal Publik (`/`)
- Tunjukkan Beranda di **Incognito** (`1366 px`): Navbar, Hero + 2 CTA, Sambutan Direktur (`#profil`), Visi-Misi, 6 Program Studi (D3/D4), Produk Unggulan (maks. 6, tidak ada `draft`), 3 Berita + 5 Pengumuman terbaru, Fasilitas Kampus, dan Footer dengan catatan *"Proyek akademik, data fiktif"*.
- Klik salah satu tautan navbar (mis. **Program Studi** atau **Fasilitas**) untuk menunjukkan navigasi halus tanpa tertutup header (`scroll-mt-20`).

### Menit 2:30–4:30 — Katalog & Detail Produk (`/produk`, `/produk/{slug}`)
- Klik **"Lihat Semua Produk"** → `/produk`:
  1. Cari `kopi` lalu `KOPI` → keduanya menampilkan **Kopi Robusta Bubuk 200 g** (*case-insensitive* di PostgreSQL via `whereLike`).
  2. Gabungkan filter kategori **Pangan Olahan** + status **Habis** → tampil **Keripik Nangka** (atau produk habis lainnya), cek paginasi mempertahankan parameter query (`withQueryString()`).
  3. Cari kata acak (mis. `zzzzz`) → tunjukkan *empty state* **"Produk tidak ditemukan"** lalu klik **"Reset filter"**.
- Buka halaman detail produk tersedia (`/produk/kopi-robusta-bubuk-200-g`) → tunjukkan tombol **"Pesan via WhatsApp"** yang mengarah ke `https://wa.me/62...` dengan pesan otomatis berisi nama produk dan harga.
- Buka produk habis (`/produk/ikan-nila-segar`) → tombol berubah menjadi **"Tanya Ketersediaan via WhatsApp"**.
- Buka langsung URL produk `draft` (`/produk/roti-manis-tefa`) → tampil halaman **404** kustom (AC-09).

### Menit 4:30–6:00 — Autentikasi & Keamanan Admin (`/admin/login`)
- Akses `/admin` sebelum login → otomatis dialihkan ke `/admin/login` (AC-10).
- Coba login dengan password salah → muncul pesan galat generik **"Email atau password salah"** (tidak membocorkan apakah email terdaftar), dan jelaskan pembatasan *rate limiting* 5 percobaan/menit (`throttle:5,1`).
- Login dengan akun admin → masuk ke **Dashboard (`/admin`)**, tunjukkan 4 kartu statistik (Total, Tersedia, Habis, Draft) yang sesuai jumlah data di tabel.

### Menit 6:00–8:00 — CRUD Produk & Upload Gambar ke Supabase Storage
- Buka **Kelola Produk (`/admin/products`)** → tunjukkan filter termasuk status `draft` dan paginasi 10/halaman.
- **Create:** Klik **Tambah Produk**, tunjukkan pratinjau gambar langsung (Alpine.js), masukkan nomor WA berawalan `0` (otomatis dinormalisasi ke `62`), unggah foto ≤ 2 MB, lalu simpan → produk langsung tampil di `/produk` dengan URL gambar dari `https://ilyoljadwzgsvshwrlzx.supabase.co/storage/v1/object/public/produk/...`.
- **Update & Aturan Stok 0:** Edit produk uji tersebut, ubah stok menjadi `0` dengan status `Tersedia` → simpan → tunjukkan status otomatis menjadi **Habis (`out_of_stock`)**, dan slug URL lama **tidak berubah**.
- **Delete:** Klik **Hapus** → muncul modal konfirmasi Alpine.js yang menyebut nama produk → uji klik **Batal** (tidak terhapus), lalu klik **Hapus** (produk & berkas gambar di storage ikut terhapus).

### Menit 8:00–9:30 — Audit Responsif (`360 px`) & Deployment
- Buka DevTools `360 px` di Beranda, Katalog, dan Daftar Produk Admin:
  - Navbar berubah menjadi hamburger menu Alpine.js.
  - Tabel admin otomatis berubah menjadi **daftar kartu mobile** tanpa *horizontal scroll*.
- Tunjukkan bahwa foto produk (mis. *Keripik Nangka*) tetap tampil setelah redeploy produksi (AC-21) karena tersimpan di Supabase Storage, bukan filesystem Vercel.
- Klik **Keluar (Logout)** lalu akses `/admin` kembali → dialihkan ke `/admin/login`.

---

## 3. Potensi Pertanyaan Penguji & Jawaban Ringkas per Modul

### Modul 0 — Fondasi UI (Tailwind CSS 4, Blade, Alpine.js)
1. **Apa fungsi blok `@theme` di `resources/css/app.css`?**
   - Di Tailwind CSS 4, `@theme` mendefinisikan token desain (warna `#1B4332`, font `Ubuntu` / `Plus Jakarta Sans`, spacing, radius) sebagai CSS variables yang otomatis menghasilkan utility class seperti `bg-primary`, `text-headline-lg`, dan `bg-status-available`.
2. **Mengapa memakai komponen Blade (`x-product-card`, `x-badge`, `x-button`)?**
   - Supaya tampilan konsisten antara Beranda, Katalog, dan Admin tanpa duplikasi markup HTML. Komponen menerima data lewat `@props` dan slot.
3. **Di mana saja Alpine.js dipakai?**
   - Hanya untuk interaktivitas UI ringan tanpa build SPA rumit: menu hamburger mobile (`x-navbar` & `layouts/admin`), pratinjau foto sebelum unggah (`_form.blade.php`), dan modal konfirmasi hapus (`admin/products/index.blade.php`).

### Modul 1 — Database, Migration, Enum, & Seeder
4. **Mengapa tidak memakai tipe kolom `ENUM` di database dan mengapa tidak memakai SQLite?**
   - `ENUM` berbeda implementasinya antara MySQL dan PostgreSQL serta sulit diubah saat migrasi. Menyimpan sebagai `string` lalu membatasinya dengan **PHP Enum** (`ProductCategory`, `ProductStatus`, `PostType`) dan validasi Laravel membuat migrasi 100% portabel antara MySQL (lokal) dan PostgreSQL (produksi). SQLite ditinggalkan agar perilaku tipe data dan query lokal sedekat mungkin dengan produksi.
5. **Mengapa data program studi, visi-misi, dan fasilitas ditaruh di `config/portal.php`, bukan tabel database?**
   - Data profil institusi jarang berubah dan bukan fokus CRUD modul khusus (TEFA). Menaruhnya di `config/portal.php` menghindari tabel yang tidak perlu sekaligus mengurangi beban query pada Beranda.
6. **Mengapa foreign key `id_pengguna` memakai `nullOnDelete()`?**
   - Agar bila suatu saat akun admin dihapus, data produk TEFA dan publikasi yang pernah dibuat tidak ikut terhapus; kolom `id_pengguna` hanya dikosongkan (`NULL`).

### Modul 2–3 — Beranda, Katalog, Detail, & WhatsApp
7. **Bagaimana memastikan produk `draft` tidak pernah bocor ke pengunjung?**
   - Model `Product` memiliki `scopeTerlihatPublik()` (`where('status', '!=', ProductStatus::Draft)`) yang dipakai di `HomeController` dan `ProductController@index`. Pada `ProductController@show`, jika `$product->status === ProductStatus::Draft`, sistem langsung menjalankan `abort(404)`.
8. **Mengapa pencarian memakai `whereLike()` dan bukan `LIKE` biasa?**
   - Di MySQL `LIKE` umumnya *case-insensitive*, tetapi di PostgreSQL `LIKE` bersifat *case-sensitive* (harus `ILIKE`). Method `whereLike()` bawaan Laravel secara otomatis menerjemahkan ke query yang *case-insensitive* di kedua database, sehingga `kopi` dan `KOPI` memberi hasil identik.
9. **Bagaimana slug unik dibuat dan mengapa tidak boleh berubah saat update?**
   - Pada `Product::booted()` event `creating`, `buatSlugUnik()` membentuk slug dari `nama`; jika sudah ada di tabel, ditambahkan akhiran `-2`, `-3`, dst. Slug sengaja tidak diubah saat `updating` supaya tautan publik `/produk/{slug}` yang sudah dibagikan tidak menjadi 404.
10. **Bagaimana cara kerja normalisasi nomor WhatsApp dan tombol pesan dinamis?**
    - Mutator `kontakWa` di model `Product` menghapus karakter non-digit dan mengubah awalan `0` menjadi `62`. Validasi regex `^62[0-9]{8,13}$` memastikan format valid di `StoreProductRequest`. Pada view detail, teks tombol dan pesan `https://wa.me/{kontak_wa}?text=...` otomatis menyesuaikan status `available` vs `out_of_stock`.

### Modul 4–5 — Autentikasi Admin & CRUD Produk
11. **Apa perbedaan middleware `auth` dan `admin`?**
    - `auth` memeriksa apakah pengguna sudah login (jika belum, dialihkan `302` ke `/admin/login`). Middleware kustom `admin` (`EnsureUserIsAdmin`) memeriksa `$request->user()->role === 'admin'` dan menolak pengguna non-admin dengan HTTP `403 Forbidden`.
12. **Mengapa pesan gagal login dibuat generik ("Email atau password salah") dan diberi `throttle:5,1`?**
    - Pesan generik mencegah *account enumeration* (penyerang tidak tahu apakah email terdaftar), sedangkan `throttle:5,1` membatasi maksimal 5 percobaan per menit untuk mencegah *brute force*.
13. **Bagaimana aturan bisnis stok 0 → `out_of_stock` diterapkan?**
    - Di event `saving` pada `App\Models\Product`: jika `status === ProductStatus::Available` dan `stok === 0`, status otomatis diubah menjadi `ProductStatus::OutOfStock` sebelum disimpan ke database.
14. **Mengapa batas unggah gambar 2 MB dan mengapa gambar lama dihapus saat ganti/hapus produk?**
    - Batas body request Vercel Function ~4,5 MB, sehingga `max:2048` (2 MB) memberi ruang aman. `Storage::delete($product->path_gambar)` mencegah berkas yatim (*orphan files*) menumpuk di storage lokal maupun Supabase Storage.

### Modul 7 — Deployment Vercel + Supabase
15. **Mengapa filesystem Vercel tidak bisa menyimpan gambar unggahan dan apa peran `/tmp`?**
    - Serverless Function Vercel berjalan di filesystem *read-only* dan *ephemeral* (hilang saat *cold start* / redeploy). Oleh karena itu, cache bootstrap & kompilasi Blade diarahkan ke `/tmp` (`VIEW_COMPILED_PATH=/tmp/views`, `APP_*_CACHE=/tmp/*.php`), sedangkan unggahan permanen diarahkan ke Supabase Storage lewat `FILESYSTEM_DISK=s3` tanpa mengubah kode controller.
16. **Mengapa menggunakan Supabase Session Pooler (port `5432`) dan mengapa RLS diaktifkan?**
    - Direct host Supabase hanya IPv6, sedangkan Vercel & jaringan lokal umumnya IPv4 — Session Pooler port `5432` menyediakan koneksi IPv4 yang kompatibel penuh dengan *prepared statements* dan migrasi Laravel. RLS diaktifkan di seluruh 10 tabel `public` tanpa policy `anon` agar REST Data API publik Supabase tertutup, sementara Laravel tetap dapat membaca/menulis lewat koneksi langsung role `postgres`.
17. **Mengapa `vercel.json` memakai `vercel-php@0.9.0`, Node `22.x`, dan `fluid: false`?**
    - Dependensi Symfony 8 pada Laravel 13 (`composer.lock`) mensyaratkan PHP `>=8.4.1`, yang terpenuhi oleh `vercel-php@0.9.0` (PHP 8.5 + `pdo_pgsql`). Runtime komunitas `vercel-php` memakai handler AWS Lambda klasik (`launcher.launcher`) dan Node `22.x`, sehingga Fluid Compute dimatikan (`fluid: false`).
18. **Bagaimana memastikan tidak ada password atau API key yang bocor ke GitHub?**
    - `.env` tercantum di `.gitignore` dan `.vercelignore`, telah diaudit dengan `git log --all --oneline -- .env` (kosong), `.env.example` hanya memuat nama variabel, dan seluruh kredensial produksi (`APP_KEY`, `DB_PASSWORD`, `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`) diisi langsung di Vercel Environment Variables sebagai *sensitive*.
