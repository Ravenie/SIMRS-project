
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// LOGIN
$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// HALAMAN UTAMA
$routes->get('/', 'Home::index', [
    'filter' => ['auth', 'role:Admin,Petugas Pendaftaran,Petugas Poli']
]);

// DATA PASIEN
$routes->group('pasien', [
    'filter' => ['auth', 'role:Admin,Petugas Pendaftaran,Petugas Poli']
], static function ($routes) {
    $routes->get('/', 'Pasien::index');
    $routes->get('tambah', 'Pasien::tambah');
    $routes->post('simpan', 'Pasien::simpan');
    $routes->get('edit/(:num)', 'Pasien::edit/$1');
    $routes->post('update/(:num)', 'Pasien::update/$1');
    $routes->get('hapus/(:num)', 'Pasien::hapus/$1');
    $routes->get('detail/(:num)', 'Pasien::detail/$1');
});

// PENDAFTARAN
$routes->group('pendaftaran', [
    'filter' => ['auth', 'role:Admin,Petugas Pendaftaran']
], static function ($routes) {
    $routes->get('/', 'Pendaftaran::index');
    $routes->get('tambah', 'Pendaftaran::tambah');
    $routes->post('simpan', 'Pendaftaran::simpan');
    $routes->post('update-status/(:num)', 'Pendaftaran::updateStatus/$1');
});

// ANTREAN
$routes->group('antrean', [
    'filter' => ['auth', 'role:Admin,Petugas Pendaftaran,Petugas Poli']
], static function ($routes) {
    $routes->get('/', 'Antrean::index');
    $routes->get('buat/(:num)', 'Antrean::buat/$1');
    $routes->post('update-status/(:num)', 'Antrean::updateStatus/$1');
    $routes->post('hapus/(:num)', 'Antrean::hapus/$1');
});

// KELOLA PENGGUNA - KHUSUS ADMIN
$routes->group('pengguna', [
    'filter' => ['auth', 'role:Admin']
], static function ($routes) {
    $routes->get('/', 'Pengguna::index');
    $routes->get('tambah', 'Pengguna::tambah');
    $routes->post('simpan', 'Pengguna::simpan');
    $routes->get('edit/(:num)', 'Pengguna::edit/$1');
    $routes->post('update/(:num)', 'Pengguna::update/$1');
    $routes->post('hapus/(:num)', 'Pengguna::hapus/$1');
});

// MASTER DATA POLI - KHUSUS ADMIN
$routes->group('poli', [
    'filter' => ['auth', 'role:Admin']
], static function ($routes) {
    $routes->get('/', 'Poli::index');
    $routes->get('tambah', 'Poli::tambah');
    $routes->post('simpan', 'Poli::simpan');
    $routes->get('edit/(:num)', 'Poli::edit/$1');
    $routes->post('update/(:num)', 'Poli::update/$1');
    $routes->post('hapus/(:num)', 'Poli::hapus/$1');
});

// MASTER DATA DOKTER - KHUSUS ADMIN
$routes->group('dokter', [
    'filter' => ['auth', 'role:Admin']
], static function ($routes) {
    $routes->get('/', 'Dokter::index');
    $routes->get('tambah', 'Dokter::tambah');
    $routes->post('simpan', 'Dokter::simpan');
    $routes->get('edit/(:num)', 'Dokter::edit/$1');
    $routes->post('update/(:num)', 'Dokter::update/$1');
    $routes->post('hapus/(:num)', 'Dokter::hapus/$1');
});

// REKAM MEDIS
$routes->group('rekam-medis', [
    'filter' => ['auth', 'role:Admin,Petugas Poli']
], static function ($routes) {
    $routes->get('/', 'RekamMedis::index');
    $routes->get('tambah', 'RekamMedis::tambah');
    $routes->post('simpan', 'RekamMedis::simpan');
    $routes->get('detail/(:num)', 'RekamMedis::detail/$1');
    $routes->get('edit/(:num)', 'RekamMedis::edit/$1');
    $routes->post('update/(:num)', 'RekamMedis::update/$1');
    $routes->get('cetak/(:num)', 'RekamMedis::cetak/$1');
});

// JADWAL DOKTER - ADMIN
$routes->group('jadwal-dokter', [
    'filter' => ['auth', 'role:Admin']
], static function ($routes) {
    $routes->get('/', 'JadwalDokter::index');
    $routes->get('tambah', 'JadwalDokter::tambah');
    $routes->post('simpan', 'JadwalDokter::simpan');
    $routes->get('edit/(:num)', 'JadwalDokter::edit/$1');
    $routes->post('update/(:num)', 'JadwalDokter::update/$1');
    $routes->post('hapus/(:num)', 'JadwalDokter::hapus/$1');
});

// LAPORAN SIMRS
$routes->group('laporan', [
    'filter' => ['auth', 'role:Admin,Petugas Pendaftaran']
], static function ($routes) {
    $routes->get('kunjungan', 'Laporan::kunjungan');
    $routes->get('kinerja-dokter', 'Laporan::kinerjaDokter');
});


// PEMERIKSAAN PASIEN
$routes->group('pemeriksaan', [
    'filter' => ['auth', 'role:Admin,Petugas Poli']
], static function ($routes) {
    $routes->get('/', 'Pemeriksaan::index');
    $routes->get('tambah/(:num)', 'Pemeriksaan::tambah/$1');
    $routes->post('simpan', 'Pemeriksaan::simpan');
});
