# Product Requirements Document (PRD) — Portal Sekolah Tinggi Bisnis (STIBIS)

## 1. Tujuan
Membangun portal resmi **Sekolah Tinggi Bisnis (STIBIS)** berbasis web yang responsif, modern, dan terpercaya untuk menyampaikan informasi akademik kampus kepada publik sekaligus menampilkan **Inkubator Bisnis Mahasiswa dan Produk** (`startups`) sebagai modul khusus unggulan, dilengkapi panel administrasi berbasis hak akses (*role-based access control*).

## 2. Pengguna
1. **Pengunjung Publik** (calon mahasiswa, mahasiswa, mitra industri, masyarakat): mengakses seluruh informasi publik kampus dan direktori Inkubator Bisnis tanpa login.
2. **Editor** (`role = editor`): staf humas/pengelola inkubator yang mengelola konten dinamis harian (Berita, Pengumuman, dan Startup Inkubator Bisnis).
3. **Administrator** (`role = admin`): pengelola utama sistem yang memiliki akses penuh terhadap seluruh modul konten maupun manajemen akun pengguna.

## 3. Fitur Publik
- **Beranda (`/`)**:
  - *Hero carousel* interaktif dengan tombol aksi (*Daftar Sekarang* / *Lihat Inkubator*).
  - Sambutan Ketua STIBIS.
  - Visi dan Misi STIBIS.
  - Sorotan Program Studi unggulan.
  - Sorotan Fasilitas kampus.
  - 3 Berita terbaru yang telah dipublikasikan.
  - Daftar Pengumuman terbaru.
  - Sorotan 3 Startup unggulan (`is_featured`) dari Inkubator Bisnis Mahasiswa.
  - *Navbar* responsif (desktop & *hamburger menu* mobile) dan *Footer* konsisten di seluruh halaman publik.
- **Profil (`/profil`)**: sambutan, sejarah singkat, visi-misi, dan nilai inti STIBIS.
- **Program Studi (`/program-studi`)**: daftar kartu program studi dari database dengan pencarian `whereLike` dan paginasi.
- **Fasilitas (`/fasilitas`)**: daftar kartu fasilitas kampus bergambar dengan pencarian `whereLike` dan paginasi.
- **Berita (`/berita` dan `/berita/{slug}`)**: daftar berita berpaginasi dengan pencarian `whereLike`, serta halaman detail berita lengkap dengan berita terkait.
- **Pengumuman (`/pengumuman`)**: daftar pengumuman resmi kampus dengan pencarian `whereLike` dan paginasi.
- **Modul Khusus — Inkubator Bisnis Mahasiswa dan Produk (`/inkubator` dan `/inkubator/{slug}`)**:
  - Direktori startup dan produk mahasiswa dengan **pencarian kata kunci (`whereLike`)** berdasarkan nama startup, nama produk, atau nama pendiri.
  - **Filter kategori** (`Kuliner`, `Fashion`, `Teknologi`, `Jasa`, `Kerajinan`) dan **filter status** (`Ide`, `Berjalan`, `Berkembang`).
  - Paginasi dengan mempertahankan parameter filter/pencarian (`withQueryString`).
  - Halaman detail startup menampilkan gambar produk, nama startup, nama produk, pendiri, kategori, status, deskripsi lengkap, tombol tautan website eksternal (jika tersedia), serta daftar startup terkait pada kategori yang sama.

## 4. Fitur Admin
- **Autentikasi (`/login` & `/logout`)**:
  - Login berbasis sesi tanpa registrasi publik.
  - Pembatasan percobaan login (*rate limiting* maksimal 5 kali percobaan gagal per menit per kombinasi email & IP).
- **Dashboard Admin (`/admin`)**:
  - Ringkasan kartu statistik jumlah Berita, Pengumuman, Program Studi, Fasilitas, Startup Inkubator, dan Pengguna, disertai daftar startup terbaru.
- **CRUD Konten & Pengguna**:
  - Manajemen Berita (`/admin/news`)
  - Manajemen Pengumuman (`/admin/announcements`)
  - Manajemen Program Studi (`/admin/programs`)
  - Manajemen Fasilitas (`/admin/facilities`)
  - Manajemen Startup Inkubator Bisnis (`/admin/startups`)
  - Manajemen Pengguna (`/admin/users`)

## 5. Hak Akses (Role & Policy)

| Modul | Route | Admin (`admin`) | Editor (`editor`) |
|---|---|:---:|:---:|
| Dashboard | `/admin` | Akses penuh | Akses penuh |
| Berita (`news`) | `/admin/news` | CRUD | CRUD |
| Pengumuman (`announcements`) | `/admin/announcements` | CRUD | CRUD |
| Inkubator Bisnis (`startups`) | `/admin/startups` | CRUD | CRUD |
| Program Studi (`programs`) | `/admin/programs` | CRUD | Ditolak (`403 Forbidden`) |
| Fasilitas (`facilities`) | `/admin/facilities` | CRUD | Ditolak (`403 Forbidden`) |
| Pengguna (`users`) | `/admin/users` | CRUD | Ditolak (`403 Forbidden`) |

## 6. Skema Data

### 6.1 `users`
- `id` (PK), `name` (string), `email` (string, unique), `role` (string: `admin` | `editor`, default `editor`), `email_verified_at` (timestamp, nullable), `password` (string), `remember_token`, `timestamps`.

### 6.2 `news`
- `id` (PK), `user_id` (FK -> `users.id`, nullable, `nullOnDelete`), `title` (string), `slug` (string, unique), `excerpt` (text), `content` (longText), `image` (string, nullable), `published_at` (timestamp, nullable), `timestamps`.

### 6.3 `announcements`
- `id` (PK), `user_id` (FK -> `users.id`, nullable, `nullOnDelete`), `title` (string), `slug` (string, unique), `content` (longText), `published_at` (timestamp, nullable), `timestamps`.

### 6.4 `programs`
- `id` (PK), `name` (string), `slug` (string, unique), `degree` (string), `accreditation` (string), `description` (text), `image` (string, nullable), `timestamps`.

### 6.5 `facilities`
- `id` (PK), `name` (string), `description` (text), `image` (string, nullable), `timestamps`.

### 6.6 `startups` (Modul Khusus Inkubator Bisnis Mahasiswa dan Produk)
- `id` (PK), `user_id` (FK -> `users.id`, nullable, `nullOnDelete`), `name` (string), `slug` (string, unique), `founder` (string), `category` (string: `Kuliner` | `Fashion` | `Teknologi` | `Jasa` | `Kerajinan`), `product_name` (string), `description` (text), `image` (string, nullable), `status` (string: `Ide` | `Berjalan` | `Berkembang`), `website` (string, nullable), `is_featured` (boolean, default `false`), `timestamps`.

## 7. Aturan Validasi, Slug Unik, Paginasi, dan Penyimpanan
- **Validasi Server**: seluruh proses tambah dan ubah wajib memakai `FormRequest`. Gambar divalidasi bertipe `jpg, jpeg, png, webp` maksimal `2048 KB`. Website startup divalidasi sebagai URL valid jika diisi.
- **Slug Unik**: `news`, `announcements`, `programs`, dan `startups` membuat slug unik otomatis dari judul/nama (menambahkan akhiran `-2`, `-3`, dst. bila duplikat, serta mengabaikan ID sendiri saat pembaruan).
- **Paginasi & Pencarian**: semua daftar di halaman publik (9 item/halaman) dan tabel admin (10 item/halaman) menggunakan paginasi Laravel dan pencarian Eloquent `whereLike` tanpa *raw SQL* khusus MySQL agar portabel di MySQL maupun PostgreSQL (Supabase).
- **Penyimpanan Gambar**: unggah, ganti, dan hapus gambar memakai `Storage::disk(config('filesystems.default'))` sesuai konfigurasi `FILESYSTEM_DISK` (mendukung disk `public` lokal maupun S3/Supabase Storage).

## 8. Kriteria Selesai
1. Seluruh migrasi dan *seeder* berjalan lancar di MySQL dan PostgreSQL (`ADMIN_EMAIL` & `ADMIN_PASSWORD` dibaca dari `.env`).
2. Autentikasi sesi, *rate limiting* login, middleware role, dan Policy berjalan sesuai matriks hak akses.
3. Seluruh halaman publik menampilkan data dari database (bukan data statis) dan tampil rapi pada layar mobile `360px` maupun desktop `1366px`.
4. Modul khusus **Inkubator Bisnis Mahasiswa dan Produk (`startups`)** berfungsi penuh di halaman publik (pencarian, filter kategori & status, detail) dan di CRUD admin (termasuk unggah gambar).
5. Minimal 5 *feature test* lulus melalui `php artisan test` (termasuk pengujian `editor` mendapat `403` pada `/admin/users`) dan aset terkompilasi bersih dengan `npm run build`.

## 9. Di Luar Cakupan
- Registrasi akun publik mandiri oleh pengunjung atau pengajuan startup langsung tanpa melalui admin/editor.
- Sistem pembayaran uang kuliah (SPP), pengisian KRS akademik, atau portal nilai mahasiswa (SIAKAD).
- Komentar publik, *live chat*, atau pengiriman notifikasi email otomatis.
