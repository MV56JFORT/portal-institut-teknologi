# Product Requirements Document (PRD)
## Portal Institusi: Institut Teknologi (Project #3)

### 1. Identitas Proyek
* **Nama Aplikasi:** Portal Institut Teknologi (contoh nama brand: *Institut Teknologi Alam Semesta 3*)
* **Mata Kuliah:** Praktik Web (Semester III) – UAS Berbasis Project
* **Mahasiswa:** Hafidz Al Anshori
* **NIM:** C030325012
* **Kelas:** TI-3C
* **Nomor Project:** 3
* **Modul Khusus:** Publikasi dan Riset Dosen dengan Pencarian (`researchers`, `publications`)

---

### 2. Latar Belakang & Tujuan
Membangun portal web resmi untuk sebuah Institut Teknologi yang informatif, modern, dan responsif. Selain menampilkan profil dasar kampus, portal ini memiliki fitur unggulan berupa **repositori publikasi ilmiah dan direktori riset dosen** yang dilengkapi fitur pencarian dan filter agar civitas akademika maupun masyarakat umum dapat menelusuri karya ilmiah dengan mudah.

---

### 3. Stack Teknologi
* **Backend:** Laravel 13 (PHP 8.2+)
* **Frontend:** Blade, Tailwind CSS, Alpine.js
* **Database Lokal:** MySQL
* **Database Produksi:** PostgreSQL (Supabase, dengan **Data API dinonaktifkan**)
* **Penyimpanan Media:** Supabase Storage (untuk foto dosen, thumbnail berita, fasilitas, dll.)
* **Deployment:** Vercel

---

### 4. Hak Akses & Role Pengguna
Sistem menggunakan autentikasi login dengan dua role:

| Fitur / Modul | Public (Tanpa Login) | Editor (`editor`) | Admin (`admin`) |
| :--- | :---: | :---: | :---: |
| Melihat halaman publik & pencarian riset | Ya | Ya | Ya |
| Kelola Berita & Pengumuman (`posts`) | Tidak | Ya (CRUD) | Ya (CRUD) |
| Kelola Program Studi & Fasilitas | Tidak | Tidak | Ya (CRUD) |
| Kelola Profil Dosen/Peneliti (`researchers`) | Tidak | Ya (CRUD) | Ya (CRUD) |
| Kelola Publikasi & Riset (`publications`) | Tidak | Ya (CRUD) | Ya (CRUD) |
| **Manajemen Pengguna (`users`)** | **Tidak** | **Ditolak (403)** | **Ya (CRUD)** |

---

### 5. Fitur Utama

#### A. Fitur Publik (Frontend)
1. **Beranda (Home):**
   * Hero section dengan identitas institusi dan tombol ajakan (*call-to-action*).
   * Sambutan Rektor / Pimpinan.
   * Berita & Pengumuman terbaru.
   * Ringkasan Visi & Misi.
   * Daftar Program Studi unggulan.
   * Sorotan Fasilitas kampus.
   * Cuplikan Riset & Publikasi terbaru.
   * Footer berisi alamat, kontak, dan tautan navigasi.
2. **Halaman Berita & Pengumuman:** Daftar artikel dengan paginasi, filter kategori (`berita`/`pengumuman`), dan halaman detail menggunakan **slug unik**.
3. **Halaman Program Studi & Fasilitas:** Daftar program studi dan fasilitas laboratorium/kampus.
4. **Halaman Riset & Publikasi Dosen (Modul Khusus):**
   * **Pencarian:** Cari berdasarkan judul publikasi, nama dosen/peneliti, atau kata kunci abstrak.
   * **Filter:** Filter berdasarkan tahun terbit atau jenis publikasi (Jurnal, Prosiding, Buku, HKI).
   * **Direktori Peneliti:** Daftar dosen beserta bidang keahlian dan jumlah publikasi.
   * **Halaman Detail Publikasi:** Menggunakan **slug unik**, menampilkan abstrak, penulis, tahun, penerbit/jurnal, DOI, dan tautan dokumen (jika ada).
   * **Paginasi:** Membatasi jumlah data per halaman (misal: 10 item/halaman).

#### B. Fitur Admin Panel (Backend)
1. **Autentikasi:** Login dan Logout aman (hanya untuk `admin` dan `editor`).
2. **Dashboard Ringkas:** Statistik jumlah berita, dosen/peneliti, dan publikasi.
3. **CRUD Berita & Pengumuman:** Tambah, edit, hapus, unggah thumbnail ke Supabase Storage, pembuatan slug otomatis dan unik.
4. **CRUD Program Studi & Fasilitas:** Khusus `admin`.
5. **CRUD Dosen / Peneliti (`researchers`):** Kelola profil, NIDN, bidang riset, email, dan foto.
6. **CRUD Publikasi (`publications`):** Relasi ke tabel `researchers`, input judul, slug unik, tahun, jenis, abstrak, dan tautan DOI/PDF.
7. **Manajemen Pengguna (`users`):** Khusus `admin`. Role `editor` harus mendapatkan respons **HTTP 403 Forbidden**.

---

### 6. Rancangan Struktur Database (Minimal 4 Tabel Utama selain `users`)

1. **`users`** (Bawaan Laravel + kolom `role`: `enum('admin', 'editor')`)
2. **`posts`** (Berita & Pengumuman)
   * `id` (PK)
   * `title` (string)
   * `slug` (string, unique)
   * `category` (enum: `berita`, `pengumuman`)
   * `excerpt` (text, nullable)
   * `content` (longText)
   * `thumbnail` (string, nullable – path Supabase Storage)
   * `published_at` (timestamp, nullable)
   * `user_id` (FK -> `users.id`)
   * `timestamps`
3. **`study_programs`** (Program Studi)
   * `id` (PK)
   * `name` (string)
   * `slug` (string, unique)
   * `degree` (string: S1 / S2 / D4)
   * `description` (text)
   * `accreditation` (string, nullable)
   * `timestamps`
4. **`facilities`** (Fasilitas Kampus)
   * `id` (PK)
   * `name` (string)
   * `description` (text)
   * `image` (string, nullable – path Supabase Storage)
   * `timestamps`
5. **`researchers`** *(Modul Khusus – Dosen/Peneliti)*
   * `id` (PK)
   * `name` (string)
   * `nidn` (string, unique)
   * `expertise` (string – bidang keahlian/riset)
   * `email` (string, unique)
   * `photo` (string, nullable – path Supabase Storage)
   * `bio` (text, nullable)
   * `timestamps`
6. **`publications`** *(Modul Khusus – Publikasi & Riset)*
   * `id` (PK)
   * `researcher_id` (FK -> `researchers.id`, cascadeOnDelete)
   * `title` (string)
   * `slug` (string, unique)
   * `type` (enum: `jurnal`, `prosiding`, `buku`, `hki`)
   * `journal_name` (string, nullable)
   * `year` (year / integer)
   * `doi_url` (string, nullable)
   * `abstract` (text)
   * `timestamps`

---

### 7. Kriteria Selesai (Definition of Done)
* [ ] Semua halaman publik (Beranda, Berita, Prodi, Fasilitas, Riset & Publikasi dengan pencarian) dapat diakses tanpa login.
* [ ] Pencarian dan filter publikasi berjalan akurat di sisi server.
* [ ] Validasi input di sisi server aktif pada seluruh form CRUD admin.
* [ ] Paginasi aktif pada daftar publikasi dan berita, serta seluruh detail konten publik menggunakan slug unik.
* [ ] Tampilan responsif dan rapi pada ukuran layar **360 px (mobile)** dan **1366 px (desktop)**.
* [ ] Minimal **5 Feature Test** (`php artisan test`) lulus (*passed*):
  1. Halaman publik beranda dan daftar publikasi dapat diakses (HTTP 200).
  2. Fitur pencarian publikasi mengembalikan hasil yang sesuai.
  3. Tamu (belum login) diarahkan ke halaman login saat mengakses `/admin`.
  4. Admin dapat menambah/mengedit/menghapus data publikasi.
  5. **Editor ditolak (HTTP 403) saat mengakses halaman manajemen pengguna.**
* [ ] Migrasi database berhasil dijalankan di PostgreSQL Supabase (`php artisan migrate --seed`), Data API nonaktif, dan media tersimpan di Supabase Storage.
* [ ] Aplikasi ter-deploy di **Vercel** dan seluruh fitur publik maupun admin berjalan normal secara online.