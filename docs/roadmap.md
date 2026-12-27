# Roadmap Pengembangan — Portal Politani Lembah Banua

Roadmap ini disusun dari `docs/PRD.md`, `docs/AGENTS.md`, dan `design/DESIGN.md`. Setiap **tahap** dikembangkan di **branch tersendiri**, boleh memiliki **leaf branch**, dan baru di-merge ke `main` setelah **diverifikasi**.

| Atribut | Keterangan |
|---|---|
| Proyek | Proyek 16: Portal Institusi Politeknik Pertanian (modul khusus: Produk Unit Usaha Kampus / TEFA) |
| Stack | Laravel 13 (PHP 8.3+), Blade, Tailwind CSS 4, Alpine.js, MySQL (lokal), PostgreSQL Supabase (produksi), Vercel |
| Tenggat | **29 Desember 2026** (Edlink) |
| Prioritas | **P1** wajib sebelum demo · **P2** opsional, hanya setelah seluruh P1 lulus |

---

## 0. Progres Terkini (diperbarui 27 Des 2026)

| Tahap | Status | Catatan |
|---|---|---|
| 0 Fondasi UI | **Selesai**, di `main`, tag `v0.0-fondasi-ui` | Tema Tailwind, layout, `x-button/badge/input/navbar/footer`, `/uji-komponen` (hanya `local`) |
| 1 Data | **Selesai**, di `main`, tag `v0.1-data` | `docs/DATABASE.md`, MySQL, 3 Enum, migration `users`/`produk`/`publikasi`, model `Product`/`Post`, factory, seeder (12 produk, 3 berita, 5 pengumuman, admin), `config/portal.php` |
| 2 Beranda | **Selesai**, di `main`, tag `v0.2-beranda` | `HomeController`, hero, sambutan (`#profil`), visi-misi, 6 prodi, 6 produk unggulan, 3 berita + 5 pengumuman, 5 fasilitas; teruji visual 360/1366 px + `scroll-mt-20` |
| 3 Katalog & Detail | **Selesai**, di `main`, tag `v0.3-katalog-detail` | `ProductController@index` (`/produk`, `whereLike`, filter kategori & status, paginasi 9/halaman `withQueryString()`, *empty state* + reset), `show` (`/produk/{product:slug}`, tombol WA dinamis, `draft` → 404) |
| 4 Auth Admin | **Selesai**, di `main`, tag `v0.4-auth-admin` | `Admin\AuthController`, `throttle:5,1`, pesan galat generik, middleware `admin` (403), layout admin responsif, `/admin/login` |
| 5 Dashboard & CRUD Produk | **Selesai**, di `main`, tag `v0.5-crud-produk` | `Admin\DashboardController` (4 kartu statistik), `Admin\ProductController` (index 10/halaman tabel→kartu, create/edit/destroy), `StoreProductRequest` (WA normalisasi, `min:0`, `max:2048`), pratinjau & modal hapus Alpine.js |
| 6 QA Responsif & Aksesibilitas | **Selesai**, di `main`, tag `v0.6-qa-responsif` | Audit browser 7 halaman publik (360/1366 px) tanpa *horizontal scroll*, `lang/id/pagination.php`, `errors/404.blade.php`, cek riwayat `.env` bersih |
| 7 Deploy Vercel + Supabase | **Selesai**, di `main`, tag `v0.7-deploy-vercel` | Vercel (`vercel-php@0.9.0`, PHP 8.5, Node 22.x, `fluid: false`, SSO off) + Supabase PostgreSQL Session Pooler (5432, RLS aktif di 10 tabel `public`) + Storage S3 bucket publik `produk`; AC-19–AC-22 lulus |
| 8 Dokumen & Demo | **Selesai**, di `main`, tag `v0.8-dokumen-demo` | `README.md`, `docs/revisi-desain.md` + 6 tangkapan layar (`design/screenshots/`), `docs/prompt-frontend.md`, `docs/bahan-demo.md`, PRD AC-01–AC-24 tercentang |
| 9 Berita (P2) | **Selesai**, di `main`, tag `v0.9-berita-p2` | `PostController` (`/berita`, `/berita/{slug}`), `Admin\PostController` (CRUD `posts` + `StorePostRequest` + tabel→kartu mobile + modal hapus Alpine.js), seeder berita fiktif kelulusan D3 & PMB |

Ringkasan leaf Tahap 1 (selesai):

- [x] `docs/1.0-database-md` — `docs/DATABASE.md` (kamus data, relasi, aturan penamaan)
- [x] `chore/1.1-tinggalkan-sqlite` — default MySQL, test memakai DB `politani_portal_test`, CI pakai service MySQL
- [x] `feat/1.2-enum-migration` — 3 PHP Enum, migration `users` (PK `id_pengguna`), `produk`, `publikasi`
- [x] `feat/1.3-model-factory` — model `Product`, `Post`, factory, slug unik, normalisasi WA, aturan stok 0
- [x] `feat/1.4-seeder-config` — seeder (12 produk, 3 berita, 5 pengumuman, admin), `config/portal.php`, footer dari config

Catatan perubahan rencana: aturan penamaan basis data (`produk`, `publikasi`, FK = nama PK) dan penghapusan SQLite ditambahkan; lihat `docs/DATABASE.md`. Serah terima untuk agen lanjutan (Tahap 7 Deployment) ada di `docs/HANDOFF.md`.

---

## 1. Status Saat Ini (kondisi awal sebelum pengerjaan)

| Aspek | Kondisi |
|---|---|
| Git | Hanya branch `main` (3 commit: initial, design system, init Laravel) |
| Laravel | 13.17, `league/flysystem-aws-s3-v3` sudah terpasang |
| Frontend | Tailwind 4 (`@tailwindcss/vite`) dan Alpine.js sudah ada di `package.json`; `app.css`/`app.js` masih bawaan |
| Kode aplikasi | Masih kosong: hanya `User`, `welcome.blade.php`, migration bawaan. Belum ada `products`, `posts`, controller, middleware, enum, seeder, `config/portal.php` |
| Desain | `design/screens/*` (8 layar × desktop & mobile), `design/components/*`, `design/design-system-tokens.json`, logo di `uploads/` |
| Deployment | Belum ada `vercel.json` / `api/index.php` |
| Tooling QA | `phpunit.xml`, `phpstan.neon`, `pint.json`, `.github/workflows/tests.yml` sudah tersedia |

---

## 2. Strategi Branching & Alur Merge

```mermaid
gitGraph
   commit id: "main (awal)"
   branch stage/00-fondasi-ui
   checkout stage/00-fondasi-ui
   branch feat/0.1-tailwind-tokens
   commit id: "tokens + font"
   checkout stage/00-fondasi-ui
   merge feat/0.1-tailwind-tokens
   branch feat/0.2-layout-komponen
   commit id: "layout + komponen"
   checkout stage/00-fondasi-ui
   merge feat/0.2-layout-komponen
   checkout main
   merge stage/00-fondasi-ui tag: "verified"
   branch stage/01-data
   commit id: "dst..."
```

| Level | Pola nama | Dibuat dari | Di-merge ke | Syarat merge |
|---|---|---|---|---|
| Tahap | `stage/NN-nama` | `main` terbaru | `main` (`--no-ff`) | Semua leaf selesai + **gerbang tahap** lulus + AC tahap tercentang |
| Leaf | `feat/N.x-nama`, `fix/…`, `chore/…`, `docs/…` | branch tahap | branch tahap (`--no-ff`) | **Gerbang leaf** lulus + perubahan dapat dijelaskan |

### Perintah standar (merge lokal)

```powershell
# Memulai tahap
git switch main
git switch -c stage/01-data

# Memulai leaf
git switch -c feat/1.1-enum-migration          # dari branch tahap
# ... kerjakan, uji, commit ...

# Leaf selesai -> gabung ke branch tahap
git switch stage/01-data
git merge --no-ff feat/1.1-enum-migration
git branch -d feat/1.1-enum-migration

# Tahap lulus verifikasi -> gabung ke main
git switch main
git merge --no-ff stage/01-data -m "merge: stage 01 data (verified)"
git tag v0.1-data
```

### Aturan

* Commit kecil berprefiks `feat:`, `fix:`, `docs:`, `chore:` (sesuai riwayat repositori).
* Branch tahap berikutnya selalu dibuat dari `main` yang sudah memuat tahap sebelumnya.
* Jika `main` berubah saat tahap berjalan (mis. hotfix), jalankan `git merge main` di branch tahap sebelum verifikasi akhir.
* `.env`, API key, dan password **tidak pernah** di-commit (AGENTS §5).
* Branch tahap yang sudah di-merge boleh dihapus; tag tetap disimpan sebagai penanda.

---

## 3. Gerbang Verifikasi (Definition of Done)

**Gerbang leaf** — wajib sebelum merge ke branch tahap:

- [ ] `php artisan test` hijau
- [ ] `vendor/bin/pint --test` bersih
- [ ] Perubahan dapat dijelaskan: file apa, alur **Route → Controller → Model → Blade**, dan alasannya (AGENTS §1)
- [ ] Komentar Bahasa Indonesia pada logika bisnis penting

**Gerbang tahap** — tambahan sebelum merge ke `main`:

- [ ] `vendor/bin/phpstan analyse` bersih
- [ ] `npm run build` sukses
- [ ] Cek manual pada **360 px** dan **1366 px** (tanpa *horizontal scroll*)
- [ ] Tidak ada rahasia pada diff (`git diff main --stat`, periksa `.env`/kunci)
- [ ] Seluruh AC milik tahap tercentang di PRD §G
- [ ] Tetap sesuai batasan arsitektur: **MVC standar**, tanpa Repository/Service Layer/Livewire/Filament

> [!NOTE]
> Merge dilakukan lokal, sehingga CI `tests.yml` tidak otomatis menjadi gerbang. Jalankan perintah di atas secara manual sebelum merge ke `main`.

---

## 4. Ringkasan Tahap

| # | Branch tahap | Prioritas | Cakupan | Acceptance Criteria |
|---|---|:---:|---|---|
| 0 | `stage/00-fondasi-ui` | P1 | Tema Tailwind dari design tokens, font, layout, komponen Blade umum | — |
| 1 | `stage/01-data` | P1 | Enum, migration, model, factory, seeder, `config/portal.php` | prasyarat AC-02, AC-12 |
| 2 | `stage/02-beranda` | P1 | Halaman `/` lengkap | AC-01, 02, 03 |
| 3 | `stage/03-katalog-detail` | P1 | `/produk`, `/produk/{slug}`, tombol WhatsApp | AC-04 – AC-09 |
| 4 | `stage/04-auth-admin` | P1 | Login/logout, middleware `admin`, rate limit, layout admin | AC-10, 11 |
| 5 | `stage/05-crud-produk` | P1 | Dashboard + CRUD produk + unggah gambar | AC-12 – AC-17 |
| 6 | `stage/06-qa-responsif` | P1 | Audit 360/1366 px, aksesibilitas, tabel→kartu, regresi | AC-18 |
| 7 | `stage/07-deploy-vercel` | P1 | Vercel + Supabase (DB & Storage), trusted proxies | AC-19 – AC-22 |
| 8 | `stage/08-dokumen-demo` | P1 | README, `.env.example`, revisi desain, bahan demo | AC-23, 24 |
| 9 | `stage/09-berita-p2` | **P2** | Berita publik + CRUD `posts` admin | opsional |

---

## 5. Detail Tahap

### Tahap 0 — Fondasi UI · `stage/00-fondasi-ui`

**Tujuan:** menyiapkan tema dan kerangka tampilan yang konsisten dengan `design/DESIGN.md`.

| Leaf | Isi |
|---|---|
| `feat/0.1-tailwind-tokens` | `resources/css/app.css` dengan `@theme`: warna (primary `#1B4332`, secondary `#2D6A4F`, accent `#D97706`, background `#F8FAF8`, badge status), radius, spacing; font **Ubuntu**, **Plus Jakarta Sans**, **Ubuntu Sans Mono**; salin logo dari `uploads/` ke `public/images/` |
| `feat/0.2-layout-komponen` | `layouts/app.blade.php`; komponen `x-button`, `x-badge` (tersedia/habis/draft), `x-input`, `x-navbar` (hamburger Alpine.js), `x-footer`; acuan `design/components/*.html` |

**Verifikasi:** `npm run build`; halaman uji menampilkan palet, tipografi, dan komponen sesuai desain pada 360 px & 1366 px.
**Catatan demo:** apa itu `@theme` Tailwind 4, bagaimana komponen Blade (`x-…`) dipanggil dan menerima props.

### Tahap 1 — Data · `stage/01-data`

**Tujuan:** lapisan data dan aturan bisnis inti (PRD §F, AGENTS §4).

| Leaf | Isi |
|---|---|
| `docs/1.0-database-md` ✅ | `docs/DATABASE.md`: kamus data, relasi, aturan penamaan Indonesia (`users` tetap bawaan Laravel dengan PK `id_pengguna`) |
| `chore/1.1-tinggalkan-sqlite` ✅ | Default MySQL, test di DB `politani_portal_test`, CI dengan service MySQL |
| `feat/1.2-enum-migration` ✅ | PHP Enum `ProductCategory`, `ProductStatus`, `PostType`; migration `users` (PK `id_pengguna`), `produk`, `publikasi` (FK `id_pengguna`, `nullOnDelete`) — tanpa ENUM database |
| `feat/1.3-model-factory` | `Product` (`$table='produk'`, scope draft/unggulan/pencarian `whereLike`, slug unik berakhiran angka & tetap saat edit, normalisasi `kontak_wa` 0→62, stok 0 → `out_of_stock`), `Post` (`publikasi`), relasi ke `User`, factory |
| `feat/1.4-seeder-config` | Seeder 12 produk, 3 berita, 5 pengumuman (`id_pengguna` = admin); admin dari `ADMIN_EMAIL`/`ADMIN_PASSWORD`; `config/portal.php` (hero, sambutan, visi-misi, 6 prodi, fasilitas, footer); footer membaca config; perbarui `.env.example` |

**Verifikasi:** `php artisan migrate:fresh --seed` di MySQL berhasil; unit test slug, normalisasi WA, aturan stok.
**Catatan demo:** mengapa tidak memakai ENUM database; cara slug unik dibuat; mengapa data institusi di `config/portal.php`.

### Tahap 2 — Beranda · `stage/02-beranda`

| Leaf | Isi |
|---|---|
| `feat/2.1-hero-sambutan-visimisi` | `HomeController@index`, `x-home.hero`, `x-home.sambutan`, `x-home.visi-misi` |
| `feat/2.2-prodi-fasilitas` | `x-home.program-studi` (6 prodi), `x-home.fasilitas` |
| `feat/2.3-produk-unggulan` | `x-product-card`; maks 6 produk `is_featured`, bukan `draft`, urut `updated_at` terbaru; badge "Habis"; tombol "Lihat Semua Produk" |
| `feat/2.4-berita-pengumuman` | `x-home.berita` (3 berita + 5 pengumuman terbaru) |

**Verifikasi:** AC-01, 02, 03; feature test memastikan produk `draft` tidak muncul di beranda.
**Catatan demo:** alur `GET /` → `HomeController` → `Product` scope + `config('portal')` → Blade.

### Tahap 3 — Katalog & Detail Produk · `stage/03-katalog-detail`

| Leaf | Isi |
|---|---|
| `feat/3.1-katalog-pencarian-filter` | `ProductController@index`; pencarian `q`, filter `category` & `status`; 9 produk/halaman; `withQueryString()` |
| `feat/3.2-empty-state-reset` | *Empty state* "Produk tidak ditemukan" dan tombol "Reset filter"; grid 1 kolom (360 px) / 3 kolom (1366 px) |
| `feat/3.3-detail-whatsapp` | `ProductController@show` (`{product:slug}`); tombol "Pesan via WhatsApp" / "Tanya Ketersediaan via WhatsApp"; `draft` → 404 |

**Verifikasi:** AC-04 – AC-09 sebagai feature test (`kopi` vs `KOPI`, kombinasi filter, paginasi mempertahankan query, 404 untuk draft).
**Catatan demo:** `whereLike` vs `LIKE` di MySQL/PostgreSQL; route model binding dengan slug; format pesan `wa.me`.

### Tahap 4 — Autentikasi Admin · `stage/04-auth-admin`

| Leaf | Isi |
|---|---|
| `feat/4.1-login-logout` | `Admin\AuthController` (`create`, `store`, `destroy`); *rate limiting* 5 percobaan/menit; pesan "Email atau password salah"; regenerasi session |
| `feat/4.2-middleware-admin` | Middleware `admin` (403 bila `role !== 'admin'`); grup route `/admin` dengan `auth` + `admin` |
| `feat/4.3-layout-admin` | Layout admin, navigasi, notifikasi flash, halaman login sesuai desain |

**Verifikasi:** AC-10, 11; test redirect tanpa login, login salah, *throttle*, 403 untuk non-admin, logout.
**Catatan demo:** perbedaan `auth` vs `admin`; CSRF; mengapa pesan galat dibuat generik.

### Tahap 5 — Dashboard & CRUD Produk · `stage/05-crud-produk`

| Leaf | Isi |
|---|---|
| `feat/5.1-dashboard-statistik` | `Admin\DashboardController`; kartu total, tersedia, habis, draft; pintasan Tambah/Kelola/Lihat Portal |
| `feat/5.2-produk-index` | Daftar produk: cari, filter kategori & status (termasuk draft), 10/halaman; tabel di desktop → **kartu** di 360 px |
| `feat/5.3-produk-create-upload` | Form tambah, `StoreProductRequest`, unggah gambar (jpg/png/webp, `max:2048`), pratinjau Alpine.js, `price`/`stock` `min:0`, regex WA |
| `feat/5.4-produk-update` | Form ubah, toggle `is_featured`, slug tidak berubah, hapus gambar lama bila diganti |
| `feat/5.5-produk-delete-modal` | Modal konfirmasi Alpine.js menyebut nama produk; hapus berkas gambar |

**Verifikasi:** AC-12 – AC-17 sebagai feature test (`Storage::fake`; input tidak valid: harga negatif, WA salah, gambar > 2 MB); cek manual alur Create → publik → Update → Delete.
**Catatan demo:** disk `public` (lokal) vs `s3` (produksi); alasan batas 2 MB; aturan stok 0; mengapa gambar lama dihapus.

### Tahap 6 — QA Responsif & Aksesibilitas · `stage/06-qa-responsif`

| Leaf | Isi |
|---|---|
| `chore/6.1-audit-responsif` | Periksa 8 layar PRD §D.6 pada 360 px & 1366 px, perbaiki *horizontal scroll* |
| `chore/6.2-aksesibilitas` | `alt` gambar, label input, fokus keyboard, target sentuh ≥ 44 × 44 px, kontras WCAG AA |
| `chore/6.3-test-regresi` | Lengkapi feature test lintas fitur; `phpstan` dan `pint` bersih |

**Verifikasi:** AC-18; seluruh test hijau.

### Tahap 7 — Deployment Vercel + Supabase · `stage/07-deploy-vercel`

| Leaf | Isi |
|---|---|
| `chore/7.1-config-produksi` | `config/filesystems.php` bergantung `.env`; *trusted proxies*; `LOG_CHANNEL=stderr`, `SESSION_DRIVER=database`, `CACHE_STORE=database`, `VIEW_COMPILED_PATH=/tmp` |
| `chore/7.2-vercel-php` | `vercel.json`, `api/index.php` (runtime `vercel-php`), variabel lingkungan |
| `chore/7.3-supabase-db-storage` | Koneksi **session pooler (5432)**; `php artisan migrate --seed` dari lokal ke Supabase; bucket Supabase Storage (S3-compatible) |
| `chore/7.4-smoke-test-online` | Uji penuh di *incognito*: publik, login, CRUD, unggah gambar, *redeploy* |

**Verifikasi:** AC-19 – AC-22 (gambar tetap tampil setelah *redeploy*; riwayat commit bebas rahasia).
**Catatan demo:** mengapa filesystem Vercel *read-only*; peran session pooler; cara `.env` produksi diatur tanpa masuk repositori.

> [!WARNING]
> Sebelum tahap ini, periksa riwayat commit (`git log -p -- .env`) dan pastikan `.env` ada di `.gitignore`.

### Tahap 8 — Dokumen & Persiapan Demo · `stage/08-dokumen-demo`

| Leaf | Isi |
|---|---|
| `docs/8.1-readme-env` | `README.md` (cara menjalankan lokal), `.env.example` lengkap tanpa nilai rahasia |
| `docs/8.2-revisi-desain` | Daftar ≥ 2 revisi desain Stitch + tangkapan layar |
| `docs/8.3-bahan-demo` | Skrip alur demo dan daftar potensi pertanyaan penguji per modul |

**Verifikasi:** AC-23, AC-24; repositori memuat `docs/PRD.md`, `docs/AGENTS.md`, `docs/prompt-desain.md`, `docs/roadmap.md`, dan `design/`.

### Tahap 9 — Berita & Pengumuman · `stage/09-berita-p2` (P2, opsional)

> [!IMPORTANT]
> Dimulai **hanya jika** Tahap 0–8 sudah ter-merge ke `main`.

| Leaf | Isi |
|---|---|
| `feat/9.1-berita-publik` | `PostController` (`/berita`, `/berita/{post:slug}`), paginasi |
| `feat/9.2-crud-posts-admin` | `Route::resource('posts', Admin\PostController::class)` dalam grup admin |

---

## 6. Jadwal Usulan

| Tanggal | Target |
|---|---|
| 26 Des 2026 | Tahap 0, 1, 2 |
| 27 Des 2026 | Tahap 3, 4, 5 |
| 28 Des 2026 | Tahap 6, 7 |
| 29 Des 2026 | Tahap 8, pemeriksaan akhir, pengumpulan Edlink (Tahap 9 hanya bila ada sisa waktu) |

---

## 7. Risiko & Mitigasi

| Risiko | Mitigasi |
|---|---|
| Tenggat sangat ketat (±3 hari) | P2 ditunda; tiap tahap kecil dan dapat di-merge mandiri |
| `vercel-php` / koneksi pooler bermasalah | Uji deploy kerangka secepat mungkin begitu Tahap 4 selesai bila ada waktu |
| Unggahan gagal di produksi | Disk S3 via `.env`; test `Storage::fake`; smoke test online |
| Kode tidak bisa dijelaskan saat demo | MVC standar, leaf kecil, catatan demo per tahap |
| Rahasia bocor | `.env` di `.gitignore`; periksa diff sebelum merge; audit riwayat sebelum Tahap 7 |
| Konflik antar-branch | Satu tahap aktif pada satu waktu; `main` selalu menjadi dasar tahap baru |

---

## 8. Matriks Keterlacakan AC → Tahap

| AC | Tahap | AC | Tahap |
|---|:---:|---|:---:|
| AC-01, 02, 03 | 2 | AC-13 – AC-17 | 5 |
| AC-04 – AC-09 | 3 | AC-18 | 6 |
| AC-10, 11 | 4 | AC-19 – AC-22 | 7 |
| AC-12 | 1, 5 | AC-23, AC-24 | 8 |
