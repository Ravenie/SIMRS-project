<?php

namespace App\Controllers;

use App\Models\PendaftaranModel;
use App\Models\PasienModel;

class Pendaftaran extends BaseController
{
    public function __construct()
    {
        helper('aktivitas');
    }

    public function index()
    {
        $model = new PendaftaranModel();

        $data['pendaftaran'] = $model
            ->select('pendaftaran.*, pasien.nama_pasien, pasien.no_rm')
            ->join('pasien', 'pasien.id_pasien = pendaftaran.id_pasien')
            ->orderBy('id_pendaftaran', 'DESC')
            ->findAll();

        $data['title'] = 'Data Pendaftaran';
        $data['activeMenu'] = 'pendaftaran';

        return view('pendaftaran/index', $data);
    }

    public function tambah()
    {
        $pasienModel = new PasienModel();

        $data['pasien'] = $pasienModel->findAll();
        $data['title'] = 'Tambah Pendaftaran';
        $data['activeMenu'] = 'pendaftaran';

        return view('pendaftaran/tambah', $data);
    }

    public function simpan()
    {
        $model = new PendaftaranModel();

        $aturan = [
            'id_pasien' => 'required',
            'tanggal_kunjungan' => 'required',
            'jenis_layanan' => 'required'
        ];

        if (!$this->validate($aturan)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $terakhir = $model
            ->orderBy('id_pendaftaran', 'DESC')
            ->first();

        $nomorBaru = $terakhir
            ? (int) $terakhir['id_pendaftaran'] + 1
            : 1;

        $noPendaftaran = 'REG' . date('Ymd') .
            str_pad($nomorBaru, 4, '0', STR_PAD_LEFT);

        $idPasien = $this->request->getPost('id_pasien');
        $jenisLayanan = $this->request->getPost('jenis_layanan');

        $tersimpan = $model->save([
            'no_pendaftaran' => $noPendaftaran,
            'id_pasien' => $idPasien,
            'tanggal_kunjungan' => $this->request->getPost('tanggal_kunjungan'),
            'jenis_layanan' => $jenisLayanan,
            'status_pendaftaran' => 'Menunggu'
        ]);

        if ($tersimpan) {
            catat_aktivitas(
                'Pendaftaran Pasien',
                'Pendaftaran ' . $noPendaftaran .
                ' untuk layanan ' . $jenisLayanan .
                ' berhasil dibuat dengan status Menunggu.'
            );

            return redirect()->to('/pendaftaran')
                ->with('success', 'Pendaftaran pasien berhasil disimpan.');
        }

        return redirect()->back()
            ->withInput()
            ->with('error', 'Pendaftaran gagal disimpan.');
    }

    public function updateStatus($id)
    {
        $model = new PendaftaranModel();

        $status = $this->request->getPost('status_pendaftaran');

        $statusValid = ['Menunggu', 'Diproses', 'Selesai', 'Batal'];

        if (!in_array($status, $statusValid, true)) {
            return redirect()->back()
                ->with('error', 'Status pendaftaran tidak valid.');
        }

        $pendaftaran = $model->find($id);

        if (!$pendaftaran) {
            return redirect()->back()
                ->with('error', 'Data pendaftaran tidak ditemukan.');
        }

        $berhasil = $model->update($id, [
            'status_pendaftaran' => $status
        ]);

        if ($berhasil) {
            catat_aktivitas(
                'Perubahan Status Pendaftaran',
                'Status pendaftaran ' . $pendaftaran['no_pendaftaran'] .
                ' diubah menjadi ' . $status . '.'
            );

            return redirect()->to('/pendaftaran')
                ->with('success', 'Status pendaftaran berhasil diperbarui.');
        }

        return redirect()->back()
            ->with('error', 'Gagal memperbarui status pendaftaran.');
    }
}
