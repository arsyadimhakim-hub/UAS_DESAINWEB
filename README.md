# Portal Sekolah Tinggi Bisnis (STIBIS)

Proyek Ujian Akhir Semester (UAS) Praktik Web — **Nomor 5: Sekolah Tinggi Bisnis** dengan modul khusus **Inkubator Bisnis Mahasiswa dan Produk (`startups`)**.

- **Nama**: Muhammad Hakim Arsyadi
- **NIM**: C030325078
- **Program Studi / Kelas**: Teknik Informatika / 3E
- **URL Aplikasi Online (Vercel)**: [https://uasdesainwebhakim.vercel.app](https://uasdesainwebhakim.vercel.app)

---

## Fitur Utama

### 1. Halaman Publik
- **Beranda (`/`)**: Hero slider interaktif, Sambutan Ketua STIBIS, Visi & Misi, Program Studi Unggulan, Fasilitas Kampus, Berita Terbaru, Pengumuman, dan sorotan Startup Unggulan (`is_featured`).
- **Profil (`/profil`)**, **Program Studi (`/program-studi`)**, **Fasilitas (`/fasilitas`)**, **Berita (`/berita` & `/berita/{slug}`)**, dan **Pengumuman (`/pengumuman`)** lengkap dengan pencarian `whereLike` dan paginasi.
- **Modul Khusus — Inkubator Bisnis Mahasiswa dan Produk (`/inkubator` & `/inkubator/{slug}`)**:
  - Pencarian berbasis Eloquent `whereLike` (nama startup, nama produk, pendiri).
  - Filter kategori (`Kuliner`, `Fashion`, `Teknologi`, `Jasa`, `Kerajinan`) dan filter status (`Ide`, `Berjalan`, `Berkembang`).
  - Halaman detail startup & produk mahasiswa beserta tautan website eksternal dan daftar startup sejenis.

### 2. Panel Administrasi (`/login` & `/admin`)
- Autentikasi sesi tanpa registrasi publik, dilengkapi *rate limiting* (maksimal 5 percobaan gagal per menit).
- Otorisasi 2 peran menggunakan Middleware & Eloquent Policy:
  - **`admin`**: akses penuh seluruh modul (`news`, `announcements`, `programs`, `facilities`, `startups`, `users`).
  - **`editor`**: akses CRUD pada `news`, `announcements`, dan `startups`; mengembalikan `403 Forbidden` pada `programs`, `facilities`, dan `users`.
- Validasi server dengan `FormRequest`, pembuatan slug unik otomatis, dan unggahan gambar melalui `Storage::disk(config('filesystems.default'))` ke **Supabase Storage (`s3`)**.

---

## Stack Teknologi
- **Backend**: PHP 8.4, Laravel 13
- **Frontend**: Blade Components, Tailwind CSS, Alpine.js, Vite
- **Database & Penyimpanan Cloud**: PostgreSQL (Supabase) & Supabase Storage (S3 Compatible)
- **Deployment**: FrankenPHP Docker Container di Vercel

---

## Struktur Dokumentasi (`docs/` & `design/`)
- [`AGENTS.md`](AGENTS.md) — Aturan pengembangan proyek bersama agen AI.
- [`docs/PRD.md`](docs/PRD.md) — *Product Requirements Document* lengkap Portal STIBIS.
- [`docs/prompt-desain.md`](docs/prompt-desain.md) — Prompt perancangan antarmuka di Google Stitch.
- [`docs/prompt-frontend.md`](docs/prompt-frontend.md) — Prompt implementasi halaman publik responsif (`360px` & `1366px`).
- [`docs/prompt-backend.md`](docs/prompt-backend.md) — Prompt bertahap database, autentikasi/Policy, CRUD admin, dan integrasi publik.
- [`docs/screenshots/`](docs/screenshots/) — Tangkapan layar desain Stitch serta aplikasi live desktop (`1366px`), mobile (`360px`), modul Inkubator Bisnis, CRUD admin `startups`, dan bukti `403` role editor.
- [`design/`](design/) — Hasil ekspor MCP Google Stitch (`DESIGN.md`, `tailwind.config.js`, `components/`, `screens/`, `images/`).

---

## Menjalankan Proyek Secara Lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
# Sesuaikan konfigurasi database serta ADMIN_EMAIL & ADMIN_PASSWORD pada .env
php artisan migrate --seed
php artisan storage:link
npm install && npm run build
php artisan serve
```

### Menjalankan Pengujian Otomatis
```bash
php artisan test
```
*(12 pengujian otomatis dengan 72 assertions mencakup akses halaman publik, autentikasi, otorisasi `403` editor pada manajemen pengguna, validasi & slug unik `startups`, unggah gambar `Storage::fake`, pencarian `whereLike`, dan seluruh halaman CRUD admin).*
