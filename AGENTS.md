# AGENTS.md — Portal Institut Teknologi (Project #3)

## 1. Gambaran Proyek
Aplikasi ini adalah portal resmi **Institut Teknologi** untuk UAS Praktik Web (Semester III) oleh **Hafidz Al Anshori (C030325012, TI-3C)**.
Modul khusus proyek ini adalah **Publikasi dan Riset Dosen dengan Pencarian** (`researchers` dan `publications`).

## 2. Tech Stack Wajib
- **Framework:** Laravel 13 (PHP 8.2+)
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js
- **Database Lokal:** MySQL
- **Database Produksi:** PostgreSQL (Supabase, Data API **nonaktif**)
- **Media Storage:** Supabase Storage (bukan local disk di produksi)
- **Deployment:** Vercel

## 3. Aturan Keamanan & Repositori
- **DILARANG** mengunggah/commit file `.env`, API key, password database, atau kredensial rahasia apa pun ke GitHub.
- Semua input pengguna wajib divalidasi di sisi server menggunakan Form Request atau `$request->validate()`.
- Semua route manajemen admin wajib dilindungi middleware `auth` dan pengecekan role (`admin` atau `editor`).

## 4. Hak Akses (Role-Based Access Control)
- **`admin`**: Akses penuh ke seluruh modul (Berita/Pengumuman, Program Studi, Fasilitas, Peneliti, Publikasi, dan Manajemen Pengguna).
- **`editor`**: Hanya dapat mengelola konten (`posts`, `researchers`, `publications`). **WAJIB ditolak (HTTP 403 Forbidden)** saat mengakses manajemen pengguna (`users`), program studi, dan fasilitas.

## 5. Konvensi Kode & Desain
- **Modular & Bersih:** Gunakan penamaan controller RESTful (`index`, `create`, `store`, `show`, `edit`, `update`, `destroy`) dan Eloquent relationship yang jelas.
- **Slug Unik:** Setiap `posts`, `study_programs`, dan `publications` wajib memiliki `slug` unik untuk URL halaman detail publik.
- **Paginasi:** Gunakan `->paginate(10)` pada halaman daftar berita dan daftar publikasi publik maupun tabel admin.
- **Responsivitas:** Pastikan tampilan rapi tanpa horizontal scroll pada lebar layar **360 px (mobile)** dan **1366 px (desktop)**.
- **Pengujian:** Setiap perubahan logika backend wajib lolos `php artisan test` dengan minimal 5 feature test (termasuk test yang memastikan `editor` mendapat status **403** saat mengakses manajemen pengguna).