# STIBIS Business College Portal — Design System

Sistem desain untuk portal resmi dan modul Inkubator Bisnis **Sekolah Tinggi Bisnis (STIBIS)**, diekspor dari proyek Stitch **STIBIS Business College Portal** (`projects/13932767269907872954`).

Antarmuka dirancang dengan gaya **Corporate / Modern** yang bersih, lega (*whitespace* yang cukup), dan berwibawa. Palet memadukan **Navy (`#1E3A8A`)** untuk kepercayaan dan otoritas akademik dengan aksen **Gold (`#F59E0B`)** untuk prestasi dan kewirausahaan, di atas permukaan putih bersih (`#FFFFFF`) dan slate sangat terang (`#F8FAFC`).

---

## Daftar Halaman & Aset

| Halaman | Viewport | HTML | Tangkapan Layar |
| :--- | :--- | :--- | :--- |
| Beranda (Desktop) | `1366 × 4103` | `screens/beranda-desktop/BerandaDesktop.html` | `screenshots/beranda-desktop.webp` |
| Beranda (Mobile) | `390 × 4489` | `screens/beranda-mobile/BerandaMobile.html` | `screenshots/beranda-mobile.webp` |
| Inkubator Bisnis (Desktop) | `1366 × 1736` | `screens/inkubator-bisnis/InkubatorBisnis.html` | `screenshots/inkubator-bisnis.webp` |
| Dashboard Admin (Desktop) | `1366 × 1024` | `screens/dashboard-admin/DashboardAdmin.html` | `screenshots/dashboard-admin.webp` |

File pendukung referensi:
- Konfigurasi token Tailwind: `tailwind.config.js`
- Sticker sheet komponen HTML: `components/` (`badge.html`, `button.html`, `card.html`, `input-field.html`, `table.html`)
- Aset gambar lokal: `images/` (10 file `.jpg` yang direferensikan langsung oleh HTML halaman)

---

## 1. Warna (Colors)

### Warna Brand & Semantik

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `navy` | `#1E3A8A` | Warna utama brand: navigasi, tombol aksi utama, judul penting |
| `gold` | `#F59E0B` | Aksen: sorotan prestasi, CTA sekunder, indikator aktif |
| `success` | `#15803D` | Status positif / startup **Berkembang** |
| `on-success` | `#FFFFFF` | Teks di atas `success` |
| `success-container` | `#DCFCE7` | Latar lencana status **Berkembang** |
| `on-success-container` | `#14532D` | Teks di atas `success-container` |
| `warning` | `#B45309` | Peringatan / startup **Berjalan** |
| `on-warning` | `#FFFFFF` | Teks di atas `warning` |
| `warning-container` | `#FEF3C7` | Latar lencana status **Berjalan** |
| `on-warning-container` | `#78350F` | Teks di atas `warning-container` |

### Light Mode (Utama)

| Token | Hex | Kegunaan |
| :--- | :--- | :--- |
| `light-primary` | `#1E3A8A` | Aksi utama, tautan aktif, heading penekanan |
| `light-on-primary` | `#FFFFFF` | Teks/ikon di atas `light-primary` |
| `light-primary-container` | `#EFF6FF` | Latar lembut badge kategori / hover tombol tersier |
| `light-on-primary-container` | `#1E3A8A` | Teks di atas `light-primary-container` |
| `light-secondary` | `#F59E0B` | Tombol aksen emas, badge numerik |
| `light-on-secondary` | `#0F172A` | Teks di atas `light-secondary` |
| `light-secondary-container` | `#FEF3C7` | Latar lencana kategori sekunder |
| `light-on-secondary-container` | `#78350F` | Teks di atas `light-secondary-container` |
| `light-error` | `#BA1A1A` | Status galat / aksi hapus |
| `light-on-error` | `#FFFFFF` | Teks di atas `light-error` |
| `light-error-container` | `#FEE2E2` | Latar pesan galat / status ditolak |
| `light-on-error-container` | `#7F1D1D` | Teks di atas `light-error-container` |
| `light-background` | `#F8FAFC` | Latar belakang utama halaman |
| `light-on-background` | `#0F172A` | Teks utama di atas latar belakang |
| `light-surface` | `#FFFFFF` | Permukaan kartu, panel, input, tabel |
| `light-surface-container-lowest` | `#FFFFFF` | Permukaan elevasi paling terang |
| `light-surface-container-low` | `#F8FAFC` | Header tabel, latar selang-seling / section sekunder |
| `light-surface-container` | `#F1F5F9` | Placeholder gambar, hover tombol ikon |
| `light-surface-container-high` | `#E2E8F0` | Permukaan kontainer lebih tegas |
| `light-on-surface` | `#0F172A` | Teks utama (judul, isi utama) |
| `light-on-surface-variant` | `#475569` | Teks sekunder, deskripsi, header tabel |
| `light-outline` | `#64748B` | Placeholder input, ikon netral, label pembantu |
| `light-outline-variant` | `#E2E8F0` | Garis tepi kartu, divider, border tabel & input |

### Dark Mode (Token Siap Pakai)

| Token | Hex |
| :--- | :--- |
| `dark-primary` / `dark-on-primary` | `#93C5FD` / `#0F172A` |
| `dark-primary-container` / `dark-on-primary-container` | `#1E3A8A` / `#EFF6FF` |
| `dark-secondary` / `dark-on-secondary` | `#FBBF24` / `#0F172A` |
| `dark-secondary-container` / `dark-on-secondary-container` | `#78350F` / `#FEF3C7` |
| `dark-error` / `dark-on-error` | `#FCA5A5` / `#7F1D1D` |
| `dark-error-container` / `dark-on-error-container` | `#991B1B` / `#FEE2E2` |
| `dark-background` / `dark-on-background` | `#0F172A` / `#F8FAFC` |
| `dark-surface` / `dark-on-surface` | `#1E293B` / `#F8FAFC` |
| `dark-surface-container-lowest` / `-low` / `default` / `-high` | `#0F172A` / `#1E293B` / `#334155` / `#475569` |
| `dark-on-surface-variant` | `#CBD5E1` |
| `dark-outline` / `dark-outline-variant` | `#94A3B8` / `#334155` |

---

## 2. Font & Tipografi

### Keluarga Font

| Peran | Font Family | Weight | Kegunaan |
| :--- | :--- | :--- | :--- |
| Display & Headline (`font-display`, `font-headline`) | **Poppins**, sans-serif | `600`, `700` | Hero title, judul section, judul kartu, heading panel |
| Title, Body & Label (`font-title`, `font-body`, `font-label`) | **Inter**, sans-serif | `400`, `600` | Paragraf, tabel, label formulir, tombol, badge |
| Monospace (`font-mono`) | **Source Code Pro**, monospace | `500` | Angka tabular, kode referensi, ID |
| Ikon | **Material Symbols Outlined** | `100..700` | Ikon UI (`18px`–`24px` untuk aksi/navigasi, `40px` untuk placeholder) |

### Skala Tipografi

| Token | Font | Size | Weight | Line Height | Letter Spacing |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Poppins | `44px` | `700` | `52px` | `-0.5px` |
| `display-lg-mobile` | Poppins | `30px` | `700` | `38px` | `-0.25px` |
| `headline-lg` | Poppins | `32px` | `700` | `40px` | `-0.25px` |
| `headline-lg-mobile` | Poppins | `24px` | `700` | `32px` | `-0.2px` |
| `headline-md` | Poppins | `24px` | `600` | `32px` | `-0.15px` |
| `headline-sm` | Poppins | `20px` | `600` | `28px` | `0px` |
| `title-lg` | Poppins | `18px` | `600` | `26px` | `0px` |
| `title-md` | Inter | `16px` | `600` | `24px` | `0px` |
| `body-lg` | Inter | `16px` | `400` | `26px` | `0px` |
| `body-md` | Inter | `14px` | `400` | `22px` | `0px` |
| `body-sm` | Inter | `12px` | `400` | `18px` | `0.1px` |
| `label-lg` | Inter | `14px` | `600` | `20px` | `0.1px` |
| `label-md` | Inter | `12px` | `600` | `16px` | `0.2px` |
| `label-sm` | Inter | `12px` | `600` | `16px` | `0.3px` |
| `mono-sm` | Source Code Pro | `13px` | `500` | `18px` | `0px` |

---

## 3. Jarak, Tata Letak, Bentuk & Elevasi

### Grid & Viewport
- **Desktop (`1366px`)**: **Fixed-Max-Width Grid** (`max-w-7xl` / `1280px`) terpusat dengan margin halaman lega (`24px`).
- **Mobile (`360px`–`390px`)**: **Fluid Grid** 1 kolom dengan padding horizontal konsisten.
- **Dashboard Admin**: Sidebar kiri tetap (navigasi modul) + area konten utama dengan ringkasan metrik dan tabel aktivitas.

### Skala Jarak (Spacing)
Berbasis kelipatan `4px` / `8px`:

| Token | Nilai | Penggunaan Umum |
| :--- | :--- | :--- |
| `gutter-xs` | `4px` | Jarak mikro antar teks berpasangan / label & judul kecil |
| `gutter-sm` | `8px` | Jarak ikon-teks (`gap-2`), padding vertikal kompak |
| `gutter-md` | `16px` | Jarak antar elemen dalam kartu / grup tombol (`gap-4`) |
| `gutter-lg` | `24px` | Padding kartu (`p-6`), jarak antar kolom grid (`gap-6`) |
| `gutter-xl` | `32px` | Jarak antar blok dalam satu section (`gap-8`) |
| `section` | `64px` | Jarak vertikal antar section halaman (`py-16`) |
| `page-margin` | `24px` | Margin horizontal kontainer halaman (`px-6`) |

### Bentuk (Border Radius)

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `rounded-sm` | `6px` | Elemen kecil, tag kompak |
| `rounded` (DEFAULT) | `8px` | Tombol (`button`), input field, tombol ikon |
| `rounded-md` | `12px` | Semua kartu (berita, prodi, fasilitas, startup), kontainer tabel |
| `rounded-lg` | `16px` | Panel hero / blok sorotan besar |
| `rounded-xl` | `24px` | Elemen visual fitur besar |
| `rounded-full` | `9999px` | Badge status, pill kategori, badge numerik |

### Elevasi & Kedalaman
- Menggunakan **Tonal Layers** (latar `#F8FAFC` dengan kartu `#FFFFFF`), garis tepi halus `border-light-outline-variant` (`#E2E8F0`), dan bayangan lembut (`shadow-sm`, naik ke `shadow-md` saat hover kartu interaktif).
- Hindari bayangan tebal dan *glassmorphism* berlebihan.

### Motion & Transisi

| Token | Durasi | Timing Function | Penggunaan |
| :--- | :--- | :--- | :--- |
| `state-change` | `150ms` | `ease-out` | Hover/focus tombol, tautan, baris tabel, kartu interaktif |
| `surface-enter` | `250ms` | `cubic-bezier(0.2, 0, 0, 1)` | Munculnya menu seluler, modal, panel |
| `surface-exit` | `150ms` | `cubic-bezier(0.3, 0, 1, 1)` | Menutupnya menu seluler, modal, panel |

---

## 4. Komponen UI

Implementasi HTML kanonik setiap komponen tersedia di folder `components/` dengan penanda `<!-- COMPONENT: nama -->`.

### Badge (`components/badge.html`)
- **`badge-status`** — Kategori umum (`rounded-full bg-light-primary-container px-3 py-1 text-light-on-primary-container`, teks `label-sm`). Contoh: *Teknologi*.
- **`badge-success`** — Status positif (`bg-success-container text-on-success-container`). Contoh: *Berkembang*.
- **`badge-warning`** — Status berjalan/proses (`bg-warning-container text-on-warning-container`). Contoh: *Berjalan*.
- **`badge-numeric`** — Penghitung notifikasi/antrean di sidebar (`min-w-[24px] h-6 rounded-full bg-light-secondary px-2 text-light-on-secondary tabular-nums`).

### Button (`components/button.html`)
Semua tombol menggunakan sudut `rounded` (`8px`), padding `px-5 py-2.5`, teks `font-label text-label-lg`, dan `focus-visible:ring-2`.
- **`button-primary`** — Latar Navy (`bg-light-primary text-light-on-primary hover:bg-navy/90 shadow-sm`). Contoh: *Daftar Sekarang*.
- **`button-primary-disabled`** — Sama dengan primary dengan `opacity-50 cursor-not-allowed`.
- **`button-secondary`** — Latar Gold (`bg-light-secondary text-light-on-secondary hover:bg-gold/90 shadow-sm`). Contoh: *Lihat Inkubator*.
- **`button-tertiary`** — Outline putih (`border border-light-outline-variant bg-light-surface text-light-primary hover:bg-light-primary-container`). Contoh: *Batal*.
- **`button-icon`** — Tombol kotak `w-10 h-10 rounded border` dengan ikon `20px` dan wajib `aria-label`.
- **`button-with-icon`** — Tombol primary dengan ikon `20px` di kiri (`gap-2`). Contoh: *+ Tambah Startup*.

### Card (`components/card.html`)
Semua kartu memakai `rounded-md` (`12px`), latar `bg-light-surface`, `border border-light-outline-variant/60`, dan `shadow-sm`.
- **`card-elevated`** — Kartu berita/informasi dengan foto `aspect-video`, metadata tanggal (`label-md text-light-primary`), judul (`title-lg`), dan ringkasan (`body-md`), padding `p-6`.
- **`card-action`** — Kartu Program Studi dengan header judul + status akreditasi, ringkasan, dan footer aksi ber-divider (`Pelajari Kurikulum →`).
- **`card-interactive`** — Kartu klik-penuh (`<a>`) untuk Startup Inkubator Bisnis dengan efek `hover:shadow-md`, foto `aspect-video`, judul + nama founder, badge kategori pill (`bg-light-secondary-container`), dan deskripsi singkat.

### Input Field (`components/input-field.html`)
- **`input-field-text`** — Label (`label-md`), input `w-full rounded border border-light-outline-variant bg-light-surface px-3.5 py-2.5 text-body-md`, focus border Navy + ring `ring-light-primary/20`, dan teks petunjuk (`body-sm`).
- **`input-field-icon`** — Sama dengan `input-field-text` dengan ikon `20px` absolut di kiri (`left-3.5`) dan padding kiri input `pl-10`.

### Table (`components/table.html`)
- **`table-standard`** — Pembungkus `overflow-x-auto rounded-md border border-light-outline-variant bg-light-surface shadow-sm`.
  - Header (`thead`): `bg-light-surface-container-low border-b`, sel `px-5 py-3.5 font-label text-label-md text-light-on-surface-variant`.
  - Isi (`tbody`): pemisah `divide-y divide-light-outline-variant/60`, baris `hover:bg-light-surface-container-low/60`, sel `px-5 py-4 text-body-md`, kolom tanggal memakai `tabular-nums`.

### Pola Komponen Halaman (dari Screens)
- **Navbar Publik**: Sticky top bar putih dengan logo STIBIS, tautan navigasi (*Beranda, Profil, Program Studi, Fasilitas, Berita, Pengumuman, Inkubator Bisnis*), tombol aksi, serta tombol menu hamburger pada viewport mobile.
- **Hero Section**: Latar foto kampus dengan overlay Navy kontras tinggi, judul `display-lg` (`display-lg-mobile` di mobile), subjudul, dan sepasang CTA (*Daftar Sekarang* + *Lihat Inkubator*).
- **Section Publik Beranda**: Sambutan Ketua STIBIS, grid Program Studi, kartu Fasilitas Kampus, Berita Terbaru, daftar Pengumuman, sorotan Inkubator Bisnis, dan Footer institusi Navy.
- **Halaman Inkubator Bisnis**: Header modul, filter kategori & pencarian startup, grid kartu startup interaktif (status & kategori), dan CTA pendaftaran inkubasi.
- **Dashboard Admin**: Sidebar navigasi (Dashboard, Berita, Pengumuman, Program Studi, Fasilitas, Startup, Pengguna, Keluar), kartu KPI metrik ringkas, dan tabel aktivitas terbaru.

---

## 5. Panduan Konten & Bahasa

- **Bahasa**: Bahasa Indonesia baku, profesional, optimistis, dan mudah dipahami.
- **Kapitalisasi**: *Title Case* untuk judul halaman/section, *Sentence case* untuk kalimat isi dan deskripsi.
- **Label Aksi**: Gunakan kata kerja spesifik (*Daftar Sekarang*, *Lihat Inkubator*, *Lihat Semua*, *Tambah Startup*, *Simpan Perubahan*).
- **Format Angka & Tanggal**: Tanggal format Indonesia (`24 Oktober 2026` / `24 Okt 2026`), pemisah ribuan titik (`1.240`).
