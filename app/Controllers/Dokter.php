<?php

namespace App\Controllers;

use App\Models\DokterModel;
use App\Models\PoliModel;

class Dokter extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $dokter = $db->table('dokter')
            ->select('dokter.*, poli.nama_poli, poli.kode_poli')
            ->join('poli', 'poli.id_poli = dokter.id_poli')
            ->orderBy('dokter.nama_dokter', 'ASC')
            ->get()
            ->getResultArray();

        $data = [
            'title' => 'Data Dokter',
            'activeMenu' => 'dokter',
            'dokter' => $dokter
        ];

        return view('dokter/index', $data);
    }

    public function tambah()
    {
        $poliModel = new PoliModel();

        return view('dokter/tambah', [
            'title' => 'Tambah Dokter',
            'activeMenu' => 'dokter',
            'poli' => $poliModel
                ->where('status', 'Aktif')
                ->findAll()
        ]);
    }

    public function simpan()
    {
        $rules = [
            'nama_dokter' => 'required|min_length[3]|max_length[100]',
            'id_poli' => 'required|integer',
            'jenis_kelamin' => 'required|in_list[Laki-laki,Perempuan]',
            'status' => 'required|in_list[Aktif,Tidak Aktif]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $poliModel = new PoliModel();
        $poli = $poliModel->find($this->request->getPost('id_poli'));

        if (!$poli || $poli['status'] !== 'Aktif') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Poli tidak tersedia atau tidak aktif.');
        }

        $dokterModel = new DokterModel();

        $dokterModel->insert([
            'id_poli' => $poli['id_poli'],
            'nama_dokter' => trim($this->request->getPost('nama_dokter')),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'no_hp' => trim($this->request->getPost('no_hp')),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/dokter')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $dokterModel = new DokterModel();
        $poliModel = new PoliModel();

        $dokter = $dokterModel->find($id);

        if (!$dokter) {
            return redirect()->to('/dokter')
                ->with('error', 'Data dokter tidak ditemukan.');
        }

        $poli = $poliModel
            ->groupStart()
                ->where('status', 'Aktif')
                ->orWhere('id_poli', $dokter['id_poli'])
            ->groupEnd()
            ->findAll();

        return view('dokter/edit', [
            'title' => 'Edit Dokter',
            'activeMenu' => 'dokter',
            'dokter' => $dokter,
            'poli' => $poli
        ]);
    }

    public function update($id)
    {
        $dokterModel = new DokterModel();
        $poliModel = new PoliModel();

        $dokter = $dokterModel->find($id);

        if (!$dokter) {
            return redirect()->to('/dokter')
                ->with('error', 'Data dokter tidak ditemukan.');
        }

        $rules = [
            'nama_dokter' => 'required|min_length[3]|max_length[100]',
            'id_poli' => 'required|integer',
            'jenis_kelamin' => 'required|in_list[Laki-laki,Perempuan]',
            'status' => 'required|in_list[Aktif,Tidak Aktif]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $poli = $poliModel->find($this->request->getPost('id_poli'));

        if (!$poli || (
            $poli['status'] !== 'Aktif' &&
            (int) $poli['id_poli'] !== (int) $dokter['id_poli']
        )) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Poli tidak tersedia atau tidak aktif.');
        }

        $dokterModel->update($id, [
            'id_poli' => $poli['id_poli'],
            'nama_dokter' => trim($this->request->getPost('nama_dokter')),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'no_hp' => trim($this->request->getPost('no_hp')),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/dokter')
            ->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $dokterModel = new DokterModel();

        $dokter = $dokterModel->find($id);

        if (!$dokter) {
            return redirect()->to('/dokter')
                ->with('error', 'Data dokter tidak ditemukan.');
        }

        $dokterModel->delete($id);

        return redirect()->to('/dokter')
            ->with('success', 'Data dokter berhasil dihapus.');
    }
}
