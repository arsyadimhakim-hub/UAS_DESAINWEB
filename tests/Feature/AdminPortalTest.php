<?php

namespace Tests\Feature;

use App\Models\Startup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_publik_beranda_dan_direktori_inkubator_dapat_diakses(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('inkubator'))->assertOk();
    }

    public function test_tamu_yang_mengakses_admin_diarahkan_ke_halaman_login(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('login'));
    }

    public function test_editor_mendapat_status_403_saat_mengakses_manajemen_pengguna(): void
    {
        $editor = User::factory()->create([
            'role' => 'editor',
        ]);

        $response = $this->actingAs($editor)->get('/admin/users');

        $response->assertForbidden();
    }

    public function test_admin_berhasil_menambah_data_startup_baru(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.startups.store'), [
            'name' => 'Kopi Kampus',
            'founder' => 'Budi Santoso',
            'category' => 'Kuliner',
            'product_name' => 'Kopi Susu Aren',
            'description' => 'Startup kopi mahasiswa dengan bahan lokal.',
            'status' => 'Berjalan',
            'website' => 'https://kopikampus.example.id',
            'is_featured' => '1',
        ]);

        $response->assertRedirect(route('admin.startups.index'));
        $this->assertDatabaseHas('startups', [
            'name' => 'Kopi Kampus',
            'slug' => 'kopi-kampus',
            'founder' => 'Budi Santoso',
            'category' => 'Kuliner',
            'status' => 'Berjalan',
            'is_featured' => true,
        ]);
    }

    public function test_validasi_startup_menolak_data_wajib_kosong_dan_slug_dibuat_unik_otomatis(): void
    {
        $admin = User::factory()->admin()->create();

        $invalidResponse = $this->actingAs($admin)->post(route('admin.startups.store'), []);
        $invalidResponse->assertSessionHasErrors(['name', 'founder', 'category', 'product_name', 'description', 'status']);

        $this->actingAs($admin)->post(route('admin.startups.store'), [
            'name' => 'Rasa Nusantara',
            'founder' => 'Sari Dewi',
            'category' => 'Kuliner',
            'product_name' => 'Sambal Lokal',
            'description' => 'Produk sambal khas daerah.',
            'status' => 'Ide',
        ])->assertRedirect(route('admin.startups.index'));

        $this->actingAs($admin)->post(route('admin.startups.store'), [
            'name' => 'Rasa Nusantara',
            'founder' => 'Andi Putra',
            'category' => 'Kuliner',
            'product_name' => 'Sambal Lokal Premium',
            'description' => 'Varian baru produk sambal.',
            'status' => 'Berjalan',
        ])->assertRedirect(route('admin.startups.index'));

        $this->assertDatabaseHas('startups', ['slug' => 'rasa-nusantara']);
        $this->assertDatabaseHas('startups', ['slug' => 'rasa-nusantara-2']);
        $this->assertSame(2, Startup::whereLike('slug', 'rasa-nusantara%')->count());
    }
}
