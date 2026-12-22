<?php

namespace App\Controllers;

use App\Models\RekamMedisModel;

class Pemeriksaan extends BaseController
{
    protected $rekamMedisModel;

    public function __construct()
    {
        helper('aktivitas');
        $this->rekamMedisModel = new RekamMedisModel();
    }

    // Menampilkan pasien yang sedang dipanggil
    public function index()
    {
        $db = \Config\Database::connect();

        $pasien = $db->table('antrean')
            ->select('
                antrean.id_antrean,
                antrean.nomor_antrean,
                antrean.tanggal_antrean,
                antrean.status_antrean,
                pendaftaran.id_pendaftaran,
                pendaftaran.jenis_layanan,
                pasien.id_pasien,
                pasien.no_rm,
                pasien.nama_pasien,
                pasien.jenis_kelamin,
                pasien.tanggal_lahir
            ')
            ->join(
                'pendaftaran',
                'pendaftaran.id_pendaftaran = antrean.id_pendaftaran'
            )
            ->join(
                'pasien',
                'pasien.id_pasien = pendaftaran.id_pasien'
            )
            ->where('antrean.status_antrean', 'Dipanggil')
            ->orderBy('antrean.created_at', 'ASC')
            ->get()
            ->getResultArray();

        return view('pemeriksaan/index', [
            'title' => 'Pemeriksaan Pasien',
            'activeMenu' => 'pemeriksaan',
            'pasien' => $pasien
        ]);
    }

    // Menampilkan halaman pemeriksaan
    public function tambah($id)
    {
        $db = \Config\Database::connect();

        $antrean = $db->table('antrean')
            ->select('
                antrean.*,
                pendaftaran.id_pasien,
                pendaftaran.jenis_layanan,
                pasien.no_rm,
                pasien.nama_pasien,
                pasien.jenis_kelamin,
                pasien.tanggal_lahir
            ')
            ->join(
                'pendaftaran',
                'pendaftaran.id_pendaftaran = antrean.id_pendaftaran'
            )
            ->join(
                'pasien',
                'pasien.id_pasien = pendaftaran.id_pasien'
            )
            ->where('antrean.id_antrean', $id)
            ->where('antrean.status_antrean', 'Dipanggil')
            ->get()
            ->getRowArray();

        if (!$antrean) {
            return redirect()->to('/pemeriksaan')
                ->with('error', 'Antrean tidak ditemukan atau belum dipanggil.');
        }

        // Cegah pemeriksaan ganda
        $sudahDiperiksa = $this->rekamMedisModel
            ->where('id_antrean', $id)
            ->first();

        if ($sudahDiperiksa) {
            return redirect()->to('/pemeriksaan')
                ->with('error', 'Pasien ini sudah memiliki hasil pemeriksaan.');
        }

        $dokter = $db->table('dokter')
            ->select('dokter.*, poli.nama_poli')
            ->join('poli', 'poli.id_poli = dokter.id_poli')
            ->where('dokter.status', 'Aktif')
            ->where('poli.nama_poli', $antrean['jenis_layanan'])
            ->orderBy('dokter.nama_dokter', 'ASC')
            ->get()
            ->getResultArray();

        return view('pemeriksaan/tambah', [
            'title' => 'Pemeriksaan Pasien',
            'activeMenu' => 'pemeriksaan',
            'antrean' => $antrean,
            'dokter' => $dokter
        ]);
    }

    // Menyimpan hasil pemeriksaan
    public function simpan()
    {
        $db = \Config\Database::connect();

        $idAntrean = $this->request->getPost('id_antrean');
        $idDokter = $this->request->getPost('id_dokter');

        $keluhan = trim($this->request->getPost('keluhan') ?? '');
        $diagnosis = trim($this->request->getPost('diagnosis') ?? '');

        if (!$idAntrean || !$idDokter || $keluhan === '' || $diagnosis === '') {
            return redirect()->back()->withInput()
                ->with('error', 'Dokter, keluhan, dan diagnosis wajib diisi.');
        }

        // Pastikan antrean masih berstatus Dipanggil
        $antrean = $db->table('antrean')
            ->select('
                antrean.*,
                pendaftaran.id_pasien,
                pendaftaran.jenis_layanan
            ')
            ->join(
                'pendaftaran',
                'pendaftaran.id_pendaftaran = antrean.id_pendaftaran'
            )
            ->where('antrean.id_antrean', $idAntrean)
            ->where('antrean.status_antrean', 'Dipanggil')
            ->get()
            ->getRowArray();

        if (!$antrean) {
            return redirect()->to('/pemeriksaan')
                ->with('error', 'Antrean tidak ditemukan atau sudah tidak aktif.');
        }

        // Pastikan dokter aktif dan sesuai dengan poli
        $dokter = $db->table('dokter')
            ->select('dokter.id_dokter')
            ->join('poli', 'poli.id_poli = dokter.id_poli')
            ->where('dokter.id_dokter', $idDokter)
            ->where('dokter.status', 'Aktif')
            ->where('poli.nama_poli', $antrean['jenis_layanan'])
            ->get()
            ->getRowArray();

        if (!$dokter) {
            return redirect()->back()->withInput()
                ->with('error', 'Dokter tidak sesuai dengan poli pasien.');
        }

        // Cegah rekam medis ganda
        $sudahDiperiksa = $this->rekamMedisModel
            ->where('id_antrean', $idAntrean)
            ->first();

        if ($sudahDiperiksa) {
            return redirect()->to('/pemeriksaan')
                ->with('error', 'Antrean ini sudah memiliki rekam medis.');
        }

        // Simpan rekam medis dan perbarui status dalam satu transaksi
        $db->transBegin();

        $this->rekamMedisModel->insert([
            'id_antrean' => $idAntrean,
            'id_pasien' => $antrean['id_pasien'],
            'id_dokter' => $idDokter,
            'tanggal_pemeriksaan' => date('Y-m-d H:i:s'),
            'keluhan' => $keluhan,
            'tekanan_darah' => $this->request->getPost('tekanan_darah') ?: null,
            'suhu' => $this->request->getPost('suhu') ?: null,
            'berat_badan' => $this->request->getPost('berat_badan') ?: null,
            'tinggi_badan' => $this->request->getPost('tinggi_badan') ?: null,
            'diagnosis' => $diagnosis,
            'tindakan' => $this->request->getPost('tindakan') ?: null,
            'catatan' => $this->request->getPost('catatan') ?: null
        ]);

        $db->table('antrean')
            ->where('id_antrean', $idAntrean)
            ->update(['status_antrean' => 'Selesai']);

        $db->table('pendaftaran')
            ->where('id_pendaftaran', $antrean['id_pendaftaran'])
            ->update(['status_pendaftaran' => 'Selesai']);

        if ($db->transStatus() === false) {
            $db->transRollback();

            return redirect()->back()->withInput()
                ->with('error', 'Gagal menyimpan pemeriksaan. Silakan coba lagi.');
        }

        $db->transCommit();

        // Catat aktivitas setelah transaksi pemeriksaan berhasil
        catat_aktivitas(
            'Pemeriksaan Pasien',
            'Pemeriksaan pasien dengan nomor antrean '
            . $antrean['nomor_antrean']
            . ' pada layanan '
            . $antrean['jenis_layanan']
            . ' berhasil diselesaikan.'
        );

        return redirect()->to('/rekam-medis')
            ->with('success', 'Pemeriksaan berhasil disimpan dan antrean telah diselesaikan.');
    }
}
