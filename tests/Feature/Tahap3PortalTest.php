<?php

namespace Tests\Feature;

use App\Models\News;
use App\Models\Startup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Tahap3PortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_mengunggah_gambar_startup(): void
    {
        Storage::fake(config('filesystems.default'));

        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.startups.store'), [
            'name' => 'Kriya Digital',
            'founder' => 'Nadia Putri',
            'category' => 'Kerajinan',
            'product_name' => 'Anyaman Modern',
            'description' => 'Produk kerajinan lokal dengan sentuhan modern.',
            'status' => 'Berjalan',
            'image' => UploadedFile::fake()->image('startup.jpg'),
        ]);

        $response->assertRedirect(route('admin.startups.index'));

        $startup = Startup::where('slug', 'kriya-digital')->firstOrFail();
        $this->assertNotNull($startup->image);
        Storage::disk(config('filesystems.default'))->assertExists($startup->image);
    }

    public function test_pencarian_berita_menggunakan_where_like_menampilkan_hasil_yang_sesuai(): void
    {
        News::factory()->create([
            'title' => 'Seminar Bisnis Digital STIBIS',
            'slug' => 'seminar-bisnis-digital-stibis',
            'excerpt' => 'Seminar bisnis digital kampus.',
            'content' => 'Konten seminar.',
            'published_at' => now(),
        ]);

        News::factory()->create([
            'title' => 'Kegiatan Olahraga Mahasiswa',
            'slug' => 'kegiatan-olahraga-mahasiswa',
            'excerpt' => 'Olahraga bersama.',
            'content' => 'Konten olahraga.',
            'published_at' => now(),
        ]);

        $response = $this->get(route('berita.index', ['q' => 'Bisnis']));

        $response->assertOk();
        $response->assertSee('Seminar Bisnis Digital STIBIS');
        $response->assertDontSee('Kegiatan Olahraga Mahasiswa');
    }

    public function test_halaman_publik_menampilkan_data_startup_dari_database(): void
    {
        Startup::factory()->create([
            'name' => 'Bakso Inovasi',
            'slug' => 'bakso-inovasi',
            'founder' => 'Riko',
            'category' => 'Kuliner',
            'product_name' => 'Bakso Sehat',
            'description' => 'Bakso sehat dengan resep khas mahasiswa STIBIS.',
            'status' => 'Berkembang',
            'is_featured' => false,
        ]);

        $index = $this->get(route('inkubator', ['q' => 'Bakso', 'category' => 'Kuliner', 'status' => 'Berkembang']));
        $index->assertOk();
        $index->assertSee('Bakso Inovasi');
        $index->assertSee('Kuliner');

        $detail = $this->get(route('inkubator.show', 'bakso-inovasi'));
        $detail->assertOk();
        $detail->assertSee('Bakso Inovasi');
        $detail->assertSee('Bakso Sehat');
        $detail->assertSee('Riko');
    }

    public function test_beranda_memprioritaskan_startup_unggulan(): void
    {
        Startup::factory()->count(3)->create([
            'is_featured' => false,
            'created_at' => now(),
        ]);

        Startup::factory()->create([
            'name' => 'Startup Unggulan Kampus',
            'slug' => 'startup-unggulan-kampus',
            'product_name' => 'Produk Unggulan',
            'is_featured' => true,
            'created_at' => now()->subDays(5),
        ]);

        $response = $this->get(route('home'));
        $response->assertOk();
        $response->assertSee('Startup Unggulan Kampus');
        $response->assertSee('Produk Unggulan');
    }
}
