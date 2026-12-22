<?php

namespace App\Controllers;

use App\Models\PoliModel;

class Poli extends BaseController
{
    public function index()
    {
        $model = new PoliModel();

        $data = [
            'title' => 'Data Poli',
            'activeMenu' => 'poli',
            'poli' => $model->findAll()
        ];

        return view('poli/index', $data);
    }

    public function tambah()
    {
        return view('poli/tambah', [
            'title' => 'Tambah Poli',
            'activeMenu' => 'poli'
        ]);
    }

    public function simpan()
    {
        $model = new PoliModel();

        $kode = strtoupper(trim($this->request->getPost('kode_poli')));

        if ($model->where('kode_poli', $kode)->first()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kode poli sudah digunakan.');
        }

        $model->insert([
            'kode_poli' => $kode,
            'nama_poli' => trim($this->request->getPost('nama_poli')),
            'lokasi' => trim($this->request->getPost('lokasi')),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/poli')
            ->with('success', 'Data poli berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $model = new PoliModel();
        $poli = $model->find($id);

        if (!$poli) {
            return redirect()->to('/poli')
                ->with('error', 'Data poli tidak ditemukan.');
        }

        return view('poli/edit', [
            'title' => 'Edit Poli',
            'activeMenu' => 'poli',
            'poli' => $poli
        ]);
    }

    public function update($id)
    {
        $model = new PoliModel();
        $poli = $model->find($id);

        if (!$poli) {
            return redirect()->to('/poli')
                ->with('error', 'Data poli tidak ditemukan.');
        }

        $kode = strtoupper(trim($this->request->getPost('kode_poli')));

        $duplikat = $model
            ->where('kode_poli', $kode)
            ->where('id_poli !=', $id)
            ->first();

        if ($duplikat) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kode poli sudah digunakan.');
        }

        $model->update($id, [
            'kode_poli' => $kode,
            'nama_poli' => trim($this->request->getPost('nama_poli')),
            'lokasi' => trim($this->request->getPost('lokasi')),
            'status' => $this->request->getPost('status')
        ]);

        return redirect()->to('/poli')
            ->with('success', 'Data poli berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $model = new PoliModel();
        $poli = $model->find($id);

        if (!$poli) {
            return redirect()->to('/poli')
                ->with('error', 'Data poli tidak ditemukan.');
        }

        // Poli yang sudah digunakan dokter tidak boleh dihapus.
        $db = \Config\Database::connect();

        $digunakan = $db->table('dokter')
            ->where('id_poli', $id)
            ->countAllResults();

        if ($digunakan > 0) {
            return redirect()->to('/poli')
                ->with('error', 'Poli masih digunakan oleh data dokter. Nonaktifkan saja.');
        }

        $model->delete($id);

        return redirect()->to('/poli')
            ->with('success', 'Data poli berhasil dihapus.');
    }
}
