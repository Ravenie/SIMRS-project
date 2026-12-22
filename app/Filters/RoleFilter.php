<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Ambil role pengguna yang sedang login
        $role = session()->get('role');

        // Daftar role yang diizinkan
        if (
            empty($arguments) ||
            !in_array($role, $arguments)
        ) {
            return redirect()->to('/pasien')
                ->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        }
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada proses setelah halaman ditampilkan
    }
}
