# Catatan Revisi Desain (Google Stitch & Implementasi)

Dokumen ini mencatat iterasi perbaikan desain UI/UX Portal **Politeknik Pertanian Negeri Lembah Banua** sebagai pemenuhan **AC-24** (minimal 2 kali revisi desain Stitch beserta tangkapan layar).

---

## Ringkasan Revisi

| Revisi | Tanggal | Layar / Komponen | Masalah yang Ditemukan | Perbaikan yang Dilakukan | Bukti Tangkapan Layar |
|---|---|---|---|---|---|
| **Revisi 1** | 26 Desember 2026 | Identitas Visual & Logo (Navbar, Hero, Footer, Login Admin) | Logo awal kurang menarik dan belum memiliki variasi untuk latar gelap maupun terang. | Merancang ulang 5 varian logo vektor resmi (`logo-mark.svg`, `logo-horizontal.svg`, `logo-horizontal-putih.svg`, `logo-stacked.svg`, `logo-mark-mono.svg`) yang selaras dengan palet hijau hutan `#1B4332` dan kuning panen `#D97706`, lalu menerapkannya di seluruh layar Stitch dan portal Blade. | `design/screenshots/revisi-1-logo-beranda-desktop.png`, `design/screenshots/revisi-1-beranda-live-desktop.png` |
| **Revisi 2** | 26 Desember 2026 | Layar 2 — Katalog Produk TEFA (`360 px`) | Pada tampilan mobile `360 px`, foto kartu produk semula terlalu besar sehingga tinggi halaman memanjang dan pengguna harus menggulir terlalu jauh untuk membandingkan produk. | Merevisi kartu katalog mobile di Google Stitch menjadi tata letak horizontal ringkas dengan foto persegi di kiri dan badge kategori, badge status, nama produk, serta harga bersebelahan di kanan, dengan target sentuh minimal `44 × 44 px` tanpa *horizontal scroll*. | `design/screenshots/revisi-2-katalog-mobile-stitch.png`, `design/screenshots/revisi-2-katalog-mobile-live.png` |
| **Revisi 3** | 27 Desember 2026 | Audit Responsif & Implementasi Blade (Layar 3, Layar 6, Paginasi, 404) | Penyesuaian pasca-implementasi: tabel admin berpotensi melebar di `360 px`, *anchor link* Beranda tertutup navbar *sticky*, label paginasi bawaan Laravel masih berbahasa Inggris, dan belum ada halaman 404 selaras tema. | Menerapkan konversi tabel admin → kartu mobile (`360 px`), menambahkan `scroll-mt-20` pada tiap seksi Beranda, menambahkan terjemahan paginasi Indonesia (`lang/id/pagination.php`), membuat halaman `errors/404.blade.php` kustom, serta memverifikasi tampilan foto produk dari Supabase Storage S3 di produksi. | `design/screenshots/revisi-3-admin-produk-mobile-stitch.png`, `design/screenshots/revisi-3-detail-produk-live-desktop.png` |

---

## Detail & Tangkapan Layar

### Revisi 1 — Pembaruan Logo & Konsistensi Identitas Visual
- **Aset logo tersimpan:** `public/images/` (salinan sumber asli di `uploads/`):
  - `logo-mark.svg` (navbar header & favicon)
  - `logo-horizontal-putih.svg` (footer berlatar hijau tua `#1B4332`)
  - `logo-horizontal.svg` & `logo-stacked.svg` (latar terang / kartu login)
  - `logo-mark-mono.svg` (monokrom)
- **Hasil desain Stitch (`1366 px`):**
  ![Revisi 1 — Beranda Desktop di Google Stitch](../design/screenshots/revisi-1-logo-beranda-desktop.png)
- **Hasil implementasi produksi live (`1366 px`):**
  ![Revisi 1 — Beranda Desktop Live](../design/screenshots/revisi-1-beranda-live-desktop.png)

### Revisi 2 — Tata Letak Katalog Produk Mobile (`360 px`)
- **Perubahan di Google Stitch:** Foto produk pada viewport mobile diubah dari rasio vertikal besar menjadi foto persegi di sisi kiri berdampingan dengan informasi kategori, status, nama, dan harga di sisi kanan agar perbandingan produk lebih cepat di layar kecil.
- **Hasil desain Stitch (`390 px` mobile):**
  ![Revisi 2 — Katalog Mobile di Google Stitch](../design/screenshots/revisi-2-katalog-mobile-stitch.png)
- **Hasil implementasi produksi live (`360 px`, tanpa *horizontal scroll*):**
  ![Revisi 2 — Katalog Mobile Live](../design/screenshots/revisi-2-katalog-mobile-live.png)

### Revisi 3 — Daftar Produk Admin Mobile & Detail Produk Live (Supabase Storage)
- **Hasil desain Stitch — Daftar Produk Admin Mobile (tabel → kartu):**
  ![Revisi 3 — Daftar Produk Admin Mobile di Google Stitch](../design/screenshots/revisi-3-admin-produk-mobile-stitch.png)
- **Hasil implementasi produksi live — Detail Produk (`Keripik Nangka`) dengan foto dari Supabase Storage S3:**
  ![Revisi 3 — Detail Produk Live Desktop](../design/screenshots/revisi-3-detail-produk-live-desktop.png)
