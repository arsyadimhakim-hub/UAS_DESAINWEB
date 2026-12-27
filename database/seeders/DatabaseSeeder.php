<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Program;
use App\Models\Startup;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $adminEmail = env('ADMIN_EMAIL');
        $adminPassword = env('ADMIN_PASSWORD');

        if (blank($adminEmail) || blank($adminPassword)) {
            throw new \RuntimeException('ADMIN_EMAIL dan ADMIN_PASSWORD harus diisi di file .env sebelum menjalankan seeder.');
        }

        $admin = User::updateOrCreate(
            ['email' => $adminEmail],
            [
                'name' => 'Administrator STIBIS',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@stibis.ac.id'],
            [
                'name' => 'Editor STIBIS',
                'password' => Hash::make('password'),
                'role' => 'editor',
                'email_verified_at' => now(),
            ]
        );

        $newsItems = [
            [
                'title' => 'STIBIS Gelar Seminar Kewirausahaan Digital untuk Mahasiswa',
                'excerpt' => 'Seminar ini menghadirkan praktisi bisnis digital untuk membekali mahasiswa dengan strategi membangun usaha di era teknologi.',
                'content' => "Sekolah Tinggi Bisnis (STIBIS) menyelenggarakan Seminar Kewirausahaan Digital yang diikuti oleh mahasiswa dari berbagai program studi.\n\nKegiatan ini menghadirkan praktisi bisnis digital yang berbagi pengalaman tentang strategi pemasaran, pengelolaan produk, dan pemanfaatan media sosial untuk mengembangkan usaha.\n\nMelalui seminar ini, STIBIS berharap mahasiswa semakin terdorong untuk memulai dan mengembangkan ide bisnis secara kreatif dan berkelanjutan.",
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Mahasiswa STIBIS Raih Juara Kompetisi Bisnis Nasional',
                'excerpt' => 'Tim mahasiswa STIBIS berhasil meraih prestasi membanggakan melalui inovasi produk dan presentasi bisnis yang matang.',
                'content' => "Tim mahasiswa Sekolah Tinggi Bisnis (STIBIS) berhasil meraih juara dalam ajang kompetisi bisnis nasional.\n\nPrestasi ini diraih berkat kerja tim, riset pasar yang kuat, serta pendampingan dari dosen dan inkubator bisnis kampus.\n\nPencapaian ini menjadi bukti bahwa mahasiswa STIBIS mampu bersaing dan menghadirkan solusi bisnis yang relevan.",
                'published_at' => now()->subDays(20),
            ],
            [
                'title' => 'Program Inkubator Bisnis STIBIS Luncurkan Batch Baru',
                'excerpt' => 'Inkubator Bisnis STIBIS membuka pendampingan batch baru bagi mahasiswa yang ingin mengembangkan ide usaha.',
                'content' => "Inkubator Bisnis STIBIS resmi meluncurkan batch baru program pendampingan startup mahasiswa.\n\nProgram ini memberikan akses mentoring, pelatihan model bisnis, serta dukungan pengembangan produk bagi peserta terpilih.\n\nMahasiswa diharapkan memanfaatkan kesempatan ini untuk mengubah ide menjadi usaha yang bernilai dan berdampak.",
                'published_at' => now()->subDays(5),
            ],
        ];

        foreach ($newsItems as $item) {
            News::updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                [
                    'user_id' => $admin->id,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'image' => null,
                    'published_at' => $item['published_at'],
                ]
            );
        }

        $announcements = [
            [
                'title' => 'Jadwal Pengisian Kartu Rencana Studi Semester Genap',
                'content' => "Diumumkan kepada seluruh mahasiswa STIBIS bahwa pengisian Kartu Rencana Studi (KRS) Semester Genap akan dilaksanakan sesuai jadwal yang ditetapkan oleh bagian akademik.\n\nMahasiswa dimohon mempersiapkan diri dan berkonsultasi dengan dosen pembimbing akademik sebelum melakukan pengisian KRS.",
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Pendaftaran Program Magang Industri Dibuka',
                'content' => "Bagian kemahasiswaan STIBIS membuka pendaftaran program magang industri bagi mahasiswa semester akhir.\n\nPendaftaran dapat dilakukan melalui administrasi program studi masing-masing dengan melampirkan berkas yang dipersyaratkan.",
                'published_at' => now()->subDays(7),
            ],
            [
                'title' => 'Informasi Pembayaran Uang Kuliah Tahap II',
                'content' => "Diberitahukan kepada seluruh mahasiswa bahwa pembayaran uang kuliah tahap II dapat dilakukan melalui rekening resmi kampus.\n\nMohon melakukan pembayaran sebelum batas waktu yang ditentukan untuk kelancaran administrasi akademik.",
                'published_at' => now()->subDays(1),
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::updateOrCreate(
                ['slug' => Str::slug($item['title'])],
                [
                    'user_id' => $editor->id,
                    'title' => $item['title'],
                    'content' => $item['content'],
                    'published_at' => $item['published_at'],
                ]
            );
        }

        $programs = [
            ['name' => 'Manajemen', 'degree' => 'S1', 'accreditation' => 'Baik Sekali', 'description' => 'Program studi Manajemen mempersiapkan mahasiswa menjadi profesional yang mampu mengelola organisasi, mengambil keputusan strategis, dan mengembangkan bisnis secara berkelanjutan.'],
            ['name' => 'Akuntansi', 'degree' => 'S1', 'accreditation' => 'Baik Sekali', 'description' => 'Program studi Akuntansi membekali mahasiswa dengan kemampuan penyusunan laporan keuangan, audit, perpajakan, dan analisis keuangan yang berintegritas.'],
            ['name' => 'Bisnis Digital', 'degree' => 'S1', 'accreditation' => 'Baik', 'description' => 'Program studi Bisnis Digital menggabungkan strategi bisnis dengan pemanfaatan teknologi digital untuk menciptakan peluang usaha di era ekonomi digital.'],
            ['name' => 'Kewirausahaan', 'degree' => 'S1', 'accreditation' => 'Baik', 'description' => 'Program studi Kewirausahaan membentuk mahasiswa yang kreatif, inovatif, dan mampu membangun usaha baru melalui pendekatan praktis dan berbasis pengalaman.'],
        ];

        foreach ($programs as $item) {
            Program::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'name' => $item['name'],
                    'degree' => $item['degree'],
                    'accreditation' => $item['accreditation'],
                    'description' => $item['description'],
                    'image' => null,
                ]
            );
        }

        $facilities = [
            ['name' => 'Laboratorium Bisnis Digital', 'description' => 'Ruang praktik untuk pembelajaran pemasaran digital, analitik bisnis, dan pengembangan produk berbasis teknologi.'],
            ['name' => 'Ruang Inkubator Startup', 'description' => 'Ruang kolaborasi bagi mahasiswa binaan inkubator untuk mengembangkan ide, produk, dan model bisnis.'],
            ['name' => 'Perpustakaan Kampus', 'description' => 'Pusat sumber belajar dengan koleksi buku bisnis, jurnal, dan ruang baca yang nyaman untuk mahasiswa.'],
            ['name' => 'Aula Serbaguna STIBIS', 'description' => 'Fasilitas untuk seminar, pelatihan, kuliah umum, dan kegiatan akademik berskala kampus.'],
        ];

        foreach ($facilities as $item) {
            Facility::updateOrCreate(
                ['name' => $item['name']],
                [
                    'description' => $item['description'],
                    'image' => null,
                ]
            );
        }

        $startups = [
            ['name' => 'Kopi Lereng', 'founder' => 'Rina Wulandari', 'category' => 'Kuliner', 'product_name' => 'Kopi Susu Gula Aren', 'description' => 'Kopi Lereng menghadirkan produk kopi lokal dengan cita rasa khas dan kemasan praktis untuk konsumen muda.', 'status' => 'Berkembang', 'website' => 'https://kopilereng.example.id', 'is_featured' => true],
            ['name' => 'Nusantara Craft', 'founder' => 'Dimas Pratama', 'category' => 'Kerajinan', 'product_name' => 'Tas Anyaman Modern', 'description' => 'Nusantara Craft memproduksi kerajinan anyaman dengan desain modern yang mengangkat kearifan lokal.', 'status' => 'Berjalan', 'website' => null, 'is_featured' => true],
            ['name' => 'SiKasir Pintar', 'founder' => 'Ayu Lestari', 'category' => 'Teknologi', 'product_name' => 'Aplikasi Kasir UMKM', 'description' => 'SiKasir Pintar membantu UMKM mencatat transaksi penjualan secara sederhana, cepat, dan rapi.', 'status' => 'Ide', 'website' => null, 'is_featured' => false],
            ['name' => 'ModestWear Studio', 'founder' => 'Siti Rahma', 'category' => 'Fashion', 'product_name' => 'Koleksi Busana Modest', 'description' => 'ModestWear Studio mengembangkan busana modest dengan desain elegan untuk kebutuhan sehari-hari dan kegiatan kampus.', 'status' => 'Berjalan', 'website' => 'https://modestwear.example.id', 'is_featured' => false],
            ['name' => 'BersihKilau', 'founder' => 'Fajar Nugroho', 'category' => 'Jasa', 'product_name' => 'Layanan Cuci Sepatu', 'description' => 'BersihKilau menyediakan layanan perawatan dan cuci sepatu dengan proses cepat dan hasil maksimal.', 'status' => 'Berkembang', 'website' => null, 'is_featured' => false],
        ];

        foreach ($startups as $item) {
            Startup::updateOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'user_id' => $editor->id,
                    'name' => $item['name'],
                    'founder' => $item['founder'],
                    'category' => $item['category'],
                    'product_name' => $item['product_name'],
                    'description' => $item['description'],
                    'image' => null,
                    'status' => $item['status'],
                    'website' => $item['website'],
                    'is_featured' => $item['is_featured'],
                ]
            );
        }
    }
}
