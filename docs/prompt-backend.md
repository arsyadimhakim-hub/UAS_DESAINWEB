# Prompt Backend — Portal Sekolah Tinggi Bisnis (STIBIS)

Baca `AGENTS.md` dan `docs/PRD.md` untuk proyek Portal Sekolah Tinggi Bisnis (STIBIS). Jangan menambah fitur di luar PRD. Kerjakan secara bertahap:

## Tahap 1: Database, Model, Factory, dan Seeder
Berdasarkan `docs/PRD.md`, buat migration, model Eloquent, relasi, factory, dan seeder untuk 6 tabel Portal STIBIS:
- `users`: tambahkan kolom `role` (`admin` atau `editor`, default `editor`).
- `news`: berita kampus (kolom: `user_id`, `title`, `slug` unik, `excerpt`, `content`, `image`, `published_at`, `timestamps`).
- `announcements`: pengumuman akademik/kampus (kolom: `user_id`, `title`, `slug` unik, `content`, `published_at`, `timestamps`).
- `programs`: program studi STIBIS seperti Manajemen, Akuntansi, Bisnis Digital, Kewirausahaan (kolom: `name`, `slug` unik, `degree`, `accreditation`, `description`, `image`, `timestamps`).
- `facilities`: fasilitas kampus & lab bisnis (kolom: `name`, `description`, `image`, `timestamps`).
- `startups` (modul khusus Inkubator Bisnis Mahasiswa dan Produk): kolom `user_id`, `name`, `slug` unik, `founder`, `category` (`Kuliner`, `Fashion`, `Teknologi`, `Jasa`, `Kerajinan`), `product_name`, `description`, `image`, `status` (`Ide`, `Berjalan`, `Berkembang`), `website` (nullable), `is_featured` (boolean), `timestamps`.

Aturan Tahap 1:
- Ambil akun admin awal dari `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` (tambahkan contoh variabelnya di `.env.example` tanpa kredensial asli). Buat juga 1 akun contoh editor dan data dummy realistis berbahasa Indonesia untuk semua tabel STIBIS.
- Hindari raw SQL dan fungsi khusus MySQL agar 100% portabel di MySQL maupun PostgreSQL (Supabase).

## Tahap 2: Autentikasi, Role, Policy, dan Feature Test
Buat sistem autentikasi session (login di `/login` dan logout) tanpa registrasi publik:
- Batasi percobaan login (*rate limiting* / throttle maksimal 5 kali per menit).
- Buat middleware dan Eloquent Policy untuk membatasi hak akses `admin` dan `editor`:
  - `admin`: akses penuh CRUD ke semua modul (`news`, `announcements`, `programs`, `facilities`, `startups`, dan manajemen `users`).
  - `editor`: hanya boleh CRUD pada `news`, `announcements`, dan `startups`. Editor dilarang mengakses `programs`, `facilities`, dan manajemen `users` (mengembalikan HTTP `403 Forbidden`).
- Buat minimal 5 feature test di `tests/Feature/`, wajib mencakup:
  1. Halaman publik beranda & direktori Inkubator Bisnis STIBIS dapat diakses (`200`).
  2. Tamu (*guest*) yang mengakses `/admin` diarahkan ke halaman login.
  3. Editor mendapat status `403` saat mengakses manajemen pengguna (`/admin/users`).
  4. Admin berhasil menambah data startup baru di modul Inkubator Bisnis.
  5. Validasi server menolak pembuatan startup jika data wajib kosong dan menghasilkan slug unik otomatis.

## Tahap 3: CRUD Admin, Upload Gambar Storage, dan Integrasi Halaman Publik
Berdasarkan `docs/PRD.md` dan desain di folder `design/`, buat serta sempurnakan CRUD admin untuk semua modul Portal STIBIS dan hubungkan halaman publik ke database:
- **CRUD Admin (`/admin`)**: buat halaman dashboard serta index, create, edit, dan hapus untuk `news`, `announcements`, `programs`, `facilities`, `startups` (Inkubator Bisnis), dan `users` sesuai desain serta hak akses `admin`/`editor` dari Tahap 2.
- **Validasi & Query**: gunakan Form Request di setiap modul, paginasi, slug unik otomatis (`news`, `announcements`, `programs`, `startups`), serta pencarian memakai Eloquent `whereLike` tanpa raw SQL agar portabel di MySQL dan PostgreSQL (Supabase).
- **Unggah Gambar**: kelola upload, ganti, dan hapus gambar (kolom `image` nullable pada `news`, `programs`, `facilities`, `startups`) melalui `Storage` sesuai konfigurasi disk (`FILESYSTEM_DISK`), bukan path lokal tetap.
- **Halaman Publik dari Database**: ganti seluruh data contoh/statis di Beranda, Profil, Program Studi, Fasilitas, Pengumuman, daftar & detail Berita, serta direktori & detail Inkubator Bisnis (lengkap dengan filter kategori, filter status, pencarian `whereLike`, dan paginasi) menggunakan data database.

Aturan Tahap 3:
- Pastikan seluruh feature test Tahap 2 tetap lulus dan tambahkan feature test untuk upload gambar (`Storage::fake`), pencarian `whereLike`, serta tampilan data database di halaman publik.
- Setelah selesai, jalankan `php artisan test` dan `npm run build`, lalu laporkan berkas yang berubah.
