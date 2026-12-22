<?php

namespace App\Controllers;

use App\Models\JadwalDokterModel;
use App\Models\DokterModel;

class JadwalDokter extends BaseController
{
    protected $jadwalModel;
    protected $dokterModel;

    public function __construct()
    {
        $this->jadwalModel = new JadwalDokterModel();
        $this->dokterModel = new DokterModel();
    }

    // Menampilkan seluruh jadwal dokter
    public function index()
    {
        $db = \Config\Database::connect();

        $jadwal = $db->table('jadwal_dokter')
            ->select('
                jadwal_dokter.*,
                dokter.nama_dokter,
                poli.nama_poli
            ')
            ->join(
                'dokter',
                'dokter.id_dokter = jadwal_dokter.id_dokter'
            )
            ->join(
                'poli',
                'poli.id_poli = dokter.id_poli'
            )
            ->orderBy('jadwal_dokter.hari', 'ASC')
            ->orderBy('jadwal_dokter.jam_mulai', 'ASC')
            ->get()
            ->getResultArray();

        return view('jadwal_dokter/index', [
            'title' => 'Jadwal Praktik Dokter',
            'activeMenu' => 'jadwal_dokter',
            'jadwal' => $jadwal
        ]);
    }

    // Form tambah jadwal
    public function tambah()
    {
        $dokter = $this->dokterModel
            ->where('status', 'Aktif')
            ->orderBy('nama_dokter', 'ASC')
            ->findAll();

        return view('jadwal_dokter/tambah', [
            'title' => 'Tambah Jadwal Dokter',
            'activeMenu' => 'jadwal_dokter',
            'dokter' => $dokter
        ]);
    }

    // Simpan jadwal
    public function simpan()
    {
        $data = $this->request->getPost();

        if (
            empty($data['id_dokter']) ||
            empty($data['hari']) ||
            empty($data['jam_mulai']) ||
            empty($data['jam_selesai'])
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib harus diisi.');
        }

        if ($data['jam_mulai'] >= $data['jam_selesai']) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jam selesai harus setelah jam mulai.');
        }

        $this->jadwalModel->insert([
            'id_dokter' => $data['id_dokter'],
            'hari' => $data['hari'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
            'status' => $data['status'] ?? 'Aktif',
            'keterangan' => $data['keterangan'] ?? null
        ]);

        return redirect()->to('/jadwal-dokter')
            ->with('success', 'Jadwal dokter berhasil ditambahkan.');
    }

    // Form edit jadwal
    public function edit($id)
    {
        $jadwal = $this->jadwalModel->find($id);

        if (!$jadwal) {
            return redirect()->to('/jadwal-dokter')
                ->with('error', 'Jadwal tidak ditemukan.');
        }

        $dokter = $this->dokterModel
            ->orderBy('nama_dokter', 'ASC')
            ->findAll();

        return view('jadwal_dokter/edit', [
            'title' => 'Edit Jadwal Dokter',
            'activeMenu' => 'jadwal_dokter',
            'jadwal' => $jadwal,
            'dokter' => $dokter
        ]);
    }

    // Update jadwal
    public function update($id)
    {
        $jadwal = $this->jadwalModel->find($id);

        if (!$jadwal) {
            return redirect()->to('/jadwal-dokter')
                ->with('error', 'Jadwal tidak ditemukan.');
        }

        $data = $this->request->getPost();

        if (
            empty($data['id_dokter']) ||
            empty($data['hari']) ||
            empty($data['jam_mulai']) ||
            empty($data['jam_selesai'])
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib harus diisi.');
        }

        if ($data['jam_mulai'] >= $data['jam_selesai']) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jam selesai harus setelah jam mulai.');
        }

        $this->jadwalModel->update($id, [
            'id_dokter' => $data['id_dokter'],
            'hari' => $data['hari'],
            'jam_mulai' => $data['jam_mulai'],
            'jam_selesai' => $data['jam_selesai'],
            'status' => $data['status'] ?? 'Aktif',
            'keterangan' => $data['keterangan'] ?? null
        ]);

        return redirect()->to('/jadwal-dokter')
            ->with('success', 'Jadwal dokter berhasil diperbarui.');
    }

    // Hapus jadwal
    public function hapus($id)
    {
        $jadwal = $this->jadwalModel->find($id);

        if (!$jadwal) {
            return redirect()->to('/jadwal-dokter')
                ->with('error', 'Jadwal tidak ditemukan.');
        }

        $this->jadwalModel->delete($id);

        return redirect()->to('/jadwal-dokter')
            ->with('success', 'Jadwal dokter berhasil dihapus.');
    }
}
