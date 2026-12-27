<?php

namespace Database\Factories;

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->randomElement([
            'Jadwal Pengisian Kartu Rencana Studi Semester Genap',
            'Pengumuman Libur Nasional dan Cuti Bersama Kampus',
            'Pendaftaran Program Magang Industri Dibuka',
            'Informasi Pembayaran Uang Kuliah Tahap II',
            'Jadwal Ujian Tengah Semester Program Sarjana',
            'Pemanggilan Peserta Seleksi Beasiswa Prestasi STIBIS',
        ]);

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'content' => "Diumumkan kepada seluruh mahasiswa STIBIS untuk memperhatikan informasi berikut dengan saksama.\n\nSilakan menghubungi bagian administrasi akademik apabila membutuhkan bantuan lebih lanjut. Terima kasih atas perhatian dan kerja samanya.",
            'published_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
