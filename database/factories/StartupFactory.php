<?php

namespace Database\Factories;

use App\Models\Startup;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Startup>
 */
class StartupFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'Kopi Lereng',
            'Nusantara Craft',
            'SiKasir Pintar',
            'Laundry Kilat',
            'Rasa Lokal',
            'Batik Cendekia',
            'EduSkill',
            'JahitBerdaya',
        ]);

        $categories = ['Kuliner', 'Fashion', 'Teknologi', 'Jasa', 'Kerajinan'];
        $statuses = ['Ide', 'Berjalan', 'Berkembang'];

        return [
            'user_id' => User::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'founder' => fake('id_ID')->name(),
            'category' => fake()->randomElement($categories),
            'product_name' => 'Produk ' . $name,
            'description' => $name . ' merupakan usaha binaan Inkubator Bisnis STIBIS yang dikembangkan mahasiswa untuk menjawab kebutuhan pasar dengan solusi kreatif dan bernilai.',
            'image' => null,
            'status' => fake()->randomElement($statuses),
            'website' => fake()->optional()->url(),
            'is_featured' => fake()->boolean(30),
        ];
    }
}
