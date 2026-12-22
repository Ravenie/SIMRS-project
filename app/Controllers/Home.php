<?php

namespace App\Controllers;

use App\Models\PasienModel;
use App\Models\PendaftaranModel;
use App\Models\AntreanModel;

class Home extends BaseController
{
    public function index()
    {
        $pasienModel = new PasienModel();
        $pendaftaranModel = new PendaftaranModel();
        $antreanModel = new AntreanModel();

        $db = \Config\Database::connect();

        $tanggalHariIni = date('Y-m-d');

        // Data grafik 7 hari terakhir
        $labelGrafik = [];
        $dataGrafik = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = date(
                'Y-m-d',
                strtotime("-$i days")
            );

            $labelGrafik[] = date('d/m', strtotime($tanggal));

            $jumlah = $pendaftaranModel
                ->where('tanggal_kunjungan', $tanggal)
                ->countAllResults();

            $dataGrafik[] = $jumlah;
        }

        // Jumlah aktivitas hari ini
        $aktivitasHariIni = $db->table('log_aktivitas')
            ->where('DATE(created_at)', $tanggalHariIni)
            ->countAllResults();

        // Mengambil 10 aktivitas terbaru
        $aktivitasTerbaru = $db->table('log_aktivitas')
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->get()
            ->getResultArray();

        $data = [
            'title' => 'Dashboard SIMRS',
            'activeMenu' => 'dashboard',

            'totalPasien' => $pasienModel->countAll(),

            'pendaftaranHariIni' => $pendaftaranModel
                ->where('tanggal_kunjungan', $tanggalHariIni)
                ->countAllResults(),

            'antreanMenunggu' => $antreanModel
                ->where('tanggal_antrean', $tanggalHariIni)
                ->where('status_antrean', 'Menunggu')
                ->countAllResults(),

            'antreanDipanggil' => $antreanModel
                ->where('tanggal_antrean', $tanggalHariIni)
                ->where('status_antrean', 'Dipanggil')
                ->countAllResults(),

            'labelGrafik' => $labelGrafik,
            'dataGrafik' => $dataGrafik,

            // Data pusat aktivitas
            'aktivitasHariIni' => $aktivitasHariIni,
            'aktivitasTerbaru' => $aktivitasTerbaru
        ];

        return view('dashboard/index', $data);
    }
}
