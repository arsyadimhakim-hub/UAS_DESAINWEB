<?php

namespace Database\Factories;

use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Manajemen',
            'Akuntansi',
            'Bisnis Digital',
            'Kewirausahaan',
        ]);

        $descriptions = [
            'Manajemen' => 'Program studi yang mempersiapkan mahasiswa mengelola bisnis secara strategis, adaptif, dan berorientasi pada hasil.',
            'Akuntansi' => 'Program studi yang membekali mahasiswa dengan kompetensi pencatatan, pelaporan, dan analisis keuangan yang profesional.',
            'Bisnis Digital' => 'Program studi yang mengintegrasikan ilmu bisnis dengan teknologi digital untuk menjawab kebutuhan ekonomi modern.',
            'Kewirausahaan' => 'Program studi yang mendorong mahasiswa merancang, membangun, dan mengembangkan usaha inovatif yang berkelanjutan.',
        ];

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'degree' => 'S1',
            'accreditation' => 'Baik Sekali',
            'description' => $descriptions[$name],
            'image' => null,
        ];
    }
}
