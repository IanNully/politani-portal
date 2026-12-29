# HANDOFF — Catatan Serah Terima untuk Agen Deployment (Tahap 7)

Diperbarui 27 Des 2026. Baca berkas ini **sebelum** mengubah konfigurasi, lalu rujuk `docs/AGENTS.md`, `docs/PRD.md`, `docs/DATABASE.md`, dan `docs/roadmap.md`. Bila ada pertentangan: **AGENTS.md > DATABASE.md > PRD.md**.

## 1. Posisi Pengerjaan

Seluruh fitur inti **P1 (Tahap 0–6)** sudah selesai, lolos verifikasi, dan berada di branch **`main`**:

| Tag | Cakupan |
|---|---|
| `v0.0-fondasi-ui` | Token Tailwind 4, layout, komponen `x-button/badge/input/navbar/footer` |
| `v0.1-data` | `DATABASE.md`, MySQL, 3 Enum, migration, model `Product`/`Post`, factory, seeder, `config/portal.php` |
| `v0.2-beranda` | `HomeController`, seluruh seksi Beranda (`#profil`, `#visi-misi`, `#program-studi`, `#produk-unggulan`, `#berita`, `#fasilitas`), `x-product-card` |
| `v0.3-katalog-detail` | `ProductController` (`/produk`, `/produk/{product:slug}`), filter/pencarian `whereLike`, paginasi 9/hal, WA dinamis, `draft` → 404 |
| `v0.4-auth-admin` | `Admin\AuthController`, `throttle:5,1`, middleware `admin` (403), layout admin, `/admin/login` |
| `v0.5-crud-produk` | `Admin\DashboardController`, `Admin\ProductController`, `StoreProductRequest`, upload gambar, tabel→kartu mobile, modal hapus Alpine.js |
| `v0.6-qa-responsif` | Audit browser 7 halaman publik (360/1366 px), `lang/id/pagination.php`, `errors/404.blade.php`, cek riwayat `.env` bersih |

- **Status tes terakhir di `main` (`4e2b671`):** `php artisan test` **41 passed (199 assertions)** · `phpstan analyse --memory-limit=1G` **38/38 file, 0 error** · `pint --test` **passed** · `npm run build` **sukses (589 ms)**.
- **Pekerjaan berikutnya: Tahap 7 — Deployment Vercel + Supabase** di branch **`stage/07-deploy-vercel`**.
- Tenggat pengumpulan: **29 Desember 2026** (Edlink). Setelah Tahap 7 selesai → merge ke `main` + tag `v0.7-deploy-vercel`, lalu lanjut Tahap 8 (Dokumen & Demo).

## 2. Aturan Kerja & Keamanan (WAJIB)

1. **Branching:** `main` ← `stage/07-deploy-vercel` ← leaf `chore/7.x-nama`. Merge **lokal** (`git merge --no-ff`), hapus leaf setelah merge, tag `v0.7-deploy-vercel` saat masuk `main`.
2. **Jangan pernah** membaca, menampilkan, meminta, atau meng-commit isi `.env`, `APP_KEY`, `AWS_SECRET_ACCESS_KEY`, password Supabase, atau `ADMIN_PASSWORD`. Minta pengguna mengisinya langsung di dashboard Vercel / terminal lokal.
3. **Catatan Git:** `.env` sudah ada di `.gitignore` dan `git log --oneline -- .env` bersih.
4. **Bahasa:** Balas ringkas dalam Bahasa Indonesia.

## 3. Kondisi Aplikasi yang Relevan untuk Produksi

| Komponen | Status Saat Ini |
|---|---|
| `bootstrap/app.php` | Sudah mengaktifkan `$middleware->trustProxies(at: '*')` dan alias middleware `'admin' => EnsureUserIsAdmin::class` |
| `config/filesystems.php` | Perlu dipastikan `default` bergantung pada `FILESYSTEM_DISK` (`.env`: `public` lokal, `s3` produksi) dan opsi Supabase S3 (`endpoint`, `url`, `use_path_style_endpoint`) lengkap |
| Upload gambar | `Admin\ProductController` memakai `Storage::delete()` dan `$request->file('gambar')->store('produk')` tanpa hardcode disk — mengikuti `FILESYSTEM_DISK` di `.env` |
| Batas unggah | Validasi `gambar` sudah `max:2048` (2 MB, aman di bawah limit Vercel ~4,5 MB), format `jpg,jpeg,png,webp` |
| `config/portal.php` | Seluruh panggilan `env()` seeder sudah dipindah ke `config('portal.seeder.*')` agar aman saat `config:cache` |
| Database | Migration bebas `ENUM` DB; pencarian memakai `whereLike()` agar *case-insensitive* di MySQL maupun PostgreSQL |
| Asset frontend | Hasil build di `public/build/` (Vite 7 + Tailwind 4 + Alpine.js) |
| Belum ada | `vercel.json` dan `api/index.php` (dibuat pada leaf `chore/7.2-vercel-php`) |

## 4. Rencana Eksekusi Tahap 7 (`stage/07-deploy-vercel`)

| Leaf | Tugas |
|---|---|
| `chore/7.1-config-produksi` | Periksa/sesuaikan `config/filesystems.php` untuk disk `s3` Supabase (`AWS_ENDPOINT`, `AWS_URL`, `AWS_USE_PATH_STYLE_ENDPOINT`), pastikan `SESSION_DRIVER=database`, `CACHE_STORE=database`, `LOG_CHANNEL=stderr`, `VIEW_COMPILED_PATH=/tmp` terdokumentasi di `.env.example` |
| `chore/7.2-vercel-php` | Buat `api/index.php` (entry point Vercel PHP meneruskan ke `public/index.php` dan memastikan folder `/tmp` tersedia untuk cache/views bila perlu) dan `vercel.json` (runtime komunitas `vercel-php`, routing aset statis `/build/*`, `/images/*` ke `public/`, sisanya ke `/api/index.php`, env produksi non-rahasia) |
| `chore/7.3-supabase-db-storage` | Pandu pengguna membuat proyek Supabase + bucket Storage publik (S3-compatible) + mengisi env var di Vercel. Jalankan `php artisan migrate --seed` **dari lokal** ke PostgreSQL Supabase **session pooler (port 5432, IPv4)** |
| `chore/7.4-smoke-test-online` | Uji end-to-end di jendela *incognito* (AC-19 – AC-22): Beranda, Katalog (`kopi`/`KOPI`), Detail + WA, `draft` → 404, Login Admin, Create/Update/Delete produk + upload gambar, **redeploy**, pastikan gambar tetap tampil |

## 5. Daftar Env Var Produksi untuk Vercel (Nilai Diisi Pengguna di Dashboard)

- `APP_NAME="Politani Lembah Banua"`
- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_KEY=` *(generate lokal dengan `php artisan key:generate --show`)*
- `APP_URL=https://<domain-vercel-anda>`
- `APP_LOCALE=id`
- `LOG_CHANNEL=stderr`
- `VIEW_COMPILED_PATH=/tmp`
- `APP_CONFIG_CACHE=/tmp/config.php`
- `APP_EVENTS_CACHE=/tmp/events.php`
- `APP_PACKAGES_CACHE=/tmp/packages.php`
- `APP_ROUTES_CACHE=/tmp/routes.php`
- `APP_SERVICES_CACHE=/tmp/services.php`
- `SESSION_DRIVER=database`
- `CACHE_STORE=database`
- `QUEUE_CONNECTION=sync`
- `DB_CONNECTION=pgsql`
- `DB_HOST=aws-0-<REGION>.pooler.supabase.com` *(session pooler, IPv4)*
- `DB_PORT=5432`
- `DB_DATABASE=postgres`
- `DB_USERNAME=postgres.<PROJECT_REF>`
- `DB_PASSWORD=`
- `FILESYSTEM_DISK=s3`
- `AWS_ACCESS_KEY_ID=`
- `AWS_SECRET_ACCESS_KEY=`
- `AWS_DEFAULT_REGION=<REGION>`
- `AWS_BUCKET=<NAMA_BUCKET>`
- `AWS_ENDPOINT=https://<PROJECT_REF>.supabase.co/storage/v1/s3`
- `AWS_URL=https://<PROJECT_REF>.supabase.co/storage/v1/object/public/<NAMA_BUCKET>`
- `AWS_USE_PATH_STYLE_ENDPOINT=true`
- `ADMIN_EMAIL=`
- `ADMIN_PASSWORD=`
- `CONTACT_WA=`

## 6. Jebakan Lingkungan Windows & Catatan Uji

- `vendor\bin\phpstan` wajib `--memory-limit=1G`.
- `pint` terkadang melaporkan `line_ending` karena `core.autocrlf` Windows — jangan commit perubahan CRLF saja (`git checkout -- <berkas>`).
- Saat berganti branch, bila Git menolak karena diff CRLF saja, periksa dengan `git diff --ignore-cr-at-eol --stat` lalu bersihkan dengan `git checkout -- <berkas>`.
- Chrome remote debugging tersedia di `127.0.0.1:9222` (jika dijalankan pengguna) untuk verifikasi visual via subagen `browser`.
- **Hal yang belum diuji (wajib dicek di Tahap 7):**
  - Migrasi dan query *boolean*/`whereLike` di **PostgreSQL Supabase** asli.
  - Upload/hapus gambar di **Supabase Storage (S3)**.
  - Tampilan halaman terautentikasi admin (`/admin`, `/admin/products`, form, modal hapus) di browser asli pada 360 px dan 1366 px.
  - Pastikan `storage/` lokal tidak lagi dipakai di produksi (filesystem Vercel *read-only*).
- Catatan minor non-blokir: `composer.json` sudah memiliki `league/flysystem-aws-s3-v3`; `uploads/` di akar proyek masih berisi logo asli (salinan aktif di `public/images/`).
