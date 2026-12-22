<?php

namespace App\Controllers;

use App\Models\UserModel;

class Pengguna extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();

        $data = [
            'title' => 'Kelola Pengguna',
            'activeMenu' => 'pengguna',
            'pengguna' => $userModel->orderBy('id_user', 'DESC')->findAll()
        ];

        return view('pengguna/index', $data);
    }

    public function tambah()
    {
        return view('pengguna/tambah', [
            'title' => 'Tambah Pengguna'
        ]);
    }

    public function simpan()
    {
        $userModel = new UserModel();

        $username = $this->request->getPost('username');

        if ($userModel->where('username', $username)->first()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Username sudah digunakan.');
        }

        $userModel->insert([
            'nama' => $this->request->getPost('nama'),
            'username' => $username,
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role' => $this->request->getPost('role')
        ]);

        return redirect()->to('/pengguna')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $userModel = new UserModel();

        $pengguna = $userModel->find($id);

        if (!$pengguna) {
            return redirect()->to('/pengguna')
                ->with('error', 'Data pengguna tidak ditemukan.');
        }

        return view('pengguna/edit', [
            'title' => 'Edit Pengguna',
            'pengguna' => $pengguna
        ]);
    }

    public function update($id)
    {
        $userModel = new UserModel();

        $pengguna = $userModel->find($id);

        if (!$pengguna) {
            return redirect()->to('/pengguna')
                ->with('error', 'Data pengguna tidak ditemukan.');
        }

        $username = $this->request->getPost('username');

        $usernameAda = $userModel
            ->where('username', $username)
            ->where('id_user !=', $id)
            ->first();

        if ($usernameAda) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Username sudah digunakan.');
        }

        $data = [
            'nama' => $this->request->getPost('nama'),
            'username' => $username,
            'role' => $this->request->getPost('role')
        ];

        $password = $this->request->getPost('password');

        if (!empty($password)) {
            $data['password'] = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
        }

        $userModel->update($id, $data);

        return redirect()->to('/pengguna')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function hapus($id)
    {
        $userModel = new UserModel();

        $pengguna = $userModel->find($id);

        if (!$pengguna) {
            return redirect()->to('/pengguna')
                ->with('error', 'Data pengguna tidak ditemukan.');
        }

        // Mencegah admin menghapus akun sendiri
        if ($id == session()->get('id_user')) {
            return redirect()->to('/pengguna')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $userModel->delete($id);

        return redirect()->to('/pengguna')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
