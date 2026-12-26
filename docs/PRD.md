# PRD: Portal Institusi Politeknik Pertanian

| Atribut | Keterangan |
|---|---|
| Proyek | 16: Portal Institusi Politeknik Pertanian |
| Modul khusus | Produk Unit Usaha Kampus (tabel `products`) |
| Pengembang | Miftakul Huda Septian Eka Saputra (C030325070) |
| Versi | 1.0, 26 Desember 2026 |
| Tenggat pengumpulan | 29 Desember 2026 (Edlink) |

**Label prioritas:** **P1** wajib ada saat demo. **P2** opsional, dikerjakan setelah seluruh P1 lulus uji.

---

## A. Ringkasan Eksekutif & Tujuan Sistem

### A.1 Identitas Institusi
* **Nama:** Politeknik Pertanian Negeri Lembah Banua (Politani Lembah Banua). Nama ini **fiktif** dan hanya untuk keperluan proyek akademik.
* **Tagline:** "Belajar di Lahan, Berkarya untuk Negeri."
* **Karakter:** perguruan tinggi vokasi pertanian dengan unit Teaching Factory (TEFA) dan Teaching Farm yang dikelola mahasiswa serta dosen.

### A.2 Tujuan
1. Menjadi pusat informasi akademik dan institusi bagi calon mahasiswa, mahasiswa, dan masyarakat.
2. Menjadi etalase resmi produk dan jasa TEFA bagi masyarakat dan mitra industri.
3. Memudahkan pengelola TEFA memperbarui harga, stok, dan status produk tanpa mengubah kode.

### A.3 Sasaran Pengguna

| Pengguna | Kebutuhan utama |
|---|---|
| Calon mahasiswa | Mengenal program studi dan fasilitas |
| Masyarakat dan mitra industri | Mencari produk, melihat harga dan ketersediaan, lalu memesan |
| Admin / pengelola TEFA | Mengelola data produk dengan cepat dan aman |

### A.4 Di Luar Ruang Lingkup
Keranjang belanja, pembayaran online, registrasi akun publik, pelacakan pesanan, dan penerimaan mahasiswa baru online. Transaksi diselesaikan melalui WhatsApp.

---

## B. Stack Teknologi & Batasan Teknis

### B.1 Stack

| Lapisan | Teknologi |
|---|---|
| Framework | Laravel 13 (PHP 8.3 atau lebih baru) |
| Tampilan | Blade, Tailwind CSS, Alpine.js |
| Database lokal | MySQL |
| Database produksi | PostgreSQL di Supabase |
| Penyimpanan gambar | Lokal: disk `public`. Produksi: Supabase Storage (S3-compatible) |
| Deployment | Vercel dengan runtime komunitas `vercel-php` |
| Alat bantu | Google Stitch (desain dan MCP), Antigravity IDE, OpenCode |

### B.2 Batasan Deployment

| Batasan | Ketentuan implementasi |
|---|---|
| Sistem file Vercel tidak menyimpan berkas unggahan secara permanen | Gambar produk di produksi **wajib** disimpan di Supabase Storage. Folder sementara hanya `/tmp` (mis. `VIEW_COMPILED_PATH=/tmp`) |
| Batas body request Vercel Function untuk runtime PHP sekitar 4,5 MB | Ukuran unggah gambar dibatasi **maksimal 2 MB** |
| Koneksi database dari Vercel | Gunakan **Supabase session pooler** (port 5432, IPv4). Jika koneksi penuh dan harus pindah ke transaction pooler (port 6543), *prepared statements* perlu disesuaikan dan filter boolean diuji ulang |
| Aplikasi berada di belakang proxy | Aktifkan *trusted proxies* agar URL dan aset memakai HTTPS |
| Log dan cache | `LOG_CHANNEL=stderr`, `SESSION_DRIVER=database`, `CACHE_STORE=database` |
| Migrasi produksi | Jalankan `php artisan migrate --seed` dari komputer lokal dengan koneksi ke Supabase |

### B.3 Kebutuhan Non-Fungsional
* **Responsif (P1):** rapi, terbaca, dan tanpa *horizontal scroll* pada lebar **360 px** dan **1366 px**. Tabel admin pada 360 px ditampilkan sebagai kartu.
* **Kesesuaian desain (P1):** Blade dan Tailwind mengikuti hasil ekspor Google Stitch di folder `design/`.
* **Usabilitas (P1):** setiap input memiliki label; pesan galat tampil di dekat input; aksi berhasil menampilkan notifikasi; daftar kosong menampilkan *empty state*; aksi hapus selalu dikonfirmasi.
* **Aksesibilitas (P1):** gambar memiliki `alt`, kontras teks memadai, target sentuh minimal 44 × 44 px, dan navigasi dapat dipakai dengan keyboard.
* **Keamanan (P1):** CSRF pada semua form, password di-*hash*, pembatasan percobaan login (5 kali per menit), validasi di sisi server, serta `.env`, API key, dan password **tidak** diunggah ke GitHub.
* **Kemudahan dijelaskan (P1):** struktur MVC standar Laravel tanpa lapisan tambahan yang tidak diperlukan.

---

## C. Fitur Halaman Publik (Tanpa Login)

### C.1 Fitur Dasar Portal (P1)

Seluruh komponen berikut berada di Beranda (`/`), berurutan dari atas.

| Komponen | Isi dan perilaku | Komponen Blade | Sumber data |
|---|---|---|---|
| Navbar | Logo, tautan antarbagian, tautan "Produk TEFA"; menu hamburger (Alpine.js) pada mobile | `x-navbar` | Statis |
| Hero | Banner, tagline, CTA "Lihat Produk TEFA" (ke `/produk`) dan "Program Studi" (ke `#prodi`) | `x-home.hero` | `config/portal.php` |
| Sambutan Direktur | Foto ilustrasi, nama fiktif, ringkasan sambutan maksimal 120 kata | `x-home.sambutan` | `config/portal.php` |
| Visi & Misi | Satu visi, 3–5 misi, 3 tujuan | `x-home.visi-misi` | `config/portal.php` |
| Program Studi | Kartu nama prodi, jenjang (D3/D4), dan deskripsi singkat | `x-home.program-studi` | `config/portal.php` |
| Produk Unggulan | Lihat C.2.1 | `x-product-card` | Tabel `products` |
| Berita & Pengumuman | 3 berita dan 5 pengumuman terbaru, masing-masing dengan judul dan tanggal | `x-home.berita` | Tabel `posts` |
| Fasilitas Kampus | Laboratorium, greenhouse, lahan praktik, kolam dan kandang, unit TEFA | `x-home.fasilitas` | `config/portal.php` |
| Footer | Alamat, kontak, tautan cepat, hak cipta, keterangan "Proyek akademik, data fiktif" | `x-footer` | `config/portal.php` |

**Data contoh program studi:**

| Program studi | Jenjang |
|---|---|
| Teknologi Produksi Tanaman Hortikultura | D4 |
| Agribisnis Pangan | D4 |
| Teknologi Rekayasa Alat dan Mesin Pertanian | D4 |
| Teknologi Perbenihan | D3 |
| Teknologi Pengolahan Hasil Pertanian | D3 |
| Budidaya Perikanan | D3 |

**Visi (contoh):** "Menjadi politeknik pertanian unggul yang menghasilkan lulusan terampil, mandiri, dan berwawasan keberlanjutan."

**Misi (contoh):**
1. Menyelenggarakan pendidikan vokasi berbasis praktik dan standar industri.
2. Mengembangkan penelitian terapan untuk pertanian berkelanjutan.
3. Menguatkan kewirausahaan melalui Teaching Factory.
4. Memberdayakan masyarakat dan bermitra dengan industri.

**Halaman berita (P2):** `/berita` (daftar berpaginasi) dan `/berita/{slug}` (isi artikel).

### C.2 Modul Khusus: Produk Unit Usaha Kampus (P1)

#### Kategori Produk

| Nilai di database | Label | Contoh |
|---|---|---|
| `budidaya_hortikultura` | Hasil Budidaya & Hortikultura | Sayuran hidroponik, beras organik, buah, ikan segar |
| `perbenihan_pembibitan` | Perbenihan & Pembibitan | Benih unggul bersertifikat, bibit buah dan perkebunan |
| `pangan_olahan` | Pangan Olahan | Kopi kemasan, kecap, keripik buah, roti, olahan hasil ternak |
| `saprotan` | Sarana Produksi Pertanian (Saprotan) | Pupuk organik, pestisida hayati, pakan ternak dan ikan |
| `jasa_alsintan` | Jasa & Alsintan | Uji laboratorium, sewa dan perakitan alsintan, *agroedutourism* |

#### C.2.1 Produk Unggulan di Beranda
* Menampilkan paling banyak **6 produk** dengan `is_featured = true` dan status bukan `draft`, diurutkan dari yang terakhir diperbarui.
* Data contoh menyediakan minimal **4** produk unggulan.
* Kartu berisi foto, kategori, nama, harga per satuan, dan badge "Habis" bila sesuai.
* Tombol "Lihat Semua Produk" mengarah ke `/produk`.

#### C.2.2 Katalog Produk (`/produk`)
* Pencarian berdasarkan **nama produk**, tidak membedakan huruf besar dan kecil di MySQL maupun PostgreSQL (gunakan `whereLike`).
* Filter **kategori** (5 pilihan) dan **ketersediaan** (`available`, `out_of_stock`).
* Pencarian dan filter dapat digabung, dikirim sebagai query string, contoh: `/produk?q=kopi&category=pangan_olahan&status=available`.
* 9 produk per halaman; paginasi mempertahankan filter.
* Tombol "Reset filter" dan *empty state* "Produk tidak ditemukan".
* Grid 1 kolom pada 360 px dan 3 kolom pada 1366 px.

#### C.2.3 Detail Produk (`/produk/{slug}`)
* Menampilkan gambar, nama, kategori, deskripsi, unit TEFA pengelola, harga, satuan jual, stok, dan status.
* Tombol **"Pesan via WhatsApp"** membuka `https://wa.me/{contact_wa}?text={pesan}` di tab baru.
* Pesan otomatis: `Halo {unit_name}, saya ingin memesan {name} (Rp{price}/{unit_measure}). Apakah masih tersedia?`
* Jika status `out_of_stock`, tombol berubah menjadi **"Tanya Ketersediaan via WhatsApp"** dengan pesan yang sesuai.
* Produk `draft` atau slug yang tidak ada menghasilkan halaman **404**.

### C.3 Route Publik

| Method | URI | Controller@method | Nama route | Prioritas |
|---|---|---|---|---|
| GET | `/` | `HomeController@index` | `home` | P1 |
| GET | `/produk` | `ProductController@index` | `products.index` | P1 |
| GET | `/produk/{product:slug}` | `ProductController@show` | `products.show` | P1 |
| GET | `/berita` | `PostController@index` | `posts.index` | P2 |
| GET | `/berita/{post:slug}` | `PostController@show` | `posts.show` | P2 |

---

## D. Fitur Halaman Admin (Memerlukan Login)

### D.1 Autentikasi (P1)
* Login dengan email dan password di `/admin/login`; tidak ada registrasi publik.
* Pesan gagal login bersifat umum ("Email atau password salah").
* Session diperbarui setelah login dan dihapus saat logout.
* Akses ke `/admin/*` tanpa login dialihkan ke halaman login.
* Akun admin awal dibuat oleh seeder dari variabel `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env`.

### D.2 Dashboard (P1)
* Kartu statistik: **total produk**, **tersedia**, **habis**, dan **draft**.
* Pintasan "Tambah Produk", "Kelola Produk", dan "Lihat Portal".

### D.3 CRUD Produk (P1)

| Operasi | Kebutuhan |
|---|---|
| **Read** | Tabel berisi gambar kecil, nama, kategori, harga, stok, status, unggulan, dan aksi. Pencarian nama, filter kategori dan status (termasuk `draft`), 10 data per halaman |
| **Create** | Form tambah produk dengan validasi, unggah dan pratinjau gambar (Alpine.js) |
| **Update** | Form ubah seluruh data, termasuk status dan toggle `is_featured`. Gambar lama dihapus bila diganti |
| **Delete** | Modal konfirmasi Alpine.js yang menyebut nama produk; tombol "Batal" dan "Hapus". Berkas gambar ikut dihapus |

#### Aturan Validasi Form

| Field | Aturan |
|---|---|
| `name` | Wajib, maksimal 150 karakter |
| `category` | Wajib, salah satu dari 5 kategori |
| `unit_name` | Wajib, maksimal 120 karakter |
| `price` | Wajib, bilangan bulat, minimal 0 (rupiah) |
| `unit_measure` | Wajib, maksimal 30 karakter (kg, pack, batang, sampel, hari, paket, orang) |
| `stock` | Wajib, bilangan bulat, minimal 0. Untuk jasa, berarti kuota yang tersedia |
| `status` | Wajib: `available`, `out_of_stock`, atau `draft` |
| `is_featured` | Boolean |
| `description` | Wajib, maksimal 3.000 karakter |
| `image` | Opsional; JPG, PNG, atau WebP; maksimal 2 MB |
| `contact_wa` | Wajib; awalan `0` diubah menjadi `62`; hasil akhir sesuai `^62[0-9]{8,13}$` |

#### Aturan Bisnis
* `slug` dibuat otomatis dari `name`; bila sudah ada, diberi akhiran angka (`kopi-robusta-2`). Slug tidak berubah saat nama diedit agar tautan lama tetap berlaku.
* Jika `status = available` dan `stock = 0`, sistem menyimpan status `out_of_stock`.
* Produk `draft` tidak tampil di halaman publik mana pun.
* Perubahan data langsung terlihat di halaman publik setelah halaman dimuat ulang.

### D.4 Kelola Berita & Pengumuman (P2)
CRUD sederhana tabel `posts`: judul, jenis (berita/pengumuman), isi, dan tanggal terbit. Konten statis lain (prodi, fasilitas, visi-misi) diubah melalui `config/portal.php`.

### D.5 Route Admin

| Method | URI | Controller@method | Nama route |
|---|---|---|---|
| GET | `/admin/login` | `Admin\AuthController@create` | `login` |
| POST | `/admin/login` | `Admin\AuthController@store` | `login.store` |
| POST | `/admin/logout` | `Admin\AuthController@destroy` | `logout` |
| GET | `/admin` | `Admin\DashboardController@index` | `admin.dashboard` |
| GET | `/admin/products` | `Admin\ProductController@index` | `admin.products.index` |
| GET | `/admin/products/create` | `Admin\ProductController@create` | `admin.products.create` |
| POST | `/admin/products` | `Admin\ProductController@store` | `admin.products.store` |
| GET | `/admin/products/{product}/edit` | `Admin\ProductController@edit` | `admin.products.edit` |
| PUT | `/admin/products/{product}` | `Admin\ProductController@update` | `admin.products.update` |
| DELETE | `/admin/products/{product}` | `Admin\ProductController@destroy` | `admin.products.destroy` |

Route P2 `posts` memakai `Route::resource('posts', Admin\PostController::class)` di dalam grup admin.

### D.6 Daftar Layar untuk Desain (Google Stitch)
Setiap layar dirancang untuk 360 px dan 1366 px.

1. Beranda
2. Katalog Produk (termasuk *empty state*)
3. Detail Produk (status tersedia dan habis)
4. Login Admin (termasuk pesan galat)
5. Dashboard Admin
6. Daftar Produk Admin
7. Form Tambah/Ubah Produk
8. Modal Konfirmasi Hapus

---

## E. Hak Akses (Role & Permissions)

| Fitur / aksi | Pengunjung (Guest) | Admin Institusi / Pengelola TEFA |
|---|:---:|:---:|
| Melihat halaman portal | ✔ | ✔ |
| Mencari dan memfilter katalog | ✔ | ✔ |
| Melihat detail produk `available` / `out_of_stock` | ✔ | ✔ |
| Melihat produk `draft` | ✘ | ✔ (area admin) |
| Menghubungi unit usaha via WhatsApp | ✔ | ✔ |
| Mengakses dashboard admin | ✘ | ✔ |
| Menambah, mengubah, menghapus produk | ✘ | ✔ |
| Mengatur status dan produk unggulan | ✘ | ✔ |
| Mengelola berita dan pengumuman (P2) | ✘ | ✔ |

**Penerapan:** grup route `/admin` (kecuali login) dilindungi middleware `auth` dan `admin`. Middleware `admin` menolak pengguna yang `role`-nya bukan `admin` dengan status 403.

---

## F. Model Data (Skema Database)

Seluruh tabel dibuat melalui **Laravel migration** agar kompatibel dengan MySQL dan PostgreSQL. Kategori, status, dan jenis disimpan sebagai `string`, lalu dibatasi dengan PHP Enum dan validasi (tanpa `ENUM` khusus database).

### F.1 Tabel `products`

| Kolom | Tipe (migration) | Constraint | Keterangan |
|---|---|---|---|
| `id` | `id()` | PK, auto increment | Identitas produk |
| `name` | `string(150)` | not null | Nama produk atau jasa |
| `slug` | `string(170)` | not null, **unique** | URL detail |
| `category` | `string(40)` | not null, index | Salah satu dari 5 kategori |
| `unit_name` | `string(120)` | not null | Unit TEFA pengelola |
| `price` | `unsignedBigInteger` | not null | Harga dalam rupiah |
| `unit_measure` | `string(30)` | not null | Satuan jual |
| `stock` | `unsignedInteger` | not null, default 0 | Stok atau kuota |
| `status` | `string(20)` | not null, default `draft`, index | `available`, `out_of_stock`, `draft` |
| `is_featured` | `boolean` | not null, default false, index | Produk unggulan |
| `description` | `text` | not null | Deskripsi lengkap |
| `image_path` | `string` | nullable | Path gambar; bila kosong tampil gambar pengganti |
| `contact_wa` | `string(20)` | not null | Nomor WhatsApp format `62...` |
| `created_at`, `updated_at` | `timestamps()` | nullable | Waktu dibuat dan diubah |

PostgreSQL tidak memiliki tipe *unsigned*, sehingga nilai negatif dicegah dengan validasi aplikasi.

### F.2 Tabel Pendukung

**`users`**

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `id()` | PK |
| `name` | `string` | Nama admin |
| `email` | `string`, unique | Untuk login |
| `password` | `string` | Hash |
| `role` | `string(20)`, default `admin` | Hak akses |
| `remember_token`, timestamps | bawaan Laravel | |

**`posts`** (dibaca di Beranda pada P1, dikelola admin pada P2)

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | `id()` | PK |
| `type` | `string(20)`, index | `news` atau `announcement` |
| `title` | `string(180)` | Judul |
| `slug` | `string(200)`, unique | URL artikel |
| `body` | `text` | Isi |
| `published_at` | `timestamp`, nullable | Kosong berarti belum terbit |
| timestamps | bawaan Laravel | |

Tabel bawaan Laravel (`sessions`, `cache`) tetap dimigrasikan. Program studi, fasilitas, dan visi-misi tidak memakai tabel.

### F.3 Data Contoh (Seeder)
Seluruh data bersifat fiktif. Jumlah minimal: **12 produk**, **3 berita**, dan **5 pengumuman**.

| Produk | Kategori | Harga (Rp) / satuan | Stok | Status | Unggulan |
|---|---|---|---|---|:---:|
| Selada Hidroponik | `budidaya_hortikultura` | 12.000 / pack | 40 | available | ✔ |
| Beras Organik 5 kg | `budidaya_hortikultura` | 85.000 / karung | 25 | available | |
| Ikan Nila Segar | `budidaya_hortikultura` | 35.000 / kg | 0 | out_of_stock | |
| Benih Cabai Bersertifikat | `perbenihan_pembibitan` | 25.000 / sachet | 100 | available | |
| Bibit Durian Okulasi | `perbenihan_pembibitan` | 45.000 / batang | 60 | available | ✔ |
| Kopi Robusta Bubuk 200 g | `pangan_olahan` | 38.000 / pack | 50 | available | ✔ |
| Keripik Nangka | `pangan_olahan` | 20.000 / pack | 0 | out_of_stock | ✔ |
| Roti Manis TEFA | `pangan_olahan` | 6.000 / buah | 0 | draft | |
| Pupuk Organik Padat | `saprotan` | 30.000 / karung | 80 | available | ✔ |
| Pakan Ikan Apung | `saprotan` | 14.000 / kg | 150 | available | |
| Uji Kesuburan Tanah | `jasa_alsintan` | 150.000 / sampel | 20 | available | ✔ |
| Sewa Traktor Roda Dua | `jasa_alsintan` | 250.000 / hari | 3 | available | |

Untuk `contact_wa`, pakai nomor milik pengembang (diambil dari `.env`) atau nomor contoh yang jelas bukan nomor asli. Jangan memakai nomor acak milik orang lain.

---

## G. Kriteria Selesai (Acceptance Criteria)

### G.1 Portal Publik
- [ ] **AC-01** Membuka `/` tanpa login menampilkan hero, sambutan, visi-misi, program studi, berita, pengumuman, fasilitas, dan footer.
- [ ] **AC-02** Beranda menampilkan 4–6 produk unggulan; tidak ada produk `draft`.
- [ ] **AC-03** Semua tombol CTA dan tautan navbar menuju halaman atau bagian yang benar.

### G.2 Katalog dan Detail
- [ ] **AC-04** Mencari `kopi` atau `KOPI` menampilkan "Kopi Robusta Bubuk 200 g".
- [ ] **AC-05** Memilih setiap kategori hanya menampilkan produk kategori tersebut.
- [ ] **AC-06** Filter `out_of_stock` hanya menampilkan produk habis; gabungan pencarian, kategori, dan status bekerja; paginasi mempertahankan filter.
- [ ] **AC-07** Pencarian tanpa hasil menampilkan *empty state* dan tombol reset.
- [ ] **AC-08** Halaman detail menampilkan seluruh data produk, dan tombol WhatsApp membuka nomor `contact_wa` dengan pesan berisi nama produk.
- [ ] **AC-09** URL detail produk `draft` menghasilkan 404.

### G.3 Admin
- [ ] **AC-10** Membuka `/admin` tanpa login dialihkan ke `/admin/login`.
- [ ] **AC-11** Login benar masuk ke dashboard; login salah menampilkan pesan galat; setelah logout, `/admin` tidak dapat diakses.
- [ ] **AC-12** Angka statistik dashboard sama dengan jumlah data di tabel.
- [ ] **AC-13** **Create:** produk baru berstatus `available` dengan gambar muncul di katalog publik.
- [ ] **AC-14** **Read:** daftar admin mendukung pencarian, filter, dan paginasi.
- [ ] **AC-15** **Update:** perubahan harga, stok, status, dan unggulan terlihat di halaman publik; stok 0 otomatis menjadi "Habis".
- [ ] **AC-16** **Delete:** "Batal" tidak menghapus data; "Hapus" menghilangkan produk dari admin dan publik.
- [ ] **AC-17** Input tidak valid (harga negatif, nomor WA salah, gambar lebih dari 2 MB) ditolak dengan pesan yang jelas.

### G.4 Tampilan, Deployment, dan Repositori
- [ ] **AC-18** Seluruh layar pada D.6 rapi di 360 px dan 1366 px tanpa *horizontal scroll*.
- [ ] **AC-19** Aplikasi berjalan di lokal (MySQL) dan online (Vercel + Supabase).
- [ ] **AC-20** Tautan online dapat dibuka tanpa login dari jendela *incognito*.
- [ ] **AC-21** Gambar yang diunggah di versi online tetap tampil setelah *redeploy*.
- [ ] **AC-22** Repositori tidak memuat `.env`, API key, atau password, termasuk di riwayat commit; `.env.example` berisi nama variabel tanpa nilai rahasia.
- [ ] **AC-23** Repositori memuat `docs/PRD.md`, `AGENTS.md`, `docs/prompt-desain.md`, prompt frontend di `docs/`, dan folder `design/`.
- [ ] **AC-24** Desain Stitch telah direvisi minimal 2 kali, dengan daftar revisi dan tangkapan layar tersimpan.
