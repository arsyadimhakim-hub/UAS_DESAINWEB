# Prompt Frontend — Portal Sekolah Tinggi Bisnis (STIBIS)

Baca `AGENTS.md`, `docs/PRD.md`, dan hasil ekspor desain Stitch di folder `design/` (`design/DESIGN.md`, `design/tailwind.config.js`, `design/components/`, `design/images/`, serta `design/screens/`).

Bangun seluruh tampilan halaman publik Portal Sekolah Tinggi Bisnis (STIBIS) menggunakan Laravel 13, Blade Component, Tailwind CSS, dan Alpine.js:

1. **Identitas Visual & Responsivitas**:
   - Gunakan warna utama navy (`#1E3A8A`), aksen emas (`#F59E0B`), latar bersih (`#F8FAFC` & putih), tipografi Poppins/Inter, kartu sudut membulat, dan bayangan halus sesuai `design/DESIGN.md`.
   - Pastikan tata letak rapi dan nyaman dibaca pada lebar mobile `360px` (menu navigasi hamburger dengan Alpine.js) dan desktop `1366px`.
2. **Komponen & Halaman Publik**:
   - Layout utama `x-layouts.app`, `x-navbar`, `x-footer`, `x-section-title`, dan `x-news-card`.
   - **Beranda (`/`)**: Hero slider Alpine.js, Sambutan Ketua STIBIS, Visi & Misi, Program Studi Unggulan, Fasilitas Kampus, Berita Terbaru, Pengumuman, dan sorotan Inkubator Bisnis STIBIS.
   - **Profil (`/profil`)**, **Program Studi (`/program-studi`)**, **Fasilitas (`/fasilitas`)**, **Pengumuman (`/pengumuman`)**, serta **Daftar & Detail Berita (`/berita` dan `/berita/{slug}`)**.
   - **Modul Khusus — Direktori & Detail Inkubator Bisnis (`/inkubator` dan `/inkubator/{slug}`)**: kolom pencarian, filter kategori (`Kuliner`, `Fashion`, `Teknologi`, `Jasa`, `Kerajinan`), filter status (`Ide`, `Berjalan`, `Berkembang`), kartu startup & produk mahasiswa, serta halaman detail startup beserta startup terkait.
3. Setelah selesai, jalankan `npm run build` dan pastikan seluruh rute publik dapat diakses tanpa error.
