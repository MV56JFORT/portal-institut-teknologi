# Prompt Desain UI/UX — Google Stitch
## Portal Institut Teknologi (Project #3)

Desain antarmuka web modern, bersih, akademik, dan responsif (desktop 1366px dan mobile 360px) untuk **Portal Institut Teknologi Alam Semesta 3**.

### Gaya Visual & Warna
- **Tema:** Akademik modern, teknologi, tepercaya, alam semesta, dan clean.
- **Palet Warna:** Biru tua/navy (`#0F2942`) sebagai warna primer, biru elektrik/cyan (`#0284C7`) sebagai aksen, latar belakang putih bersih (`#FFFFFF`) dan abu-abu sangat muda (`#F8FAFC`).
- **Tipografi:** Sans-serif modern yang mudah dibaca (seperti Inter atau Plus Jakarta Sans).

### Daftar Halaman yang Harus Dirancang

1. **Halaman Beranda (Home)**
   - **Navbar:** Logo institut, menu navigasi (Beranda, Berita, Program Studi, Fasilitas, Riset & Publikasi), dan tombol "Masuk Admin".
   - **Hero Section:** Headline utama institusi teknologi, subjudul singkat, tombol CTA utama "Jelajahi Riset & Publikasi" dan tombol sekunder "Lihat Program Studi".
   - **Sambutan Rektor:** Layout 2 kolom (foto rektor di kiri, kutipan sambutan & nama di kanan).
   - **Sorotan Riset & Publikasi Terbaru:** 3 kartu publikasi terbaru (badge jenis: Jurnal/Prosiding/HKI, judul, nama dosen peneliti, tahun) + tautan "Lihat Semua Publikasi".
   - **Berita & Pengumuman:** Grid 3 kolom kartu berita lengkap dengan gambar thumbnail, kategori, tanggal, dan judul.
   - **Visi & Misi:** Bagian ringkas dengan ikon.
   - **Program Studi & Fasilitas:** Grid kartu program studi (S1/D4/S2) dan sorotan laboratorium/fasilitas kampus.
   - **Footer:** Alamat kampus, kontak, tautan cepat, dan hak cipta.

2. **Halaman Riset & Publikasi Dosen (Modul Khusus)**
   - **Header & Search Bar:** Input pencarian besar ("Cari judul riset, nama dosen, atau kata kunci..."), dropdown filter **Tahun Terbit**, dropdown filter **Jenis Publikasi** (Semua, Jurnal, Prosiding, Buku, HKI), dan tombol "Cari".
   - **Tab / Toggle:** Pilihan tampilan antara "Daftar Publikasi" dan "Direktori Dosen/Peneliti".
   - **Daftar Publikasi:** Kartu horizontal yang bersih menampilkan badge jenis publikasi, judul riset, nama peneliti (dengan avatar/foto kecil), nama jurnal/penerbit, tahun, ringkasan abstrak 2 baris, dan tombol "Baca Detail". Dilengkapi paginasi di bagian bawah.
   - **Direktori Peneliti:** Grid kartu dosen menampilkan foto profil, nama, NIDN, bidang keahlian (tags), dan jumlah publikasi.

3. **Halaman Detail Publikasi**
   - Breadcrumb navigasi (`Beranda > Riset & Publikasi > Detail`).
   - Judul lengkap publikasi, badge jenis & tahun, kartu info penulis (foto, nama, bidang keahlian), abstrak lengkap, metadata (Nama Jurnal/Penerbit, Tautan DOI), dan tombol "Kembali ke Daftar".

4. **Halaman Berita & Pengumuman (Daftar & Detail)**
   - Grid artikel dengan filter tab (`Semua`, `Berita`, `Pengumuman`), paginasi, dan halaman baca artikel dengan gambar utama lebar dan tipografi yang nyaman dibaca.

5. **Halaman Login Admin**
   - Kartu login minimalis di tengah layar dengan logo institusi, input email, input password, dan tombol "Masuk".

6. **Dashboard Admin Panel (Responsive Sidebar Layout)**
   - **Sidebar:** Menu Dashboard, Berita & Pengumuman, Program Studi, Fasilitas, Dosen/Peneliti, Publikasi & Riset, Manajemen Pengguna (khusus Admin), dan Logout.
   - **Kartu Statistik:** Total Publikasi, Total Peneliti, Total Berita.
   - **Tabel CRUD Publikasi:** Kolom Judul, Peneliti, Jenis, Tahun, dan Aksi (Edit/Hapus), dilengkapi tombol "+ Tambah Publikasi" dan kotak pencarian.