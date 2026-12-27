# DATABASE: Rancangan Basis Data Portal Politani Lembah Banua

Dokumen ini adalah acuan skema database untuk **lokal (MySQL)** dan **produksi (PostgreSQL / Supabase)**. Skema dibuat lewat *Laravel migration* yang sama untuk keduanya (tanpa tipe `ENUM` database). Sumber kebutuhan: `docs/PRD.md` §F dan `docs/AGENTS.md` §3–4.

> [!IMPORTANT]
> **Proyek ini tidak memakai SQLite.** Database lokal adalah MySQL dan produksi adalah PostgreSQL. Konsekuensinya ada di bagian [7. Meninggalkan SQLite](#7-meninggalkan-sqlite).

---

## 1. Aturan Penamaan

| Objek | Aturan | Contoh |
|---|---|---|
| Nama entitas (tabel) | Bahasa Indonesia, huruf kecil, tunggal | `pengguna`, `produk`, `publikasi` |
| Primary key | `id_<nama entitas>` | `id_produk` |
| Foreign key | Nama **sama persis** dengan primary key yang diacu | `id_pengguna` di tabel lain mengacu `pengguna.id_pengguna` |
| Atribut | Bahasa Indonesia, `snake_case` | `nama_unit`, `kontak_wa` |
| Penanda waktu | `dibuat_pada`, `diperbarui_pada` | pengganti `created_at`, `updated_at` |
| Nilai yang tersimpan | Mengikuti PRD (tetap dipakai di URL dan Acceptance Criteria) | `available`, `out_of_stock`, `draft` |

**Pengecualian: tabel bawaan framework Laravel** (`sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`) tetap memakai nama bawaan karena nama tabel dan kolomnya dibaca langsung oleh kode Laravel. Mengubahnya membuat fitur session/cache database rusak. Tabel-tabel ini tidak diperlakukan sebagai entitas bisnis.

---

## 2. Ringkasan Entitas

| Entitas | Tabel | Prioritas | Fungsi |
|---|---|:---:|---|
| Pengguna | `pengguna` | P1 | Akun admin / pengelola TEFA untuk login |
| Produk | `produk` | P1 | Produk dan jasa Unit Usaha Kampus (TEFA) |
| Publikasi | `publikasi` | P1 baca, P2 kelola | Berita dan pengumuman institusi |

Data statis institusi (hero, sambutan, visi-misi, program studi, fasilitas, footer) **tidak** memakai tabel; disimpan di `config/portal.php`. Kategori produk dikelola sebagai PHP Enum, bukan tabel.

```mermaid
erDiagram
    PENGGUNA {
        bigint id_pengguna PK
        string email UK
    }
    PRODUK {
        bigint id_produk PK
        string slug UK
    }
    PUBLIKASI {
        bigint id_publikasi PK
        string slug UK
    }
    SESSIONS {
        string id PK
        bigint user_id "kolom bawaan Laravel, merujuk id_pengguna"
    }
    PENGGUNA ||--o{ SESSIONS : "login (tanpa FK database)"
```

> [!NOTE]
> Menurut PRD, `produk` dan `publikasi` **tidak** berelasi dengan tabel lain, sehingga tidak ada foreign key pada skema P1. Relasi satu-satunya adalah `sessions.user_id` ke `pengguna.id_pengguna`, dan nama kolom itu ditentukan Laravel. Jika kelak ada kolom penulis/pengelola (mis. `id_pengguna` pada `produk`), kolom itu wajib bernama `id_pengguna` (lihat §6).

---

## 3. Kamus Data

Kolom **Key**: `PK` primary key · `FK` foreign key · `UK` unique · `IDX` index biasa · `-` tidak ada.
Kolom **Panjang**: batas karakter untuk `string`; untuk angka, rentang tipe.

### 3.1 `pengguna` (entitas Pengguna)

Pengganti tabel bawaan `users`. Tidak ada registrasi publik; akun admin dibuat seeder dari `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env`.

| Atribut | Tipe migration | Panjang | Null | Default | Key | Keterangan |
|---|---|---|:---:|---|:---:|---|
| `id_pengguna` | `id('id_pengguna')` (bigint unsigned auto increment) | 8 byte | Tidak | otomatis | PK | Identitas pengguna |
| `nama` | `string` | 255 | Tidak | - | - | Nama admin |
| `email` | `string` | 255 | Tidak | - | UK | Untuk login; harus unik |
| `kata_sandi` | `string` | 255 | Tidak | - | - | Password dalam bentuk **hash** (bcrypt), tidak pernah teks asli |
| `peran` | `string` | 20 | Tidak | `admin` | - | Hak akses. Saat ini hanya `admin`; middleware `admin` menolak (403) bila `peran !== 'admin'` |
| `token_ingat` | `rememberToken()` (`string`) | 100 | Ya | `NULL` | - | Token "ingat saya" bawaan Laravel |
| `dibuat_pada` | `timestamp` | - | Ya | `NULL` | - | Waktu akun dibuat |
| `diperbarui_pada` | `timestamp` | - | Ya | `NULL` | - | Waktu akun terakhir diubah |

### 3.2 `produk` (entitas Produk, modul khusus TEFA)

| Atribut | Tipe migration | Panjang | Null | Default | Key | Keterangan |
|---|---|---|:---:|---|:---:|---|
| `id_produk` | `id('id_produk')` | 8 byte | Tidak | otomatis | PK | Identitas produk |
| `nama` | `string` | 150 | Tidak | - | - | Nama produk atau jasa |
| `slug` | `string` | 170 | Tidak | - | UK | Bagian URL `/produk/{slug}`. Dibuat dari `nama` saat **create**; bila sudah ada diberi akhiran angka (`kopi-robusta-2`). **Tidak berubah** saat produk diedit |
| `kategori` | `string` | 40 | Tidak | - | IDX | Salah satu dari 5 nilai: `budidaya_hortikultura`, `perbenihan_pembibitan`, `pangan_olahan`, `saprotan`, `jasa_alsintan` (dibatasi PHP Enum + validasi, **bukan** ENUM database) |
| `nama_unit` | `string` | 120 | Tidak | - | - | Unit TEFA pengelola (dipakai pada pesan WhatsApp) |
| `harga` | `unsignedBigInteger` | 0 s.d. 18,4 × 10¹⁸ | Tidak | - | - | Harga dalam rupiah (bilangan bulat). Server wajib validasi `min:0` karena PostgreSQL tidak punya tipe *unsigned* |
| `satuan` | `string` | 30 | Tidak | - | - | Satuan jual: kg, pack, batang, sampel, hari, paket, orang |
| `stok` | `unsignedInteger` | 0 s.d. 4,29 × 10⁹ | Tidak | `0` | - | Stok barang atau kuota jasa. Validasi `min:0`. Bila status `available` tetapi `stok = 0`, disimpan sebagai `out_of_stock` |
| `status` | `string` | 20 | Tidak | `draft` | IDX | `available`, `out_of_stock`, atau `draft`. Produk `draft` tidak tampil publik dan `/produk/{slug}` mengembalikan 404 |
| `unggulan` | `boolean` | 1 | Tidak | `false` | IDX | `true` bila ditampilkan sebagai produk unggulan di Beranda (maks. 6) |
| `deskripsi` | `text` | maks. 3.000 karakter (validasi) | Tidak | - | - | Deskripsi lengkap produk |
| `path_gambar` | `string` | 255 | Ya | `NULL` | - | Lokasi berkas gambar di storage (disk `public` lokal, Supabase Storage produksi). Kosong → tampil gambar pengganti. Berkas dihapus saat gambar diganti atau produk dihapus |
| `kontak_wa` | `string` | 20 | Tidak | - | - | Nomor WhatsApp format `62…`. Awalan `0` diubah menjadi `62` sebelum validasi; wajib sesuai `^62[0-9]{8,13}$` |
| `dibuat_pada` | `timestamp` | - | Ya | `NULL` | - | Waktu dibuat |
| `diperbarui_pada` | `timestamp` | - | Ya | `NULL` | - | Waktu terakhir diubah (dipakai mengurutkan produk unggulan) |

### 3.3 `publikasi` (entitas Publikasi: berita dan pengumuman)

Dibaca di Beranda sejak P1 (3 berita + 5 pengumuman), dikelola admin pada P2.

| Atribut | Tipe migration | Panjang | Null | Default | Key | Keterangan |
|---|---|---|:---:|---|:---:|---|
| `id_publikasi` | `id('id_publikasi')` | 8 byte | Tidak | otomatis | PK | Identitas publikasi |
| `jenis` | `string` | 20 | Tidak | - | IDX | `news` (berita) atau `announcement` (pengumuman); dibatasi PHP Enum `PostType` |
| `judul` | `string` | 180 | Tidak | - | - | Judul |
| `slug` | `string` | 200 | Tidak | - | UK | URL `/berita/{slug}` |
| `isi` | `text` | - | Tidak | - | - | Isi berita atau pengumuman |
| `terbit_pada` | `timestamp` | - | Ya | `NULL` | - | Waktu terbit. `NULL` berarti belum terbit dan tidak ditampilkan publik |
| `dibuat_pada` | `timestamp` | - | Ya | `NULL` | - | Waktu dibuat |
| `diperbarui_pada` | `timestamp` | - | Ya | `NULL` | - | Waktu terakhir diubah |

### 3.4 Tabel bawaan Laravel (nama tidak diubah)

| Tabel | Dipakai untuk | Catatan |
|---|---|---|
| `sessions` | `SESSION_DRIVER=database` | Kolom `user_id` (nullable, index) merujuk `pengguna.id_pengguna`; tanpa FK database |
| `cache`, `cache_locks` | `CACHE_STORE=database` | Wajib ada di produksi Vercel |
| `jobs`, `job_batches`, `failed_jobs` | Antrean (`QUEUE_CONNECTION=database`) | Bawaan; boleh dihapus bila antrean tidak dipakai |
| `migrations` | Riwayat migrasi | Dikelola Laravel |

---

## 4. Tipe Data MySQL vs PostgreSQL

Migration memakai tipe Laravel yang sama; hasilnya otomatis disesuaikan driver.

| Tipe migration | MySQL (lokal) | PostgreSQL (produksi) | Catatan |
|---|---|---|---|
| `id(...)` | `BIGINT UNSIGNED AUTO_INCREMENT` | `BIGSERIAL` (`bigint` + sequence) | |
| `string(n)` | `VARCHAR(n)` | `VARCHAR(n)` | |
| `text` | `TEXT` | `TEXT` | |
| `unsignedBigInteger` | `BIGINT UNSIGNED` | `BIGINT` | PostgreSQL tidak punya *unsigned*: cegah nilai negatif di validasi |
| `unsignedInteger` | `INT UNSIGNED` | `INTEGER` | Sama seperti di atas |
| `boolean` | `TINYINT(1)` | `BOOLEAN` | Filter boolean diuji di kedua database |
| `timestamp` | `TIMESTAMP` | `TIMESTAMP(0) WITHOUT TIME ZONE` | |

**Aturan kompatibilitas** (AGENTS §3): tanpa `ENUM`; pencarian nama memakai `whereLike` agar tidak membedakan huruf besar/kecil di kedua database; unggahan maksimal 2 MB.

---

## 5. Perbedaan Nama dengan PRD

PRD ditulis dengan nama Inggris. Nama berikut dipakai **di database dan model**. Nilai tersimpan (`available`, dst.) tetap sama dengan PRD.

| PRD | Database |
|---|---|
| `products` | `produk` |
| `users` | `pengguna` |
| `posts` | `publikasi` |
| `id` | `id_produk` / `id_pengguna` / `id_publikasi` |
| `name`, `email`, `password`, `role`, `remember_token` | `nama`, `email`, `kata_sandi`, `peran`, `token_ingat` |
| `unit_name`, `price`, `unit_measure`, `stock` | `nama_unit`, `harga`, `satuan`, `stok` |
| `category`, `status`, `is_featured` | `kategori`, `status`, `unggulan` |
| `description`, `image_path`, `contact_wa` | `deskripsi`, `path_gambar`, `kontak_wa` |
| `type`, `title`, `body`, `published_at` | `jenis`, `judul`, `isi`, `terbit_pada` |
| `created_at`, `updated_at` | `dibuat_pada`, `diperbarui_pada` |

Nama **route** dan **controller** di PRD §C.3/§D.5 (mis. `products.index`, `ProductController`) tidak diubah.

---

## 6. Catatan Implementasi (agar tetap MVC standar Laravel)

Karena nama tidak mengikuti konvensi Laravel, tiap model menyatakannya secara eksplisit. Contoh:

```php
class Produk extends Model   // atau Product; tentukan saat Tahap 1
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';
}
```

Khusus `Pengguna` (login), tambahkan:

```php
public function getAuthPassword(): string        { return $this->kata_sandi; }
public function getRememberTokenName(): string   { return 'token_ingat'; }
```

Dan di `config/auth.php`, `providers.users.model` diarahkan ke model tersebut. `Auth::attempt(['email' => ..., 'password' => ...])` tetap memakai kunci `password` pada form; Laravel membandingkannya dengan `kata_sandi` lewat `getAuthPassword()`.

Pada migration, foreign key (bila ada) memakai nama yang sama persis dengan PK yang diacu:

```php
$table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna');
```

Route model binding tetap berjalan: `{product:slug}` memakai kolom `slug`, sedangkan `{product}` pada admin otomatis memakai `id_produk` (sesuai `$primaryKey`).

---

## 7. Meninggalkan SQLite

Konfigurasi bawaan Laravel masih menganggap SQLite sebagai default. Hal berikut dikerjakan pada leaf `chore/1.4-tinggalkan-sqlite` (Tahap 1):

| Berkas | Kondisi sekarang | Perubahan |
|---|---|---|
| `config/database.php` | `'default' => env('DB_CONNECTION', 'sqlite')` | Default menjadi `mysql` |
| `phpunit.xml` | `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:` | Menjadi `mysql` dengan database khusus uji `politani_portal_test` agar data asli tidak terhapus (`RefreshDatabase`) |
| `.github/workflows/tests.yml` | Menjalankan `composer setup` dan `composer ci:check` tanpa *service* database (mengandalkan SQLite) | Tambah *service* MySQL dan variabel `DB_*` agar CI tetap hijau, atau abaikan CI karena merge dilakukan lokal |
| `database/database.sqlite` | Ada (berkas lokal, sudah di-`.gitignore`) | Dihapus |
| `.env`, `.env.example` | Sudah `DB_CONNECTION=mysql` | Tetap; blok `pgsql` tetap sebagai contoh produksi (dikomentari) |

> [!NOTE]
> Menguji dengan MySQL asli lebih jujur terhadap fitur yang dijanjikan (`whereLike`, tipe *unsigned*). Pengujian di PostgreSQL dilakukan manual pada Tahap 7 (deployment).

---

## 8. Data Awal (Seeder)

| Entitas | Jumlah | Sumber |
|---|---|---|
| `pengguna` | 1 admin | `ADMIN_EMAIL`, `ADMIN_PASSWORD` dari `.env` (tidak ditulis di repositori) |
| `produk` | 12 (minimal 4 `unggulan`, termasuk produk `out_of_stock` dan `draft`) | PRD §F.3; `kontak_wa` dari `.env`/nomor contoh |
| `publikasi` | 3 berita + 5 pengumuman | Data fiktif |
