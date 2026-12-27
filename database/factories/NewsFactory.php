<?php

namespace Database\Factories;

use App\Models\News;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<News>
 */
class NewsFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->randomElement([
            'STIBIS Gelar Seminar Kewirausahaan Digital untuk Mahasiswa',
            'Mahasiswa STIBIS Raih Juara Kompetisi Bisnis Nasional',
            'Program Inkubator Bisnis STIBIS Luncurkan Batch Baru',
            'Kuliah Tamu Bersama Praktisi Industri Kreatif di STIBIS',
            'STIBIS Perkuat Kerja Sama dengan UMKM Lokal',
            'Wisuda STIBIS: Lulusan Siap Berkontribusi di Dunia Bisnis',
            'Workshop Pemasaran Digital untuk UMKM Binaan STIBIS',
            'STIBIS Adakan Expo Produk Inovasi Mahasiswa',
        ]);

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'excerpt' => 'Kegiatan ini menjadi bagian dari komitmen STIBIS dalam menghadirkan pendidikan bisnis yang relevan dan berdampak bagi mahasiswa.',
            'content' => "Sekolah Tinggi Bisnis (STIBIS) terus berkomitmen menghadirkan kegiatan akademik dan nonakademik yang mendukung pengembangan kompetensi mahasiswa.\n\nMelalui kegiatan ini, mahasiswa mendapatkan wawasan praktis, kesempatan berjejaring, serta pengalaman belajar yang memperkuat kesiapan mereka di dunia bisnis dan kewirausahaan.\n\nSTIBIS berharap seluruh sivitas akademika dapat terus berkolaborasi menciptakan inovasi yang bermanfaat bagi kampus dan masyarakat.",
            'image' => null,
            'published_at' => fake()->dateTimeBetween('-2 months', 'now'),
        ];
    }
}
