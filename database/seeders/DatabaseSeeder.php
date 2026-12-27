<?php

namespace Database\Seeders;

use App\Enums\PostType;
use App\Enums\ProductCategory;
use App\Enums\ProductStatus;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    /**
     * Isi data awal (admin, 12 produk TEFA, 3 berita, dan 5 pengumuman).
     */
    public function run(): void
    {
        $admin = $this->seedAdmin();
        $kontakWa = (string) config('portal.seeder.contact_wa', '6281234567890');

        $this->seedProduk($admin, $kontakWa);
        $this->seedPublikasi($admin);
    }

    private function seedAdmin(): User
    {
        $email = (string) config('portal.seeder.admin_email', 'admin@politani.ac.id');
        $password = (string) config('portal.seeder.admin_password', '');

        // Password admin wajib berasal dari .env, tidak pernah di-hardcode di repositori.
        if ($password === '') {
            throw new RuntimeException('ADMIN_PASSWORD belum diatur di file .env.');
        }

        return User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin TEFA Politani',
                'password' => $password,
                'role' => 'admin',
            ],
        );
    }

    private function seedProduk(User $admin, string $kontakWa): void
    {
        $daftarProduk = [
            [
                'nama' => 'Selada Hidroponik',
                'kategori' => ProductCategory::BudidayaHortikultura,
                'nama_unit' => 'TEFA Greenhouse Hortikultura',
                'harga' => 12000,
                'satuan' => 'pack',
                'stok' => 40,
                'status' => ProductStatus::Available,
                'unggulan' => true,
                'deskripsi' => 'Selada hijau segar hasil budidaya hidroponik NFT bebas pestisida kimia, dipanen setiap pagi dari greenhouse kampus.',
            ],
            [
                'nama' => 'Beras Organik 5 kg',
                'kategori' => ProductCategory::BudidayaHortikultura,
                'nama_unit' => 'TEFA Teaching Farm Pangan',
                'harga' => 85000,
                'satuan' => 'karung',
                'stok' => 25,
                'status' => ProductStatus::Available,
                'unggulan' => false,
                'deskripsi' => 'Beras varietas unggul lokal yang dibudidayakan secara organik di lahan praktik Politani Lembah Banua, pulen dan aromatik.',
            ],
            [
                'nama' => 'Ikan Nila Segar',
                'kategori' => ProductCategory::BudidayaHortikultura,
                'nama_unit' => 'TEFA Budidaya Perikanan',
                'harga' => 35000,
                'satuan' => 'kg',
                'stok' => 0,
                'status' => ProductStatus::OutOfStock,
                'unggulan' => false,
                'deskripsi' => 'Ikan nila merah dan hitam segar hasil pemeliharaan kolam bioflok kampus. Ukuran konsumsi 3–4 ekor per kilogram.',
            ],
            [
                'nama' => 'Benih Cabai Bersertifikat',
                'kategori' => ProductCategory::PerbenihanPembibitan,
                'nama_unit' => 'TEFA Perbenihan',
                'harga' => 25000,
                'satuan' => 'sachet',
                'stok' => 100,
                'status' => ProductStatus::Available,
                'unggulan' => false,
                'deskripsi' => 'Benih cabai rawit varietas unggul tahan penyakit layu dengan daya tumbuh teruji di laboratorium mutu benih.',
            ],
            [
                'nama' => 'Bibit Durian Okulasi',
                'kategori' => ProductCategory::PerbenihanPembibitan,
                'nama_unit' => 'TEFA Pembibitan Hortikultura',
                'harga' => 45000,
                'satuan' => 'batang',
                'stok' => 60,
                'status' => ProductStatus::Available,
                'unggulan' => true,
                'deskripsi' => 'Bibit durian hasil okulasi sehat tinggi 50–70 cm, perakaran kuat dan siap tanam di lahan pekarangan maupun kebun.',
            ],
            [
                'nama' => 'Kopi Robusta Bubuk 200 g',
                'kategori' => ProductCategory::PanganOlahan,
                'nama_unit' => 'TEFA Pengolahan Pangan',
                'harga' => 38000,
                'satuan' => 'pack',
                'stok' => 50,
                'status' => ProductStatus::Available,
                'unggulan' => true,
                'deskripsi' => 'Kopi robusta sangrai medium dengan cita rasa cokelat dan karamel, diolah langsung dari biji pilihan petani mitra.',
            ],
            [
                'nama' => 'Keripik Nangka',
                'kategori' => ProductCategory::PanganOlahan,
                'nama_unit' => 'TEFA Pengolahan Pangan',
                'harga' => 20000,
                'satuan' => 'pack',
                'stok' => 0,
                'status' => ProductStatus::OutOfStock,
                'unggulan' => true,
                'deskripsi' => 'Keripik nangka renyah diproses menggunakan vacuum frying pada suhu rendah tanpa bahan pengawet dan pemanis buatan.',
            ],
            [
                'nama' => 'Roti Manis TEFA',
                'kategori' => ProductCategory::PanganOlahan,
                'nama_unit' => 'TEFA Bakery Kampus',
                'harga' => 6000,
                'satuan' => 'buah',
                'stok' => 0,
                'status' => ProductStatus::Draft,
                'unggulan' => false,
                'deskripsi' => 'Roti manis lembut aneka isian cokelat, keju, dan srikaya buatan mahasiswa Teknologi Pengolahan Hasil Pertanian.',
            ],
            [
                'nama' => 'Pupuk Organik Padat',
                'kategori' => ProductCategory::Saprotan,
                'nama_unit' => 'TEFA Saprotan',
                'harga' => 30000,
                'satuan' => 'karung',
                'stok' => 80,
                'status' => ProductStatus::Available,
                'unggulan' => true,
                'deskripsi' => 'Kompos organik matang kaya unsur hara dan mikroba pengurai untuk memperbaiki struktur serta kesuburan tanah.',
            ],
            [
                'nama' => 'Pakan Ikan Apung',
                'kategori' => ProductCategory::Saprotan,
                'nama_unit' => 'TEFA Pakan Ternak & Ikan',
                'harga' => 14000,
                'satuan' => 'kg',
                'stok' => 150,
                'status' => ProductStatus::Available,
                'unggulan' => false,
                'deskripsi' => 'Pelet apung formulasi protein seimbang untuk ikan nila, lele, dan patin dengan efisiensi konversi pakan tinggi.',
            ],
            [
                'nama' => 'Uji Kesuburan Tanah',
                'kategori' => ProductCategory::JasaAlsintan,
                'nama_unit' => 'Laboratorium Terpadu Tanah',
                'harga' => 150000,
                'satuan' => 'sampel',
                'stok' => 20,
                'status' => ProductStatus::Available,
                'unggulan' => true,
                'deskripsi' => 'Layanan analisis pH, C-organik, N, P, K lengkap dengan rekomendasi pemupukan berimbang untuk lahan pertanian.',
            ],
            [
                'nama' => 'Sewa Traktor Roda Dua',
                'kategori' => ProductCategory::JasaAlsintan,
                'nama_unit' => 'TEFA Alsintan & Mekanisasi',
                'harga' => 250000,
                'satuan' => 'hari',
                'stok' => 3,
                'status' => ProductStatus::Available,
                'unggulan' => false,
                'deskripsi' => 'Layanan sewa traktor roda dua siap pakai untuk pengolahan lahan sawah dan tegalan, termasuk opsi operator mahasiswa.',
            ],
        ];

        foreach ($daftarProduk as $data) {
            Product::query()->firstOrCreate(
                ['slug' => Str::slug($data['nama'])],
                [
                    ...$data,
                    'id_pengguna' => $admin->id_pengguna,
                    'kontak_wa' => $kontakWa,
                ],
            );
        }
    }

    private function seedPublikasi(User $admin): void
    {
        $daftarPublikasi = [
            // 3 Berita (berita utama fiktif: kelulusan angkatan pertama D3)
            [
                'jenis' => PostType::News,
                'judul' => 'Kelulusan Angkatan Pertama Program D3 Politani Lembah Banua',
                'isi' => "Politeknik Pertanian Negeri Lembah Banua secara resmi mewisuda angkatan pertama program Diploma 3 (D3) dari Program Studi Teknologi Perbenihan, Teknologi Pengolahan Hasil Pertanian, dan Budidaya Perikanan.\n\nSeluruh lulusan telah menuntaskan proyek akhir berbasis praktik Teaching Factory (TEFA) dan siap berkarya sebagai praktisi vokasi maupun wirausaha muda di sektor pertanian berkelanjutan.",
                'terbit_pada' => now()->subDay(),
            ],
            [
                'jenis' => PostType::News,
                'judul' => 'Panen Raya Selada Hidroponik TEFA Capai 1,2 Ton per Musim',
                'isi' => 'Unit Teaching Factory Greenhouse Hortikultura mencatat peningkatan produksi selada hidroponik hingga 1,2 ton pada musim tanam semester ini. Seluruh hasil panen diserap oleh masyarakat sekitar dan mitra ritel lokal.',
                'terbit_pada' => now()->subDays(4),
            ],
            [
                'jenis' => PostType::News,
                'judul' => 'Mahasiswa Teknologi Rekayasa Alsintan Rancang Alat Tanam Benih Presisi',
                'isi' => 'Tim mahasiswa semester lima berhasil merancang purwarupa alat tanam benih jagung presisi yang hemat tenaga kerja. Alat ini telah melalui uji coba di lahan praktik Teaching Farm.',
                'terbit_pada' => now()->subDays(9),
            ],
            // 5 Pengumuman (pengumuman utama fiktif: penerimaan mahasiswa baru)
            [
                'jenis' => PostType::Announcement,
                'judul' => 'Informasi Penerimaan Mahasiswa Baru Tahun Akademik 2027/2028',
                'isi' => "Politeknik Pertanian Negeri Lembah Banua membuka informasi Penerimaan Mahasiswa Baru (PMB) Tahun Akademik 2027/2028 untuk 6 program studi vokasi jenjang D3 dan D4.\n\nCalon mahasiswa dapat menghubungi layanan informasi akademik kampus atau datang langsung ke Bagian Akademik untuk memperoleh brosur persyaratan, jadwal seleksi, dan informasi beasiswa pendidikan vokasi.",
                'terbit_pada' => now()->subHours(6),
            ],
            [
                'jenis' => PostType::Announcement,
                'judul' => 'Jadwal Pelayanan Pemesanan Produk TEFA Selama Libur Akhir Tahun',
                'isi' => 'Layanan pemesanan dan pengambilan produk TEFA tetap dibuka secara terbatas pada 28–30 Desember 2026 pukul 08.00–12.00 WITA. Operasional normal kembali pada 4 Januari 2027.',
                'terbit_pada' => now()->subDays(2),
            ],
            [
                'jenis' => PostType::Announcement,
                'judul' => 'Pembukaan Pendaftaran Uji Sampel Tanah Batch Januari 2027',
                'isi' => 'Laboratorium Terpadu membuka kuota 20 sampel uji kesuburan tanah untuk gelombang Januari 2027. Pendaftaran dapat dilakukan melalui halaman produk Uji Kesuburan Tanah.',
                'terbit_pada' => now()->subDays(5),
            ],
            [
                'jenis' => PostType::Announcement,
                'judul' => 'Workshop Pembuatan Pupuk Organik Cair bagi Masyarakat Umum',
                'isi' => 'Unit TEFA Saprotan akan menyelenggarakan pelatihan singkat pembuatan pupuk organik cair pada 16 Januari 2027 di Aula Teaching Farm.',
                'terbit_pada' => now()->subDays(8),
            ],
            [
                'jenis' => PostType::Announcement,
                'judul' => 'Pengumuman Jadwal Kuliah Lapangan Semester Genap 2026/2027',
                'isi' => 'Seluruh mahasiswa program D3 dan D4 diharapkan memeriksa pembagian jadwal lahan praktik dan laboratorium melalui papan informasi jurusan masing-masing.',
                'terbit_pada' => now()->subDays(12),
            ],
        ];

        foreach ($daftarPublikasi as $data) {
            Post::query()->firstOrCreate(
                ['slug' => Str::slug($data['judul'])],
                [
                    ...$data,
                    'id_pengguna' => $admin->id_pengguna,
                ],
            );
        }
    }
}
