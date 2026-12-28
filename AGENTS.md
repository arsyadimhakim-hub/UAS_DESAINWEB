# Aturan Proyek — Portal Sekolah Tinggi Bisnis (STIBIS)

Peran: kamu pengembang Laravel senior.
Sumber kebenaran: `docs/PRD.md`. Jangan menambah fitur di luar PRD.
Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL/PostgreSQL.

Aturan:
- Gunakan Eloquent, migration, seeder, Form Request, dan Policy.
- Hindari raw SQL dan fungsi khusus MySQL agar portabel ke PostgreSQL (Supabase).
- Gunakan `whereLike` untuk pencarian dan gunakan `Storage::disk(...)` sesuai konfigurasi `FILESYSTEM_DISK`, bukan path lokal tetap.
- Jangan menulis kredensial di kode; gunakan `.env` (termasuk `ADMIN_EMAIL` dan `ADMIN_PASSWORD` untuk seeder awal).
- Kerjakan per tahap. Sebelum mengubah kode, tampilkan rencana.
- Setelah selesai, jalankan pengujian (`php artisan test` dan `npm run build`) dan laporkan berkas yang berubah.
