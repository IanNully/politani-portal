# HANDOFF — Catatan Serah Terima untuk Agen Lanjutan

Dibuat 27 Des 2026. Baca berkas ini **sebelum** menulis kode, lalu baca `docs/AGENTS.md`, `docs/PRD.md`, `docs/DATABASE.md`, `docs/roadmap.md`, `design/DESIGN.md`. Bila ada pertentangan: **AGENTS.md > DATABASE.md > PRD.md** (DATABASE.md menggantikan nama kolom/tabel Inggris di PRD).

## 1. Posisi Pengerjaan

- Tahap 0 selesai, ada di `main` (tag `v0.0-fondasi-ui`).
- Tahap 1 berjalan di branch **`stage/01-data`** (belum di-merge ke `main`). Leaf 1.0, 1.1, 1.2 selesai dan sudah di-merge ke branch tahap.
- **Pekerjaan berikutnya: leaf `feat/1.3-model-factory`**, lalu `feat/1.4-seeder-config`. Detail ada di `docs/roadmap.md` §0 dan §5 (Tahap 1).
- Setelah 1.4 selesai dan diverifikasi → merge `stage/01-data` ke `main` (`--no-ff`) + tag `v0.1-data`, lalu Tahap 2 (Beranda).

## 2. Aturan Kerja yang Disepakati dengan Pengguna

1. **Branching:** `main` ← `stage/NN-nama` ← leaf `feat|fix|chore|docs/N.x-nama`. Merge **lokal** (`git merge --no-ff`), bukan Pull Request. Hapus leaf setelah merge. Tag tiap tahap yang masuk `main`.
2. **Satu leaf, satu langkah.** Jangan generate fitur besar sekaligus (AGENTS §1). Setelah tiap leaf, jelaskan ke pengguna: file apa, alur Route → Controller → Model → Blade, dan alasannya. Sertakan 1–2 pertanyaan yang mungkin diajukan penguji.
3. **MVC standar Laravel saja.** Tanpa Repository, Service Layer, Action, DTO, Livewire, Filament. Komentar Bahasa Indonesia pada logika bisnis penting.
4. **Gerbang leaf:** `php artisan test` hijau · `vendor\bin\pint` · penjelasan. **Gerbang tahap:** + `vendor\bin\phpstan analyse --memory-limit=1G` · `npm run build` · cek 360 px & 1366 px · tidak ada rahasia di diff.
5. Pengguna menggunakan bahasa Indonesia; balas ringkas dalam Bahasa Indonesia.
6. Jangan commit `.env`, kunci, atau password. `.env.example` boleh di-commit (sudah dihapus dari `.gitignore`) dengan nilai rahasia kosong.

## 3. Keputusan Teknis Penting

| Topik | Keputusan |
|---|---|
| Database | **Tanpa SQLite.** Lokal: MySQL (`politani_portal`; test: `politani_portal_test`, root tanpa password dari `.env`). Produksi: PostgreSQL Supabase |
| Penamaan | Tabel/atribut Bahasa Indonesia: `produk`, `publikasi`. PK `id_<entitas>`; FK bernama **sama persis** dengan PK yang diacu (`produk.id_pengguna` → `users.id_pengguna`) |
| Pengecualian | Tabel yang terhubung ke bagian bawaan Laravel tetap Inggris: `users` (kolom `name`, `email`, `password`, `role`, `remember_token`, `created_at`, `updated_at`; hanya PK diubah jadi `id_pengguna`), `sessions`, `cache`, `jobs`, dst. |
| Timestamps | Model `produk`/`publikasi` memakai `dibuat_pada` / `diperbarui_pada` → wajib `const CREATED_AT = 'dibuat_pada'; const UPDATED_AT = 'diperbarui_pada';` di model |
| Nilai tersimpan | Tetap seperti PRD: status `available` / `out_of_stock` / `draft`; jenis `news` / `announcement`; 5 kategori snake_case |
| Nama kelas | Model tetap `Product` dan `Post` (`$table = 'produk'`, `'publikasi'`, `$primaryKey` disesuaikan). Route/controller sesuai PRD (`products.index`, `ProductController`) |
| Enum | `app/Enums/ProductCategory`, `ProductStatus`, `PostType` (punya `label()` dan `values()`) |
| Relasi | `produk.id_pengguna` dan `publikasi.id_pengguna` nullable, `nullOnDelete`, diisi otomatis `Auth::id()` (bukan dari form) |
| Nama field form/validasi | Gunakan nama kolom baru (`nama`, `harga`, `stok`, `kontak_wa`, …), bukan nama Inggris di PRD §D.3. Lihat pemetaan di DATABASE.md §5 |
| Data statis | Hero, sambutan, visi-misi, prodi, fasilitas, footer di `config/portal.php` (belum dibuat) |

## 4. Kondisi Kode Saat Ini

- `resources/css/app.css`: seluruh design token (warna, font, ukuran teks `text-body-md` dst., radius, spasi `gutter-*`, durasi `duration-state-change`).
- `resources/views/components/`: `layouts/app` (`<x-layouts.app title="...">`), `button` (`variant`: primary/secondary/accent/whatsapp/danger, `href`), `badge` (`status`: available/out_of_stock/draft/featured), `input` (`name`, `label`, `hint`, `icon`), `navbar`, `footer` (isi footer masih **statis**, pindahkan ke config di leaf 1.4).
- Rute: `/` masih menampilkan `welcome` (diganti di Tahap 2); `/uji-komponen` hanya di environment `local`.
- Migration + Enum selesai; **belum ada** model `Product`/`Post`, factory, seeder, controller, middleware `admin`.
- `User` sudah punya `role` dan `isAdmin()` serta `$primaryKey = 'id_pengguna'`.
- `database/seeders/DatabaseSeeder.php` masih kosong.
- Test: `KomponenUiTest` (komponen), `SkemaDatabaseTest` (skema + FK + enum). Semua hijau (9 test).

## 5. Jebakan di Lingkungan Windows Ini

- **Sandbox** tidak bisa menulis ke `.git` (membuat branch bertingkat seperti `feat/x` atau commit) dan membaca `vendor/`. Jika `git switch -c feat/...` atau `php artisan test` gagal dengan "Permission denied", jalankan di luar sandbox sesuai kebijakan alat yang tersedia.
- `vendor\bin\phpstan` butuh `--memory-limit=1G` (bawaan 128M crash).
- `pint` melaporkan `line_ending` pada berkas lama karena `core.autocrlf` Windows; abaikan dan **jangan commit** perubahan line ending saja (`git checkout -- <berkas>`).
- `php artisan test` ± 30–60 detik di MySQL; jalankan perintah panjang dengan notifikasi, jangan polling.
- Subagen browser tidak bisa terhubung ke Chrome (remote debugging mati). Cek visual dilakukan pengguna lewat HP: `npm run build` lalu `php artisan serve --host=0.0.0.0 --port=8000` (jangan `npm run dev`; butuh aturan firewall port 8000).
- `migrate:fresh` dipakai bebas di DB lokal `politani_portal` (data lokal boleh hilang).

## 6. Spesifikasi Ringkas Leaf 1.3 (siap dikerjakan)

Model `Product` (`app/Models/Product.php`):
- `$table='produk'`, `$primaryKey='id_produk'`, konstanta `CREATED_AT/UPDATED_AT`, `$fillable` semua kolom kecuali PK, `casts`: `kategori` → `ProductCategory`, `status` → `ProductStatus`, `unggulan` → `boolean`.
- Saat `creating`: buat `slug` unik dari `nama` (`Str::slug`, bila ada → `-2`, `-3`, …). **Slug tidak diubah saat update.**
- Mutator `kontak_wa`: hilangkan spasi/tanda, awalan `0` → `62` (validasi regex `^62[0-9]{8,13}$` ada di FormRequest, leaf Tahap 5).
- Saat `saving`: bila `status = available` dan `stok = 0` → simpan `out_of_stock`.
- Scope: `terlihatPublik()` (status ≠ draft), `unggulan()`, `cari($q)` memakai `whereLike('nama', "%$q%")`.
- Relasi `pengguna()` → `belongsTo(User::class, 'id_pengguna', 'id_pengguna')`. Tambah `produk()`/`publikasi()` `hasMany` di `User`.
- `ProductFactory` + test unit (slug unik & tetap saat edit, normalisasi WA, stok 0, scope draft, pencarian `KOPI` = `kopi`).

Model `Post` (`publikasi`): `$primaryKey='id_publikasi'`, cast `jenis` → `PostType`, `terbit_pada` → datetime, scope `terbit()` (`terbit_pada` ≤ now), slug unik, factory.

## 7. Setelah Tahap 1 (Ringkas)

Tahap 2 Beranda → 3 Katalog/Detail → 4 Auth Admin → 5 CRUD → 6 QA → 7 Deploy → 8 Dokumen → 9 Berita (P2). Tenggat **29 Des 2026**. Rincian leaf dan AC per tahap ada di `docs/roadmap.md`.

## 8. Temuan yang Belum Dikerjakan

- `docs/prompt-desain.md` ada; folder `uploads/` di akar proyek masih berisi logo asli (salinannya di `public/images/`).
- Footer berisi alamat/kontak statis; pindahkan ke `config/portal.php`.
- Pemeriksaan visual 360 px/1366 px untuk Tahap 0 hanya dicek pengguna lewat HP; Tahap 6 harus mengaudit ulang.
- Pengujian PostgreSQL baru dilakukan di Tahap 7.
