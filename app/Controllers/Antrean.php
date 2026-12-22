<?php

namespace App\Controllers;

use App\Models\AntreanModel;
use App\Models\PendaftaranModel;

class Antrean extends BaseController
{
    public function __construct()
    {
        helper('aktivitas');
    }

    // MENAMPILKAN DAFTAR ANTREAN
    public function index()
    {
        $model = new AntreanModel();

        $data['antrean'] = $model
            ->select('antrean.*, pendaftaran.no_pendaftaran, pasien.no_rm, pasien.nama_pasien, pendaftaran.jenis_layanan')
            ->join(
                'pendaftaran',
                'pendaftaran.id_pendaftaran = antrean.id_pendaftaran'
            )
            ->join(
                'pasien',
                'pasien.id_pasien = pendaftaran.id_pasien'
            )
            ->orderBy('antrean.id_antrean', 'DESC')
            ->findAll();

        $data['title'] = 'Antrean Pasien';
        $data['activeMenu'] = 'antrean';

        return view('antrean/index', $data);
    }

    // MEMBUAT NOMOR ANTREAN
    public function buat($id)
    {
        $pendaftaranModel = new PendaftaranModel();
        $antreanModel = new AntreanModel();

        $pendaftaran = $pendaftaranModel->find($id);

        if (!$pendaftaran) {
            return redirect()->to('/pendaftaran')
                ->with('error', 'Data pendaftaran tidak ditemukan.');
        }

        if ($pendaftaran['status_pendaftaran'] != 'Selesai') {
            return redirect()->to('/pendaftaran')
                ->with('error', 'Pendaftaran harus diselesaikan terlebih dahulu.');
        }

        $sudahAda = $antreanModel
            ->where('id_pendaftaran', $id)
            ->first();

        if ($sudahAda) {
            return redirect()->to('/antrean')
                ->with('error', 'Antrean untuk pendaftaran ini sudah dibuat.');
        }

        $tanggal = $pendaftaran['tanggal_kunjungan'];
        $layanan = $pendaftaran['jenis_layanan'];

        $prefix = [
            'Poli Umum' => 'U',
            'Poli Gigi' => 'G',
            'Poli Anak' => 'AN',
            'Poli Penyakit Dalam' => 'D',
            'IGD' => 'I'
        ];

        $kode = $prefix[$layanan] ?? 'X';

        $jumlah = $antreanModel
            ->join(
                'pendaftaran',
                'pendaftaran.id_pendaftaran = antrean.id_pendaftaran'
            )
            ->where('antrean.tanggal_antrean', $tanggal)
            ->where('pendaftaran.jenis_layanan', $layanan)
            ->countAllResults();

        $nomor = $kode . str_pad($jumlah + 1, 3, '0', STR_PAD_LEFT);

        $berhasil = $antreanModel->insert([
            'id_pendaftaran' => $id,
            'nomor_antrean' => $nomor,
            'tanggal_antrean' => $tanggal,
            'status_antrean' => 'Menunggu'
        ]);

        if ($berhasil !== false) {
            catat_aktivitas(
                'Pembuatan Antrean',
                'Nomor antrean ' . $nomor .
                ' untuk layanan ' . $layanan .
                ' berhasil dibuat dengan status Menunggu.'
            );

            return redirect()->to('/antrean')
                ->with('success', 'Nomor antrean berhasil dibuat: ' . $nomor);
        }

        return redirect()->to('/antrean')
            ->with('error', 'Gagal membuat nomor antrean.');
    }

    // MEMPERBARUI STATUS ANTREAN
    public function updateStatus($id)
    {
        $status = $this->request->getPost('status_antrean');

        $statusValid = [
            'Menunggu',
            'Dipanggil',
            'Selesai',
            'Batal'
        ];

        if (!in_array($status, $statusValid, true)) {
            return redirect()->to('/antrean')
                ->with('error', 'Status antrean tidak valid.');
        }

        $model = new AntreanModel();

        $antrean = $model->find($id);

        if (!$antrean) {
            return redirect()->to('/antrean')
                ->with('error', 'Data antrean tidak ditemukan.');
        }

        $berhasil = $model->update($id, [
            'status_antrean' => $status
        ]);

        if ($berhasil) {
            catat_aktivitas(
                'Perubahan Status Antrean',
                'Status nomor antrean ' .
                $antrean['nomor_antrean'] .
                ' diubah dari ' .
                $antrean['status_antrean'] .
                ' menjadi ' . $status . '.'
            );

            return redirect()->to('/antrean')
                ->with('success', 'Status antrean berhasil diperbarui.');
        }

        return redirect()->to('/antrean')
            ->with('error', 'Gagal memperbarui status antrean.');
    }

    // MENGHAPUS ANTREAN SELESAI
    public function hapus($id)
    {
        $model = new AntreanModel();

        $antrean = $model->find($id);

        if (!$antrean) {
            return redirect()->to('/antrean')
                ->with('error', 'Data antrean tidak ditemukan.');
        }

        if ($antrean['status_antrean'] !== 'Selesai') {
            return redirect()->to('/antrean')
                ->with('error', 'Hanya antrean selesai yang dapat dihapus.');
        }

        // PERIKSA RELASI DENGAN REKAM MEDIS
        $db = \Config\Database::connect();

        $rekamMedisTerhubung = $db->table('rekam_medis')
            ->where('id_antrean', $id)
            ->countAllResults();

        // JIKA MASIH TERHUBUNG, JANGAN HAPUS
        if ($rekamMedisTerhubung > 0) {
            return redirect()->to('/antrean')
                ->with(
                    'error',
                    'Antrean tidak dapat dihapus karena sudah terhubung dengan rekam medis. Riwayat pemeriksaan harus tetap dipertahankan.'
                );
        }

        // HAPUS ANTREAN
        $berhasil = $model->delete($id);

        if ($berhasil) {
            catat_aktivitas(
                'Penghapusan Antrean',
                'Nomor antrean ' .
                $antrean['nomor_antrean'] .
                ' yang telah selesai berhasil dihapus.'
            );

            return redirect()->to('/antrean')
                ->with('success', 'Antrean selesai berhasil dihapus.');
        }

        return redirect()->to('/antrean')
            ->with('error', 'Gagal menghapus antrean.');
    }
}
