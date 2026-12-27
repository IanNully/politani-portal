# DATABASE: Rancangan Basis Data Portal Politani Lembah Banua

Dokumen ini adalah acuan skema database untuk **lokal (MySQL)** dan **produksi (PostgreSQL / Supabase)**. Skema dibuat lewat *Laravel migration* yang sama untuk keduanya (tanpa tipe `ENUM` database). Sumber kebutuhan: `docs/PRD.md` §F dan `docs/AGENTS.md` §3–4.

> [!IMPORTANT]
> **Proyek ini tidak memakai SQLite.** Database lokal adalah MySQL dan produksi adalah PostgreSQL. Lihat [8. Meninggalkan SQLite](#8-meninggalkan-sqlite).

---

## 1. Aturan Penamaan

| Objek | Aturan | Contoh |
|---|---|---|
| Nama entitas (tabel) | Bahasa Indonesia, huruf kecil, tunggal | `produk`, `publikasi` |
| Primary key | `id_<nama entitas>` | `id_produk` |
| Foreign key | Nama **sama persis** dengan primary key yang diacu | `produk.id_pengguna` mengacu `users.id_pengguna` |
| Atribut | Bahasa Indonesia, `snake_case` | `nama_unit`, `kontak_wa` |
| Penanda waktu | `dibuat_pada`, `diperbarui_pada` | pengganti `created_at`, `updated_at` |
| Nilai yang tersimpan | Mengikuti PRD (dipakai di URL dan Acceptance Criteria) | `available`, `out_of_stock`, `draft` |

### Pengecualian: entitas yang terhubung ke bagian bawaan Laravel

Entitas yang terkait langsung dengan tabel/fitur bawaan Laravel **tidak dipaksakan ke bahasa Indonesia**, supaya autentikasi, session, dan cache bekerja tanpa penyesuaian rumit.

| Tabel | Alasan | Yang tetap berbahasa Inggris |
|---|---|---|
| `users` | Dipakai langsung oleh sistem login (`Auth`), `sessions.user_id`, dan *remember token* | Nama tabel dan kolom (`name`, `email`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) |
| `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations` | Nama dibaca langsung oleh kode Laravel | Seluruhnya |

Satu-satunya **penyesuaian** pada `users`: primary key diberi nama `id_pengguna` (bukan `id`) supaya aturan "FK = nama PK yang diacu" tetap berlaku bagi tabel Indonesia yang mengacunya (`produk.id_pengguna`, `publikasi.id_pengguna`). Model `User` cukup menambah satu baris `protected $primaryKey = 'id_pengguna';`.

---

## 2. Ringkasan Entitas dan Relasi

| Entitas | Tabel | Prioritas | Fungsi |
|---|---|:---:|---|
| Pengguna | `users` | P1 | Akun admin / pengelola TEFA untuk login |
| Produk | `produk` | P1 | Produk dan jasa Unit Usaha Kampus (TEFA) |
| Publikasi | `publikasi` | P1 baca, P2 kelola | Berita dan pengumuman institusi |

Data statis institusi (hero, sambutan, visi-misi, program studi, fasilitas, footer) **tidak** memakai tabel; disimpan di `config/portal.php`. Kategori produk dikelola sebagai PHP Enum, bukan tabel.

### Relasi

| Relasi | Kardinalitas | Foreign key | Aksi saat induk dihapus | Tujuan |
|---|---|---|---|---|
| `users` → `produk` | satu pengguna mengelola banyak produk (1 : N) | `produk.id_pengguna` → `users.id_pengguna` | `SET NULL` | Mencatat siapa yang membuat produk |
| `users` → `publikasi` | satu pengguna menulis banyak publikasi (1 : N) | `publikasi.id_pengguna` → `users.id_pengguna` | `SET NULL` | Mencatat penulis berita/pengumuman |
| `users` → `sessions` | satu pengguna punya banyak session (1 : N) | `sessions.user_id` (bawaan Laravel, **tanpa** FK database) | - | Session login |

`SET NULL` dipilih agar menghapus akun admin tidak ikut menghapus produk dan berita. Kolom FK bersifat **nullable** (data lama atau hasil seeder tetap valid). Kolom `id_pengguna` terisi **otomatis** dari `Auth::id()` saat create, bukan dari input form; relasi ini tambahan dan tidak termasuk Acceptance Criteria PRD.

```mermaid
erDiagram
    users ||--o{ produk : "mengelola (id_pengguna)"
    users ||--o{ publikasi : "menulis (id_pengguna)"
    users ||--o{ sessions : "login (user_id)"

    users {
        bigint id_pengguna PK
        string email UK
    }
    produk {
        bigint id_produk PK
        bigint id_pengguna FK
        string slug UK
    }
    publikasi {
        bigint id_publikasi PK
        bigint id_pengguna FK
        string slug UK
    }
    sessions {
        string id PK
        bigint user_id "tanpa FK database"
    }
```

---

## 3. Kamus Data

Kolom **Key**: `PK` primary key · `FK` foreign key · `UK` unique · `IDX` index biasa · `-` tidak ada.
Kolom **Panjang**: batas karakter untuk `string`; untuk angka, rentang tipe.

### 3.1 `users` (entitas Pengguna)

Tidak ada registrasi publik; akun admin dibuat seeder dari `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env`. Kolom mengikuti bawaan Laravel, kecuali primary key.

| Atribut | Tipe migration | Panjang | Null | Default | Key | Keterangan |
|---|---|---|:---:|---|:---:|---|
| `id_pengguna` | `id('id_pengguna')` (bigint unsigned auto increment) | 8 byte | Tidak | otomatis | PK | Identitas pengguna |
| `name` | `string` | 255 | Tidak | - | - | Nama admin |
| `email` | `string` | 255 | Tidak | - | UK | Untuk login; harus unik |
| `password` | `string` | 255 | Tidak | - | - | Password dalam bentuk **hash** (bcrypt), tidak pernah teks asli |
| `role` | `string` | 20 | Tidak | `admin` | - | Hak akses. Saat ini hanya `admin`; middleware `admin` menolak (403) bila `role !== 'admin'` |
| `remember_token` | `rememberToken()` (`string`) | 100 | Ya | `NULL` | - | Token "ingat saya" bawaan Laravel |
| `created_at` | `timestamp` | - | Ya | `NULL` | - | Waktu akun dibuat |
| `updated_at` | `timestamp` | - | Ya | `NULL` | - | Waktu akun terakhir diubah |

### 3.2 `produk` (entitas Produk, modul khusus TEFA)

| Atribut | Tipe migration | Panjang | Null | Default | Key | Keterangan |
|---|---|---|:---:|---|:---:|---|
| `id_produk` | `id('id_produk')` | 8 byte | Tidak | otomatis | PK | Identitas produk |
| `id_pengguna` | `foreignId('id_pengguna')` | 8 byte | Ya | `NULL` | FK | Pengguna (admin) yang membuat produk → `users.id_pengguna`; `SET NULL` saat pengguna dihapus |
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
| `id_pengguna` | `foreignId('id_pengguna')` | 8 byte | Ya | `NULL` | FK | Penulis (admin) → `users.id_pengguna`; `SET NULL` saat pengguna dihapus |
| `jenis` | `string` | 20 | Tidak | - | IDX | `news` (berita) atau `announcement` (pengumuman); dibatasi PHP Enum |
| `judul` | `string` | 180 | Tidak | - | - | Judul |
| `slug` | `string` | 200 | Tidak | - | UK | URL `/berita/{slug}` |
| `isi` | `text` | - | Tidak | - | - | Isi berita atau pengumuman |
| `terbit_pada` | `timestamp` | - | Ya | `NULL` | - | Waktu terbit. `NULL` berarti belum terbit dan tidak ditampilkan publik |
| `dibuat_pada` | `timestamp` | - | Ya | `NULL` | - | Waktu dibuat |
| `diperbarui_pada` | `timestamp` | - | Ya | `NULL` | - | Waktu terakhir diubah |

### 3.4 Tabel bawaan Laravel (nama tidak diubah)

| Tabel | Dipakai untuk | Catatan |
|---|---|---|
| `sessions` | `SESSION_DRIVER=database` | Kolom `user_id` (nullable, index) merujuk `users.id_pengguna`; tanpa FK database |
| `cache`, `cache_locks` | `CACHE_STORE=database` | Wajib ada di produksi Vercel |
| `jobs`, `job_batches`, `failed_jobs` | Antrean (`QUEUE_CONNECTION=database`) | Bawaan; boleh dihapus bila antrean tidak dipakai |
| `migrations` | Riwayat migrasi | Dikelola Laravel |

---

## 4. Tipe Data MySQL vs PostgreSQL

Migration memakai tipe Laravel yang sama; hasilnya otomatis disesuaikan driver.

| Tipe migration | MySQL (lokal) | PostgreSQL (produksi) | Catatan |
|---|---|---|---|
| `id(...)` / `foreignId(...)` | `BIGINT UNSIGNED` | `BIGINT` (`id` memakai sequence) | |
| `string(n)` | `VARCHAR(n)` | `VARCHAR(n)` | |
| `text` | `TEXT` | `TEXT` | |
| `unsignedBigInteger` | `BIGINT UNSIGNED` | `BIGINT` | PostgreSQL tidak punya *unsigned*: cegah nilai negatif di validasi |
| `unsignedInteger` | `INT UNSIGNED` | `INTEGER` | Sama seperti di atas |
| `boolean` | `TINYINT(1)` | `BOOLEAN` | Filter boolean diuji di kedua database |
| `timestamp` | `TIMESTAMP` | `TIMESTAMP(0) WITHOUT TIME ZONE` | |

**Aturan kompatibilitas** (AGENTS §3): tanpa `ENUM`; pencarian nama memakai `whereLike` agar tidak membedakan huruf besar/kecil di kedua database; unggahan maksimal 2 MB.

---

## 5. Perbedaan Nama dengan PRD

Nilai tersimpan (`available`, dst.) tetap sama dengan PRD. `users` tidak berubah nama.

| PRD | Database |
|---|---|
| `products` | `produk` |
| `posts` | `publikasi` |
| `users.id` | `users.id_pengguna` |
| `products.id`, `posts.id` | `produk.id_produk`, `publikasi.id_publikasi` |
| `unit_name`, `price`, `unit_measure`, `stock` | `nama_unit`, `harga`, `satuan`, `stok` |
| `name`, `category`, `status`, `is_featured` (produk) | `nama`, `kategori`, `status`, `unggulan` |
| `description`, `image_path`, `contact_wa` | `deskripsi`, `path_gambar`, `kontak_wa` |
| `type`, `title`, `body`, `published_at` | `jenis`, `judul`, `isi`, `terbit_pada` |
| `created_at`, `updated_at` (produk, publikasi) | `dibuat_pada`, `diperbarui_pada` |
| *(tidak ada)* | `produk.id_pengguna`, `publikasi.id_pengguna` (relasi baru) |

Nama **route** dan **controller** di PRD §C.3/§D.5 (mis. `products.index`, `ProductController`) tidak diubah.

---

## 6. Catatan Implementasi (agar tetap MVC standar Laravel)

Model `Produk`/`Publikasi` menyatakan nama tabel, PK, dan penanda waktu secara eksplisit:

```php
class Product extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_pengguna', 'id_pengguna');
    }
}
```

Model `User` hanya perlu satu tambahan karena kolom lainnya bawaan Laravel:

```php
protected $primaryKey = 'id_pengguna';

public function produk(): HasMany
{
    return $this->hasMany(Product::class, 'id_pengguna', 'id_pengguna');
}
```

Migration foreign key (nama kolom = nama PK yang diacu):

```php
$table->foreignId('id_pengguna')->nullable()
      ->constrained('users', 'id_pengguna')->nullOnDelete();
```

Route model binding tetap berjalan: `{product:slug}` memakai kolom `slug`, sedangkan `{product}` pada admin otomatis memakai `id_produk` (sesuai `$primaryKey`).

---

## 7. Urutan Migration

1. `users`, `sessions` (ubah migration bawaan: PK menjadi `id_pengguna`)
2. `cache`, `jobs` (bawaan, tidak diubah)
3. `produk` (FK ke `users`)
4. `publikasi` (FK ke `users`)

`users` harus dibuat sebelum `produk` dan `publikasi` karena keduanya mengacunya.

---

## 8. Meninggalkan SQLite

Konfigurasi bawaan Laravel masih menganggap SQLite sebagai default. Perubahan dikerjakan pada leaf `chore/1.1-tinggalkan-sqlite` (Tahap 1):

| Berkas | Kondisi awal | Perubahan |
|---|---|---|
| `config/database.php` | `'default' => env('DB_CONNECTION', 'sqlite')` | Default menjadi `mysql` |
| `phpunit.xml` | `DB_CONNECTION=sqlite`, `DB_DATABASE=:memory:` | `mysql` dengan database khusus uji `politani_portal_test` agar data asli tidak terhapus (`RefreshDatabase`) |
| `.github/workflows/tests.yml` | Menjalankan `composer setup` dan `composer ci:check` tanpa *service* database | Tambah *service* MySQL dan variabel `DB_*`, atau abaikan CI karena merge dilakukan lokal |
| `database/database.sqlite` | Berkas lokal (sudah di-`.gitignore`) | Dihapus |
| `.env`, `.env.example` | Sudah `DB_CONNECTION=mysql` | Tetap; blok `pgsql` tetap sebagai contoh produksi (dikomentari) |

> [!NOTE]
> Menguji dengan MySQL asli lebih jujur terhadap fitur yang dijanjikan (`whereLike`, tipe *unsigned*). Pengujian di PostgreSQL dilakukan manual pada Tahap 7 (deployment).

---

## 9. Data Awal (Seeder)

| Entitas | Jumlah | Sumber |
|---|---|---|
| `users` | 1 admin | `ADMIN_EMAIL`, `ADMIN_PASSWORD` dari `.env` (tidak ditulis di repositori) |
| `produk` | 12 (minimal 4 `unggulan`, termasuk produk `out_of_stock` dan `draft`) | PRD §F.3; `kontak_wa` dari `.env`/nomor contoh; `id_pengguna` = admin |
| `publikasi` | 3 berita + 5 pengumuman | Data fiktif; `id_pengguna` = admin |
