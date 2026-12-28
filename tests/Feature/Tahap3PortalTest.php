<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Program;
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

    public function test_seluruh_halaman_crud_admin_dapat_diakses_tanpa_error_500(): void
    {
        $admin = User::factory()->admin()->create();
        $editor = User::factory()->create(['role' => 'editor']);

        $news = News::factory()->create();
        $announcement = Announcement::factory()->create();
        $program = Program::factory()->create();
        $facility = Facility::factory()->create();
        $startup = Startup::factory()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        foreach ([
            ['admin.news', $news],
            ['admin.announcements', $announcement],
            ['admin.programs', $program],
            ['admin.facilities', $facility],
            ['admin.startups', $startup],
            ['admin.users', $editor],
        ] as [$prefix, $model]) {
            $this->actingAs($admin)->get(route("{$prefix}.index"))->assertOk();
            $this->actingAs($admin)->get(route("{$prefix}.create"))->assertOk();
            $this->actingAs($admin)->get(route("{$prefix}.edit", $model))->assertOk();
            $this->actingAs($admin)->delete(route("{$prefix}.destroy", $model))->assertRedirect(route("{$prefix}.index"));
        }
    }
}
