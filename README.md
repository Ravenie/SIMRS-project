# SIMRS – Sistem Informasi Manajemen Rumah Sakit

Aplikasi berbasis web untuk simulasi pengelolaan operasional rumah sakit, mulai dari pendaftaran pasien hingga pemeriksaan dan pengelolaan rekam medis.

## Tentang Proyek

SIMRS merupakan proyek pengembangan aplikasi web yang dibuat sebagai sarana pembelajaran dan penerapan pengembangan Full Stack Web Development.

Aplikasi ini dirancang untuk membantu pengelolaan data pasien, pendaftaran kunjungan, antrean, pemeriksaan, rekam medis, serta penyajian laporan operasional rumah sakit.

## Teknologi yang Digunakan

- PHP 8.2
- CodeIgniter 4
- MySQL / MariaDB
- Bootstrap 5
- Bootstrap Icons
- HTML, CSS, dan JavaScript

## Fitur Utama

### 1. Dashboard
- Ringkasan statistik pasien dan kunjungan.
- Statistik antrean.
- Grafik pendaftaran.
- Riwayat aktivitas terbaru.

### 2. Manajemen Pasien
- Tambah, lihat, edit, dan hapus data pasien.
- Pencarian data pasien.
- Nomor rekam medis.

### 3. Pendaftaran dan Antrean
- Pendaftaran kunjungan pasien.
- Pembuatan nomor antrean otomatis.
- Pengelolaan status antrean.

### 4. Manajemen Dokter dan Poli
- Pengelolaan data dokter.
- Pengelolaan data poli.
- Pengaturan jadwal dokter.

### 5. Pemeriksaan dan Rekam Medis
- Pencatatan hasil pemeriksaan.
- Pencatatan tanda vital pasien.
- Diagnosis dan tindakan medis.
- Detail dan pencetakan rekam medis.

### 6. Laporan
- Laporan kunjungan pasien.
- Laporan kinerja dokter.
- Statistik dan visualisasi data.

### 7. Keamanan dan Aktivitas
- Login dan logout.
- Hak akses berdasarkan role pengguna.
- Pencatatan aktivitas pengguna.

## Hak Akses Pengguna

- Admin
- Petugas Pendaftaran
- Petugas Poli

## Instalasi Lokal

1. Clone repository:

   ```bash
   git clone https://github.com/Ravenie/SIMRS-project.git
   ```

2. Masuk ke direktori proyek:

   ```bash
   cd SIMRS-project
   ```

3. Install dependencies:

   ```bash
   composer install
   ```

4. Salin file `env` menjadi `.env`.

5. Sesuaikan konfigurasi database pada `.env`.

6. Buat database bernama `simrs_latihan` dan impor database proyek yang telah disiapkan.

7. Jalankan aplikasi:

   ```bash
   php spark serve
   ```

8. Buka aplikasi melalui:

   `http://localhost:8080`

## Status Proyek

Pengembangan fitur utama telah selesai. Proyek ini merupakan prototipe SIMRS untuk pembelajaran dan demonstrasi, bukan sistem yang telah disertifikasi untuk operasional rumah sakit.

## Catatan

Proyek menggunakan data dummy untuk kebutuhan pengujian dan demonstrasi. Jangan menggunakan atau mengunggah data pasien asli maupun informasi rahasia ke repository publik.

---

**SIMRS Project – Learning and Development**
