<?php

namespace App\Controllers;

use App\Models\RekamMedisModel;
use App\Models\PasienModel;
use App\Models\DokterModel;

class RekamMedis extends BaseController
{
    public function __construct()
    {
        helper('aktivitas');
    }

    // MENAMPILKAN DAFTAR DAN PENCARIAN REKAM MEDIS
    public function index()
    {
        $db = \Config\Database::connect();

        $keyword = trim($this->request->getGet('keyword') ?? '');

        $builder = $db->table('rekam_medis')
            ->select('
                rekam_medis.*,
                pasien.no_rm,
                pasien.nama_pasien,
                dokter.nama_dokter,
                poli.nama_poli
            ')
            ->join('pasien', 'pasien.id_pasien = rekam_medis.id_pasien')
            ->join('dokter', 'dokter.id_dokter = rekam_medis.id_dokter')
            ->join('poli', 'poli.id_poli = dokter.id_poli');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('pasien.no_rm', $keyword)
                ->orLike('pasien.nama_pasien', $keyword)
                ->orLike('dokter.nama_dokter', $keyword)
                ->orLike('rekam_medis.diagnosis', $keyword)
                ->groupEnd();
        }

        $rekamMedis = $builder
            ->orderBy('rekam_medis.tanggal_pemeriksaan', 'DESC')
            ->get()
            ->getResultArray();

        return view('rekam_medis/index', [
            'title' => 'Rekam Medis',
            'activeMenu' => 'rekam_medis',
            'rekamMedis' => $rekamMedis,
            'keyword' => $keyword
        ]);
    }

    // MENAMPILKAN FORM TAMBAH REKAM MEDIS
    public function tambah()
    {
        $pasienModel = new PasienModel();
        $dokterModel = new DokterModel();

        return view('rekam_medis/tambah', [
            'title' => 'Tambah Rekam Medis',
            'activeMenu' => 'rekam_medis',
            'pasien' => $pasienModel
                ->orderBy('nama_pasien', 'ASC')
                ->findAll(),
            'dokter' => $dokterModel
                ->where('status', 'Aktif')
                ->orderBy('nama_dokter', 'ASC')
                ->findAll()
        ]);
    }

    // MENYIMPAN REKAM MEDIS
    public function simpan()
    {
        $rules = [
            'id_pasien' => 'required|integer',
            'id_dokter' => 'required|integer',
            'keluhan' => 'required',
            'diagnosis' => 'required',
            'suhu' => 'permit_empty|decimal',
            'berat_badan' => 'permit_empty|decimal',
            'tinggi_badan' => 'permit_empty|decimal'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $pasienModel = new PasienModel();
        $dokterModel = new DokterModel();

        $pasien = $pasienModel->find(
            $this->request->getPost('id_pasien')
        );

        $dokter = $dokterModel->find(
            $this->request->getPost('id_dokter')
        );

        if (!$pasien || !$dokter || $dokter['status'] !== 'Aktif') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Pasien atau dokter tidak valid.');
        }

        $model = new RekamMedisModel();

        $idRekamMedis = $model->insert([
            'id_pasien' => $pasien['id_pasien'],
            'id_dokter' => $dokter['id_dokter'],
            'tanggal_pemeriksaan' => date('Y-m-d H:i:s'),
            'keluhan' => trim($this->request->getPost('keluhan')),
            'tekanan_darah' => trim($this->request->getPost('tekanan_darah') ?? ''),
            'suhu' => $this->request->getPost('suhu') ?: null,
            'berat_badan' => $this->request->getPost('berat_badan') ?: null,
            'tinggi_badan' => $this->request->getPost('tinggi_badan') ?: null,
            'diagnosis' => trim($this->request->getPost('diagnosis')),
            'tindakan' => trim($this->request->getPost('tindakan') ?? ''),
            'catatan' => trim($this->request->getPost('catatan') ?? '')
        ]);

        if ($idRekamMedis) {
            catat_aktivitas(
                'Rekam Medis Ditambahkan',
                'Rekam medis pasien ' . $pasien['nama_pasien'] .
                ' dengan nomor RM ' . $pasien['no_rm'] .
                ' berhasil ditambahkan oleh dokter ' .
                $dokter['nama_dokter'] . '.'
            );
        }

        return redirect()->to('/rekam-medis')
            ->with('success', 'Rekam medis berhasil disimpan.');
    }

    // MENAMPILKAN FORM EDIT REKAM MEDIS
    public function edit($id)
    {
        $db = \Config\Database::connect();

        $rekamMedis = $db->table('rekam_medis')
            ->select('
                rekam_medis.*,
                pasien.no_rm,
                pasien.nama_pasien
            ')
            ->join(
                'pasien',
                'pasien.id_pasien = rekam_medis.id_pasien'
            )
            ->where('rekam_medis.id_rekam_medis', $id)
            ->get()
            ->getRowArray();

        if (!$rekamMedis) {
            return redirect()->to('/rekam-medis')
                ->with('error', 'Data rekam medis tidak ditemukan.');
        }

        $dokter = $db->table('dokter')
            ->select('dokter.*, poli.nama_poli')
            ->join('poli', 'poli.id_poli = dokter.id_poli')
            ->groupStart()
                ->where('dokter.status', 'Aktif')
                ->orWhere('dokter.id_dokter', $rekamMedis['id_dokter'])
            ->groupEnd()
            ->orderBy('dokter.nama_dokter', 'ASC')
            ->get()
            ->getResultArray();

        return view('rekam_medis/edit', [
            'title' => 'Edit Rekam Medis',
            'activeMenu' => 'rekam_medis',
            'rekamMedis' => $rekamMedis,
            'dokter' => $dokter
        ]);
    }

    // MEMPERBARUI REKAM MEDIS
    public function update($id)
    {
        $model = new RekamMedisModel();

        $rekamMedis = $model->find($id);

        if (!$rekamMedis) {
            return redirect()->to('/rekam-medis')
                ->with('error', 'Data rekam medis tidak ditemukan.');
        }

        $rules = [
            'id_dokter' => 'required|integer',
            'keluhan' => 'required',
            'diagnosis' => 'required',
            'suhu' => 'permit_empty|decimal',
            'berat_badan' => 'permit_empty|decimal',
            'tinggi_badan' => 'permit_empty|decimal'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();

        $idDokter = $this->request->getPost('id_dokter');

        $dokter = $db->table('dokter')
            ->where('id_dokter', $idDokter)
            ->groupStart()
                ->where('status', 'Aktif')
                ->orWhere('id_dokter', $rekamMedis['id_dokter'])
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (!$dokter) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Dokter tidak valid atau tidak aktif.');
        }

        $berhasil = $model->update($id, [
            'id_dokter' => $dokter['id_dokter'],
            'keluhan' => trim($this->request->getPost('keluhan')),
            'tekanan_darah' => trim($this->request->getPost('tekanan_darah') ?? ''),
            'suhu' => $this->request->getPost('suhu') ?: null,
            'berat_badan' => $this->request->getPost('berat_badan') ?: null,
            'tinggi_badan' => $this->request->getPost('tinggi_badan') ?: null,
            'diagnosis' => trim($this->request->getPost('diagnosis')),
            'tindakan' => trim($this->request->getPost('tindakan') ?? ''),
            'catatan' => trim($this->request->getPost('catatan') ?? '')
        ]);

        if ($berhasil) {
            $pasien = (new PasienModel())->find($rekamMedis['id_pasien']);

            catat_aktivitas(
                'Rekam Medis Diperbarui',
                'Rekam medis pasien ' .
                ($pasien['nama_pasien'] ?? 'Tidak diketahui') .
                ' dengan nomor RM ' .
                ($pasien['no_rm'] ?? '-') .
                ' berhasil diperbarui.'
            );
        }

        return redirect()->to('/rekam-medis')
            ->with('success', 'Rekam medis berhasil diperbarui.');
    }

    // MENAMPILKAN HALAMAN CETAK REKAM MEDIS
    public function cetak($id)
    {
        $db = \Config\Database::connect();

        $rekamMedis = $db->table('rekam_medis')
            ->select('
                rekam_medis.*,
                pasien.no_rm,
                pasien.nama_pasien,
                pasien.jenis_kelamin,
                pasien.tanggal_lahir,
                pasien.alamat,
                dokter.nama_dokter,
                poli.nama_poli
            ')
            ->join('pasien', 'pasien.id_pasien = rekam_medis.id_pasien')
            ->join('dokter', 'dokter.id_dokter = rekam_medis.id_dokter')
            ->join('poli', 'poli.id_poli = dokter.id_poli')
            ->where('rekam_medis.id_rekam_medis', $id)
            ->get()
            ->getRowArray();

        if (!$rekamMedis) {
            return redirect()->to('/rekam-medis')
                ->with('error', 'Data rekam medis tidak ditemukan.');
        }

        catat_aktivitas(
            'Rekam Medis Dicetak',
            'Halaman cetak rekam medis pasien ' .
            $rekamMedis['nama_pasien'] .
            ' dengan nomor RM ' .
            $rekamMedis['no_rm'] .
            ' dibuka.'
        );

        return view('rekam_medis/cetak', [
            'rekamMedis' => $rekamMedis
        ]);
    }

    // MENAMPILKAN DETAIL REKAM MEDIS
    public function detail($id)
    {
        $db = \Config\Database::connect();

        $rekamMedis = $db->table('rekam_medis')
            ->select('
                rekam_medis.*,
                pasien.no_rm,
                pasien.nama_pasien,
                pasien.jenis_kelamin,
                pasien.tanggal_lahir,
                pasien.alamat,
                dokter.nama_dokter,
                poli.nama_poli
            ')
            ->join('pasien', 'pasien.id_pasien = rekam_medis.id_pasien')
            ->join('dokter', 'dokter.id_dokter = rekam_medis.id_dokter')
            ->join('poli', 'poli.id_poli = dokter.id_poli')
            ->where('rekam_medis.id_rekam_medis', $id)
            ->get()
            ->getRowArray();

        if (!$rekamMedis) {
            return redirect()->to('/rekam-medis')
                ->with('error', 'Data rekam medis tidak ditemukan.');
        }

        return view('rekam_medis/detail', [
            'title' => 'Detail Rekam Medis',
            'activeMenu' => 'rekam_medis',
            'rekamMedis' => $rekamMedis
        ]);
    }
}
