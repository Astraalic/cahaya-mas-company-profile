# Company Profile & Admin CMS — PT Cahaya Mas Tbk

Aplikasi web **Company Profile Multi-Page** beserta **Content Management System (CMS) Admin** dan fitur **Export Laporan PDF** yang dibangun menggunakan framework **Laravel** untuk memenuhi tugas Ujian Akhir Semester (UAS).

## Identitas Mahasiswa
- **Nama:** Ibnu Fayi Defci Putra
- **NIM:** 251011700507
- **Kelas:** 03SIFE004
- **Program Studi:** Sistem Informasi — Universitas Pamulang (UNPAM)

## Fitur Utama
1. **Halaman Publik (Multi-Page):**
   - **Beranda (`/`):** Hero section korporasi, ringkasan unit bisnis unggulan, dan berita terbaru.
   - **Profil Perusahaan (`/profil`):** Sejarah singkat, visi, misi, serta informasi kantor pusat.
   - **Produk & Layanan (`/produk`):** Katalog unit bisnis dan solusi PT Cahaya Mas Tbk.
   - **Berita & Siaran Pers (`/berita`):** Publikasi kegiatan dan pencapaian korporasi.
   - **Galeri Kegiatan (`/galeri`):** Dokumentasi operasional, CSR, dan fasilitas perusahaan.
2. **Backend Admin CMS (`/admin/dashboard`):**
   - Autentikasi Admin dengan proteksi `admin` middleware.
   - Dashboard ringkasan statistik entitas (Produk, Berita, Galeri).
   - Manajemen CRUD lengkap dengan upload gambar untuk **Profil Perusahaan**, **Produk & Layanan**, **Artikel/Berita**, dan **Galeri Kegiatan**.
   - **Export Laporan PDF (`/admin/products/export-pdf`):** Cetak katalog produk korporasi menggunakan `barryvdh/laravel-dompdf`.

## Akun Demo Admin
- **URL Login:** `http://127.0.0.1:8000/login`
- **Email:** `admin@cahayamas.co.id`
- **Password:** `admin123`

## Cara Instalasi & Menjalankan Lokal
1. Clone repository ini:
   ```bash
   git clone [https://github.com/Astraalic/cahaya-mas-company.git](https://github.com/Astraalic/cahaya-mas-company.git)
   cd cahaya-mas-company