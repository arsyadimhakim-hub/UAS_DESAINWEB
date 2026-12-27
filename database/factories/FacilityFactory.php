<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Laboratorium Bisnis Digital',
                'Ruang Inkubator Startup',
                'Perpustakaan Kampus',
                'Aula Serbaguna STIBIS',
                'Ruang Kelas Kolaboratif',
            ]),
            'description' => 'Fasilitas kampus STIBIS yang dirancang untuk mendukung kegiatan pembelajaran, kolaborasi, dan pengembangan kompetensi mahasiswa.',
            'image' => null,
        ];
    }
}
