<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'heroSlides' => $this->heroSlides(),
            'programs' => array_slice($this->programs(), 0, 3),
            'facilities' => array_slice($this->facilities(), 0, 3),
            'news' => array_slice($this->news(), 0, 3),
            'announcements' => $this->announcements(),
            'startups' => array_slice($this->startups(), 0, 3),
        ]);
    }

    public function profil(): View
    {
        return view('pages.profil', [
            'values' => [
                ['icon' => 'school', 'title' => 'Pendidikan Berkualitas', 'description' => 'Kurikulum relevan yang memadukan teori bisnis dan praktik industri terkini.'],
                ['icon' => 'handshake', 'title' => 'Kolaborasi Industri', 'description' => 'Kemitraan strategis dengan dunia usaha untuk pengalaman belajar nyata.'],
                ['icon' => 'rocket_launch', 'title' => 'Jiwa Kewirausahaan', 'description' => 'Pembinaan inkubator bisnis untuk melahirkan wirausaha muda yang tangguh.'],
                ['icon' => 'workspace_premium', 'title' => 'Integritas & Profesionalisme', 'description' => 'Menjunjung etika, tanggung jawab, dan standar profesional di setiap langkah.'],
            ],
        ]);
    }

    public function programStudi(): View
    {
        return view('pages.program-studi', [
            'programs' => $this->programs(),
        ]);
    }

    public function fasilitas(): View
    {
        return view('pages.fasilitas', [
            'facilities' => $this->facilities(),
        ]);
    }

    public function beritaIndex(): View
    {
        return view('pages.berita.index', [
            'news' => $this->news(),
        ]);
    }

    public function beritaShow(string $slug): View
    {
        $article = collect($this->news())->firstWhere('slug', $slug);

        abort_if($article === null, 404);

        $related = collect($this->news())
            ->where('slug', '!=', $slug)
            ->take(2)
            ->values()
            ->all();

        return view('pages.berita.show', [
            'article' => $article,
            'related' => $related,
        ]);
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function heroSlides(): array
    {
        return [
            [
                'image' => asset('images/campus_hero.jpg'),
                'eyebrow' => 'Sekolah Tinggi Bisnis STIBIS',
                'title' => 'Membangun Pemimpin Bisnis Masa Depan',
                'description' => 'Pendidikan bisnis berkualitas yang memadukan teori, praktik, dan semangat kewirausahaan untuk mencetak lulusan yang siap bersaing.',
                'primary_label' => 'Daftar Sekarang',
                'primary_url' => '#sambutan',
                'secondary_label' => 'Lihat Program Studi',
                'secondary_url' => route('program-studi'),
            ],
            [
                'image' => asset('images/facility_incubator.jpg'),
                'eyebrow' => 'Inkubator Bisnis Kampus',
                'title' => 'Wadah Inovasi dan Startup Mahasiswa',
                'description' => 'Dari ide menjadi usaha nyata. STIBIS mendampingi mahasiswa membangun startup melalui mentoring, jejaring, dan pendanaan awal.',
                'primary_label' => 'Lihat Inkubator',
                'primary_url' => '#inkubator',
                'secondary_label' => 'Jelajahi Fasilitas',
                'secondary_url' => route('fasilitas'),
            ],
            [
                'image' => asset('images/news_expo.jpg'),
                'eyebrow' => 'Kegiatan & Prestasi',
                'title' => 'Belajar, Berkarya, dan Berprestasi Bersama',
                'description' => 'Lingkungan kampus yang kolaboratif mendorong mahasiswa mengasah kompetensi melalui expo, seminar, dan kemitraan industri.',
                'primary_label' => 'Baca Berita',
                'primary_url' => route('berita.index'),
                'secondary_label' => 'Tentang STIBIS',
                'secondary_url' => route('profil'),
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function programs(): array
    {
        return [
            [
                'name' => 'S1 Manajemen Bisnis',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Mempersiapkan pemimpin bisnis yang adaptif dengan penguasaan strategi, pemasaran, dan manajemen operasional modern.',
                'icon' => 'trending_up',
                'duration' => '8 Semester',
            ],
            [
                'name' => 'S1 Akuntansi',
                'accreditation' => 'Akreditasi Baik Sekali',
                'description' => 'Mencetak profesional akuntansi yang teliti, berintegritas, dan siap menghadapi kebutuhan industri serta regulasi.',
                'icon' => 'calculate',
                'duration' => '8 Semester',
            ],
            [
                'name' => 'S1 Kewirausahaan',
                'accreditation' => 'Akreditasi Baik',
                'description' => 'Membekali mahasiswa dengan kemampuan merancang, meluncurkan, dan mengembangkan usaha berbasis inovasi.',
                'icon' => 'lightbulb',
                'duration' => '8 Semester',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function facilities(): array
    {
        return [
            [
                'name' => 'Co-Working Space Inkubator',
                'description' => 'Ruang kolaborasi modern untuk tim startup mahasiswa dengan akses mentoring dan jejaring mitra bisnis.',
                'image' => asset('images/facility_incubator.jpg'),
                'icon' => 'groups',
            ],
            [
                'name' => 'Perpustakaan Digital',
                'description' => 'Koleksi referensi bisnis dan jurnal terkurasi untuk mendukung riset, tugas akhir, dan pengembangan diri.',
                'image' => asset('images/facility_library.jpg'),
                'icon' => 'menu_book',
            ],
            [
                'name' => 'Aula & Ruang Seminar',
                'description' => 'Fasilitas pertemuan representatif untuk kuliah umum, seminar kewirausahaan, dan kegiatan akademik kampus.',
                'image' => asset('images/campus_hero.jpg'),
                'icon' => 'podium',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function news(): array
    {
        return [
            [
                'slug' => 'stibis-gelar-expo-kewirausahaan-mahasiswa-2026',
                'category' => 'Kewirausahaan',
                'date' => '24 Oktober 2026',
                'title' => 'STIBIS Gelar Expo Kewirausahaan Mahasiswa 2026',
                'excerpt' => 'Lebih dari 35 tim startup binaan memamerkan inovasi kuliner, teknologi, dan fesyen kepada investor mitra.',
                'image' => asset('images/news_expo.jpg'),
                'author' => 'Humas STIBIS',
                'body' => "Sekolah Tinggi Bisnis (STIBIS) sukses menyelenggarakan Expo Kewirausahaan Mahasiswa 2026 yang diikuti oleh lebih dari 35 tim startup binaan. Acara ini menjadi ajang unjuk karya bagi mahasiswa untuk mempresentasikan produk dan model bisnis yang telah mereka kembangkan selama program inkubasi.\n\nBeragam inovasi ditampilkan, mulai dari kuliner, teknologi, hingga fesyen berkelanjutan. Para investor mitra dan pelaku industri hadir untuk memberikan masukan sekaligus menjajaki peluang kolaborasi dengan startup mahasiswa.\n\nKetua STIBIS menyampaikan bahwa expo ini merupakan wujud komitmen kampus dalam mendorong lahirnya wirausaha muda yang inovatif, berdaya saing, dan berintegritas. Ke depan, STIBIS akan terus memperluas jejaring mitra untuk memperkuat ekosistem kewirausahaan mahasiswa.",
            ],
            [
                'slug' => 'stibis-teken-mou-dengan-industri-kreatif-nasional',
                'category' => 'Kemitraan',
                'date' => '18 Oktober 2026',
                'title' => 'STIBIS Teken MoU dengan Industri Kreatif Nasional',
                'excerpt' => 'Kerja sama strategis ini membuka peluang magang, riset terapan, dan penyerapan lulusan di sektor kreatif.',
                'image' => asset('images/news_mou.jpg'),
                'author' => 'Humas STIBIS',
                'body' => "STIBIS resmi menandatangani nota kesepahaman (MoU) dengan sejumlah pelaku industri kreatif nasional. Kerja sama ini bertujuan memperkuat keterhubungan antara dunia kampus dan kebutuhan industri.\n\nMelalui kemitraan ini, mahasiswa STIBIS akan mendapatkan akses ke program magang, proyek riset terapan, serta kesempatan penyerapan kerja setelah lulus. Pihak industri juga akan terlibat dalam pengembangan kurikulum agar tetap relevan dengan perkembangan pasar.\n\nLangkah ini diharapkan dapat meningkatkan kompetensi lulusan sekaligus memperluas dampak STIBIS bagi ekosistem bisnis nasional.",
            ],
            [
                'slug' => 'seminar-nasional-strategi-bisnis-digital-umkm',
                'category' => 'Akademik',
                'date' => '10 Oktober 2026',
                'title' => 'Seminar Nasional Strategi Bisnis Digital untuk UMKM',
                'excerpt' => 'Akademisi dan praktisi berbagi strategi pemasaran digital agar UMKM naik kelas di era ekonomi platform.',
                'image' => asset('images/news_seminar.jpg'),
                'author' => 'Humas STIBIS',
                'body' => "STIBIS menggelar Seminar Nasional Strategi Bisnis Digital untuk UMKM yang menghadirkan akademisi, praktisi pemasaran digital, dan pelaku UMKM. Seminar ini membahas strategi praktis agar UMKM mampu bersaing di era ekonomi platform.\n\nMateri yang disampaikan mencakup pemanfaatan media sosial, penguatan merek, pengelolaan toko daring, hingga penggunaan data untuk keputusan bisnis. Peserta juga mengikuti sesi tanya jawab interaktif untuk mendiskusikan tantangan yang mereka hadapi.\n\nKegiatan ini menjadi bagian dari komitmen STIBIS dalam memberikan kontribusi nyata bagi pengembangan UMKM dan ekosistem bisnis di Indonesia.",
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function announcements(): array
    {
        return [
            [
                'date' => '28 Oktober 2026',
                'title' => 'Pendaftaran Mahasiswa Baru Gelombang II Dibuka',
                'description' => 'Pendaftaran gelombang II dibuka hingga 30 November 2026 melalui laman resmi STIBIS.',
            ],
            [
                'date' => '20 Oktober 2026',
                'title' => 'Seleksi Proposal Pendanaan Awal Inkubator Bisnis Batch 8',
                'description' => 'Tim mahasiswa dapat mengajukan proposal bisnis paling lambat 5 November 2026.',
            ],
            [
                'date' => '12 Oktober 2026',
                'title' => 'Jadwal Ujian Tengah Semester Ganjil 2026/2027',
                'description' => 'Ujian Tengah Semester dilaksanakan pada 2–13 November 2026 sesuai jadwal program studi.',
            ],
        ];
    }

    /**
     * @return array<int, array<string, string>>
     */
    private function startups(): array
    {
        return [
            [
                'name' => 'Batik Nusa',
                'category' => 'Fesyen',
                'status' => 'Berkembang',
                'founder' => 'Tim Mahasiswa S1 Kewirausahaan',
                'description' => 'Brand fesyen batik modern yang mengangkat motif lokal untuk pasar muda.',
                'image' => asset('images/startup_batik.jpg'),
            ],
            [
                'name' => 'EduTech Cerdas',
                'category' => 'Teknologi',
                'status' => 'Berjalan',
                'founder' => 'Tim Mahasiswa S1 Manajemen Bisnis',
                'description' => 'Platform belajar daring yang membantu siswa memahami bisnis secara praktis.',
                'image' => asset('images/startup_edutech.jpg'),
            ],
            [
                'name' => 'Kopi Pesisir',
                'category' => 'Kuliner',
                'status' => 'Berkembang',
                'founder' => 'Tim Mahasiswa S1 Kewirausahaan',
                'description' => 'Produk kopi lokal kemasan dengan pemberdayaan petani pesisir.',
                'image' => asset('images/startup_kopi.jpg'),
            ],
        ];
    }
}
