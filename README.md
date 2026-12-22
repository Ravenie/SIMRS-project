# SIMRS - Sistem Informasi Manajemen Rumah Sakit

Aplikasi berbasis web untuk membantu pengelolaan administrasi dan pelayanan rumah sakit, mulai dari pengelolaan data pasien, pendaftaran, antrean, pemeriksaan, rekam medis, hingga laporan.

Project ini dikembangkan sebagai media pembelajaran dan portofolio pengembangan aplikasi web menggunakan framework CodeIgniter 4.

## Teknologi yang Digunakan

| Teknologi       | Keterangan                 |
| --------------- | -------------------------- |
| PHP 8.2         | Bahasa pemrograman backend |
| CodeIgniter 4   | Framework PHP              |
| MySQL / MariaDB | Database                   |
| Bootstrap 5.3.3 | Framework CSS              |
| Bootstrap Icons | Ikon antarmuka             |
| HTML5           | Struktur halaman           |
| CSS3            | Styling tampilan           |
| JavaScript      | Interaksi halaman          |
| Composer        | Dependency management      |

## Fitur Aplikasi

### 1. Dashboard

- Menampilkan ringkasan informasi rumah sakit.
- Statistik pasien dan kunjungan.
- Informasi antrean.
- Ringkasan aktivitas sistem.

### 2. Manajemen Pasien

- Menambahkan data pasien.
- Melihat detail pasien.
- Mengubah dan menghapus data pasien.
- Pencarian dan pagination.

### 3. Pendaftaran Pasien

- Melakukan pendaftaran kunjungan pasien.
- Menghubungkan pasien dengan layanan poli.
- Mengelola data pendaftaran.

### 4. Manajemen Antrean

- Mengelola nomor antrean pasien.
- Mengatur status antrean.
- Menampilkan antrean berdasarkan layanan.
- Mengelola proses antrean pasien.

### 5. Manajemen Dokter dan Poli

- Mengelola data dokter.
- Mengelola data poli.
- Mengatur jadwal praktik dokter.

### 6. Pemeriksaan

- Menampilkan pasien yang dipanggil untuk pemeriksaan.
- Menginput hasil pemeriksaan.
- Menghubungkan pemeriksaan dengan rekam medis.

### 7. Rekam Medis

- Menyimpan riwayat pemeriksaan pasien.
- Mencatat keluhan dan diagnosis.
- Mencatat tindakan dan catatan medis.
- Menyimpan tanda vital pasien.
- Melihat, mengubah, dan mencetak rekam medis.

### 8. Laporan

- Laporan kunjungan pasien.
- Laporan kinerja dokter.
- Filter laporan berdasarkan rentang tanggal dan poli.

### 9. Manajemen Pengguna dan Keamanan

- Login dan logout.
- Pengelolaan akun pengguna.
- Password menggunakan hashing.
- Pembatasan akses berdasarkan role.
- Pencatatan aktivitas pengguna (activity log).

## Hak Akses Pengguna

Aplikasi memiliki tiga tingkatan hak akses:

- **Admin:** Mengelola data master, pengguna, dan keseluruhan sistem.
- **Petugas Pendaftaran:** Mengelola data pasien, pendaftaran, dan antrean.
- **Petugas Poli:** Mengelola proses pemeriksaan dan rekam medis sesuai kewenangan.

## Screenshots

### Dashboard

![Dashboard 1](screenshots/Screenshot%202026-12-22%20114155.jpg)

![Dashboard 2](screenshots/Screenshot%202026-12-22%20114213.jpg)

### Manajemen Pasien

![Data Pasien](screenshots/Screenshot%202026-12-22%20114229.jpg)

![Data Pasien 2](screenshots/Screenshot%202026-12-22%20114244.jpg)

### Pendaftaran dan Antrean

![Pendaftaran](screenshots/Screenshot%202026-12-22%20114322.jpg)

![Antrean](screenshots/Screenshot%202026-12-22%20114308.jpg)

### Laporan

![Laporan Kunjungan Pasien](screenshots/Screenshot%202026-12-22%20114337.jpg)

![Laporan Kinerja Dokter](screenshots/Screenshot%202026-12-22%20114349.jpg)

### Pemeriksaan dan Rekam Medis

![Pemeriksaan](screenshots/Screenshot%202026-12-22%20114411.jpg)

![Rekam Medis](screenshots/Screenshot%202026-12-22%20114423.jpg)

### Data Master

![Data Poli](screenshots/Screenshot%202026-12-22%20114440.jpg)

![Data Dokter](screenshots/Screenshot%202026-12-22%20114455.jpg)

![Jadwal Dokter](screenshots/Screenshot%202026-12-22%20114509.jpg)

### Manajemen Pengguna

## Struktur Project

```text
SIMRS-project/
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Database/
│   ├── Filters/
│   ├── Helpers/
│   ├── Models/
│   └── Views/
├── public/
├── screenshots/
├── tests/
├── writable/
├── .gitignore
├── composer.json
├── composer.lock
├── env
├── LICENSE
├── README.md
└── spark
```

## Persyaratan Sistem

- PHP 8.2 atau versi yang kompatibel dengan dependency project.
- Composer.
- MySQL atau MariaDB.
- Apache Web Server.
- XAMPP atau lingkungan server PHP lainnya.

## Instalasi Project

### 1. Clone Repository

```bash
git clone https://github.com/Ravenie/SIMRS-project.git
```

### 2. Masuk ke Direktori Project

```bash
cd SIMRS-project
```

### 3. Install Dependency

```bash
composer install
```

### 4. Konfigurasi Environment

Salin file `env` menjadi `.env`, kemudian sesuaikan konfigurasi aplikasi.

Pada Windows, file dapat disalin secara manual melalui File Explorer.

### 5. Konfigurasi Database

Buat database MySQL atau MariaDB sesuai konfigurasi aplikasi.

Sesuaikan koneksi database pada file `.env` atau konfigurasi database aplikasi.

Impor struktur dan data awal database apabila sudah tersedia.

### 6. Jalankan Aplikasi

Aktifkan Apache dan MySQL melalui XAMPP.

Jalankan perintah:

```bash
php spark serve
```

Buka aplikasi melalui browser:

```text
http://localhost:8080
```

## Catatan Project

SIMRS ini merupakan project latihan dan portofolio pengembangan aplikasi web. Aplikasi belum ditujukan untuk penggunaan operasional rumah sakit secara nyata.

Data untuk demonstrasi harus menggunakan data dummy atau sintetis. Aplikasi belum diklaim memenuhi sertifikasi, standar keamanan, maupun regulasi integrasi sistem kesehatan untuk implementasi produksi.

## Pengembang

**Nathania Aurelia Priska, S.Kom**

Sarjana Teknik Informatika

Interested in:

- Web Development
- Information Systems
- Database Management
- Software Development

---

**Repository:** [Ravenie/SIMRS-project](https://github.com/Ravenie/SIMRS-project)
