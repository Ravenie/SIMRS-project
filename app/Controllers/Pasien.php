<?php

namespace App\Controllers;

use App\Models\PasienModel;

class Pasien extends BaseController
{
public function index()
{
    $model = new PasienModel();

    // Mengambil kata kunci pencarian
    $keyword = $this->request->getGet('keyword');
    $jenisKelamin = $this->request->getGet('jenis_kelamin');

    // Jika ada kata kunci, cari berdasarkan nama pasien
   if (!empty($keyword)) {
    $model->like('nama_pasien', $keyword);
}

if (!empty($jenisKelamin)) {
    $model->where('jenis_kelamin', $jenisKelamin);
}

    // Mengambil data pasien
$data['pasien'] = $model->paginate(5);
$data['pager'] = $model->pager;

    // Statistik dashboard
    $data['totalPasien'] = (new PasienModel())->countAll();

    $data['pasienLaki'] = (new PasienModel())
        ->where('jenis_kelamin', 'Laki-laki')
        ->countAllResults();

    $data['pasienPerempuan'] = (new PasienModel())
        ->where('jenis_kelamin', 'Perempuan')
        ->countAllResults();

    $data['title'] = 'Data Pasien';
$data['activeMenu'] = 'pasien';

    return view('pasien/index', $data);
}
    public function tambah()
    {
        return view('pasien/tambah');
    }

    public function simpan()
    {
        $model = new PasienModel();

        $aturan = [
            'nama_pasien' => 'required',
            'jenis_kelamin' => 'required',
            'tanggal_lahir' => 'required',
            'alamat' => 'required',
            'no_hp' => 'required'
        ];

        if (!$this->validate($aturan)) {
            return view('pasien/tambah', [
                'validation' => $this->validator
            ]);
        }

        $nomorTerakhir = $model
    ->orderBy('id_pasien', 'DESC')
    ->first();

$nomorBaru = $nomorTerakhir
    ? (int) $nomorTerakhir['id_pasien'] + 1
    : 1;

$noRM = 'RM' . str_pad($nomorBaru, 6, '0', STR_PAD_LEFT);

        $model->save([
            'no_rm' => $noRM,
            'nama_pasien' => $this->request->getPost('nama_pasien'),
            'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
            'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
            'alamat' => $this->request->getPost('alamat'),
            'no_hp' => $this->request->getPost('no_hp')
        ]);

        return redirect()->to('/pasien')
            ->with('pesan', 'Data pasien berhasil ditambahkan!');
    }

    public function edit($id)
{
    $model = new PasienModel();

    $data['pasien'] = $model->find($id);

    if (!$data['pasien']) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    return view('pasien/edit', $data);
}

public function detail($id)
{
    $model = new PasienModel();

    $data['pasien'] = $model->find($id);

    if (!$data['pasien']) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    return view('pasien/detail', $data);
}

public function update($id)
{
    $model = new PasienModel();

    $aturan = [
        'nama_pasien' => 'required',
        'jenis_kelamin' => 'required',
        'tanggal_lahir' => 'required',
        'alamat' => 'required',
        'no_hp' => 'required'
    ];

    if (!$this->validate($aturan)) {
        return redirect()->back()->withInput();
    }

    $model->update($id, [
        'nama_pasien' => $this->request->getPost('nama_pasien'),
        'jenis_kelamin' => $this->request->getPost('jenis_kelamin'),
        'tanggal_lahir' => $this->request->getPost('tanggal_lahir'),
        'alamat' => $this->request->getPost('alamat'),
        'no_hp' => $this->request->getPost('no_hp')
    ]);

    return redirect()->to('/pasien')
        ->with('pesan', 'Data pasien berhasil diperbarui!');
}

public function hapus($id)
{
    $model = new PasienModel();

    $model->delete($id);

    return redirect()->to('/pasien')
        ->with('pesan', 'Data pasien berhasil dihapus!');
}

}
