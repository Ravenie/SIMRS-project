
<?php

if (! function_exists('catat_aktivitas')) {
    function catat_aktivitas(string $aktivitas, string $keterangan = ''): bool
    {
        $session = session();

        $idUser = $session->get('id_user');

        $namaPengguna = $session->get('nama')
            ?? $session->get('username')
            ?? 'Sistem';

        $model = new \App\Models\LogAktivitasModel();

        return (bool) $model->insert([
            'id_user'       => $idUser ?: null,
            'nama_pengguna' => $namaPengguna,
            'aktivitas'     => $aktivitas,
            'keterangan'    => $keterangan,
        ]);
    }
}
