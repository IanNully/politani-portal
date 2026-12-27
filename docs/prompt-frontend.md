# Prompt Implementasi Frontend — Blade, Tailwind CSS 4, & Alpine.js

Dokumen ini mendokumentasikan prompt dan panduan implementasi frontend yang digunakan untuk menerjemahkan hasil ekspor desain Google Stitch di folder `design/` ke dalam arsitektur **Laravel 13 MVC standar** (Blade + Tailwind CSS 4 + Alpine.js) tanpa pustaka UI tambahan.

---

## 1. Prompt Fondasi UI & Token Desain (Tahap 0)

> Terjemahkan token desain dari `design/DESIGN.md` dan `design/design-system-tokens.json` ke dalam `resources/css/app.css` menggunakan blok `@theme` Tailwind CSS 4:
> - Warna utama: `primary` (`#1B4332`), `secondary` (`#2D6A4F`), `accent` (`#D97706`), latar `background` (`#F8FAF8`), permukaan `surface` (`#FFFFFF`), serta warna semantik badge status (`status-available`, `status-soldout`, `status-draft`), tombol `whatsapp` (`#15803D`), dan `danger` (`#DC2626`).
> - Tipografi: **Ubuntu** (judul), **Plus Jakarta Sans** (teks & label), **Ubuntu Sans Mono** (harga/angka tabular).
> - Buat layout utama `components/layouts/app.blade.php` dan komponen Blade reusable sesuai `design/components/*.html`: `x-button`, `x-badge`, `x-input`, `x-navbar` (dengan menu hamburger Alpine.js untuk mobile `360 px`), dan `x-footer` (membaca data institusi dari `config/portal.php`).
> - Pastikan seluruh target sentuh minimal `44 × 44 px` (`min-h-11`), kontras warna memenuhi WCAG AA, dan tidak ada *horizontal scroll* pada `360 px` maupun `1366 px`.

---

## 2. Prompt Portal Publik — Beranda, Katalog, & Detail (Tahap 2–3)

> Implementasikan seluruh tampilan publik mengikuti `design/screens/beranda-publik-*.html`, `katalog-produk-tefa-*.html`, dan `detail-produk-tefa-*.html`:
> 1. **Beranda (`resources/views/home.blade.php`):** Pecah menjadi komponen Blade bersih (`x-home.hero`, `x-home.sambutan`, `x-home.visi-misi`, `x-home.program-studi`, `x-home.produk-unggulan`, `x-home.berita`, `x-home.fasilitas`). Tambahkan `scroll-mt-20` pada setiap seksi agar anchor link tidak tertutup navbar *sticky*. Tampilkan maksimal 6 produk unggulan bukan `draft` memakai komponen `x-product-card`.
> 2. **Katalog (`resources/views/products/index.blade.php`):** Form GET untuk pencarian `q`, filter `category` (5 kategori dari `ProductCategory::cases()`), dan filter `status` (`available`, `out_of_stock`). Grid 1 kolom pada `360 px` dan 3 kolom pada `1366 px`. Tampilkan *empty state* "Produk tidak ditemukan" beserta tombol "Reset filter" bila hasil kosong, serta paginasi 9/halaman dengan `withQueryString()`.
> 3. **Detail (`resources/views/products/show.blade.php`):** Breadcrumb, layout 2 kolom desktop / 1 kolom mobile, foto produk (`Storage::url()`), informasi unit TEFA & stok, serta tombol WhatsApp dinamis ("Pesan via WhatsApp" untuk `available`, "Tanya Ketersediaan via WhatsApp" untuk `out_of_stock`) yang membuka `https://wa.me/{kontak_wa}?text=...` di tab baru.

---

## 3. Prompt Panel Admin — Login, Dashboard, & CRUD Produk (Tahap 4–5)

> Implementasikan panel admin mengikuti `design/screens/login-admin-tefa-*.html`, `dashboard-admin-*.html`, `daftar-produk-admin-*.html`, `form-tambah-produk-admin-*.html`, dan `modal-konfirmasi-hapus-*.html`:
> 1. **Layout Admin (`components/layouts/admin.blade.php`):** Header responsif dengan menu mobile drawer Alpine.js (`x-data="{ sidebarOpen: false }"`), tautan Dashboard, Produk TEFA, Lihat Portal (`target="_blank"`), tombol logout POST `@csrf`, dan banner notifikasi flash (`session('sukses')` / `session('error')`).
> 2. **Login (`admin/auth/login.blade.php`):** Kartu terpusat, alert galat umum, input email & password berlabel jelas, tanpa tautan registrasi.
> 3. **Dashboard (`admin/dashboard.blade.php`):** 4 kartu statistik (Total, Tersedia, Habis, Draft) dan kartu pintasan cepat.
> 4. **Daftar Produk (`admin/products/index.blade.php`):** Form filter (cari, kategori, status termasuk `draft`). Pada desktop (`md:block`) tampil sebagai **tabel**; pada mobile (`md:hidden`, `360 px`) tampil sebagai **daftar kartu** tanpa *horizontal scroll*. Tambahkan **modal konfirmasi hapus Alpine.js** yang menampilkan nama produk secara dinamis sebelum submit form `DELETE`.
> 5. **Form Create/Edit (`admin/products/_form.blade.php`):** Form parsial yang dipakai ulang oleh `create.blade.php` dan `edit.blade.php`, lengkap dengan pesan galat per-field (`@error`), input unggah gambar (`accept="image/jpeg,image/png,image/webp"`), dan pratinjau gambar langsung menggunakan Alpine.js (`URL.createObjectURL`).

---

## 4. Prompt Audit QA Responsif & Aksesibilitas (Tahap 6)

> Lakukan audit visual seluruh layar pada lebar `360 px` dan `1366 px`:
> - Pastikan `document.documentElement.scrollWidth <= window.innerWidth` (nol *horizontal scroll*).
> - Pastikan seluruh gambar memiliki atribut `alt`, input memiliki `<label for="...">`, fokus keyboard terlihat (`focus-visible:outline-2`), dan target sentuh minimal `44 × 44 px`.
> - Terjemahkan tautan paginasi ke Bahasa Indonesia (`lang/id/pagination.php`) dan buat halaman `resources/views/errors/404.blade.php` yang selaras dengan sistem desain Politani Lembah Banua.
