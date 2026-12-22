<?php

namespace App\Controllers;

class Laporan extends BaseController
{
    // =====================================================
    // LAPORAN KUNJUNGAN PASIEN
    // =====================================================

    public function kunjungan()
    {
        $db = \Config\Database::connect();

        $tanggalAwal = $this->request->getGet('tanggal_awal') ?? date('Y-m-01');
        $tanggalAkhir = $this->request->getGet('tanggal_akhir') ?? date('Y-m-d');
        $filterPoli = $this->request->getGet('poli') ?? '';

        // Validasi tanggal
        $awal = \DateTime::createFromFormat('Y-m-d', $tanggalAwal);
        $akhir = \DateTime::createFromFormat('Y-m-d', $tanggalAkhir);

        if (
            !$awal || $awal->format('Y-m-d') !== $tanggalAwal ||
            !$akhir || $akhir->format('Y-m-d') !== $tanggalAkhir ||
            $tanggalAwal > $tanggalAkhir
        ) {
            $tanggalAwal = date('Y-m-01');
            $tanggalAkhir = date('Y-m-d');
        }

        // Filter laporan
        $terapkanFilter = function ($builder) use (
            $tanggalAwal,
            $tanggalAkhir,
            $filterPoli
        ) {
            $builder
                ->where('pendaftaran.tanggal_kunjungan >=', $tanggalAwal)
                ->where('pendaftaran.tanggal_kunjungan <=', $tanggalAkhir);

            if ($filterPoli !== '') {
                $builder->where(
                    'pendaftaran.jenis_layanan',
                    $filterPoli
                );
            }

            return $builder;
        };

        // Daftar poli
        $daftarPoli = $db->table('poli')
            ->select('nama_poli')
            ->orderBy('nama_poli', 'ASC')
            ->get()
            ->getResultArray();

        // Statistik kunjungan
        $builderStatistik = $db->table('pendaftaran')
            ->select("
                COUNT(*) AS total_kunjungan,
                COUNT(DISTINCT id_pasien) AS total_pasien,
                SUM(CASE WHEN status_pendaftaran = 'Selesai' THEN 1 ELSE 0 END) AS selesai,
                SUM(CASE WHEN status_pendaftaran = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu,
                SUM(CASE WHEN status_pendaftaran = 'Diproses' THEN 1 ELSE 0 END) AS diproses,
                SUM(CASE WHEN status_pendaftaran = 'Batal' THEN 1 ELSE 0 END) AS batal
            ");

        $terapkanFilter($builderStatistik);
        $statistik = $builderStatistik->get()->getRowArray();

        // Kunjungan berdasarkan poli
        $builderPoli = $db->table('pendaftaran')
            ->select("
                COALESCE(poli.nama_poli, pendaftaran.jenis_layanan) AS nama_poli,
                COUNT(*) AS jumlah
            ")
            ->join(
                'poli',
                'poli.nama_poli = pendaftaran.jenis_layanan',
                'left'
            )
            ->groupBy('pendaftaran.jenis_layanan')
            ->orderBy('jumlah', 'DESC');

        $terapkanFilter($builderPoli);
        $kunjunganPoli = $builderPoli->get()->getResultArray();

        // Tren kunjungan harian
        $builderHarian = $db->table('pendaftaran')
            ->select("
                tanggal_kunjungan AS tanggal,
                COUNT(*) AS jumlah
            ")
            ->groupBy('tanggal_kunjungan')
            ->orderBy('tanggal_kunjungan', 'ASC');

        $terapkanFilter($builderHarian);
        $kunjunganHarian = $builderHarian->get()->getResultArray();

        // Detail kunjungan
        $builderLaporan = $db->table('pendaftaran')
            ->select("
                pendaftaran.id_pendaftaran,
                pendaftaran.no_pendaftaran,
                pendaftaran.tanggal_kunjungan,
                pendaftaran.jenis_layanan,
                pendaftaran.status_pendaftaran,
                pasien.no_rm,
                pasien.nama_pasien,
                COALESCE(poli.nama_poli, pendaftaran.jenis_layanan) AS nama_poli
            ")
            ->join(
                'pasien',
                'pasien.id_pasien = pendaftaran.id_pasien'
            )
            ->join(
                'poli',
                'poli.nama_poli = pendaftaran.jenis_layanan',
                'left'
            )
            ->orderBy('pendaftaran.tanggal_kunjungan', 'DESC')
            ->orderBy('pendaftaran.id_pendaftaran', 'DESC');

        $terapkanFilter($builderLaporan);
        $laporan = $builderLaporan->get()->getResultArray();

        // Poli teratas
        $poliTeratas = !empty($kunjunganPoli)
            ? $kunjunganPoli[0]['nama_poli']
            : '-';

        // Hari terpadat
        $hariTerpadat = '-';
        $jumlahHariTerpadat = 0;

        foreach ($kunjunganHarian as $hari) {
            if ((int) $hari['jumlah'] > $jumlahHariTerpadat) {
                $jumlahHariTerpadat = (int) $hari['jumlah'];

                $hariTerpadat = date(
                    'd-m-Y',
                    strtotime($hari['tanggal'])
                );
            }
        }

        return view('laporan/kunjungan', [
            'title' => 'Laporan Kunjungan Pasien',
            'activeMenu' => 'laporan',
            'laporan' => $laporan,
            'daftarPoli' => $daftarPoli,
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'filterPoli' => $filterPoli,
            'jumlahKunjungan' => (int) $statistik['total_kunjungan'],
            'statistik' => $statistik,
            'kunjunganPoli' => $kunjunganPoli,
            'kunjunganHarian' => $kunjunganHarian,
            'poliTeratas' => $poliTeratas,
            'hariTerpadat' => $hariTerpadat,
            'jumlahHariTerpadat' => $jumlahHariTerpadat
        ]);
    }


    // =====================================================
    // LAPORAN KINERJA DOKTER
    // =====================================================

    public function kinerjaDokter()
    {
        $db = \Config\Database::connect();

        $tanggalAwal = $this->request->getGet('tanggal_awal') ?? date('Y-m-01');
        $tanggalAkhir = $this->request->getGet('tanggal_akhir') ?? date('Y-m-d');
        $filterPoli = $this->request->getGet('poli') ?? '';

        // Validasi tanggal
        $awal = \DateTime::createFromFormat('Y-m-d', $tanggalAwal);
        $akhir = \DateTime::createFromFormat('Y-m-d', $tanggalAkhir);

        if (
            !$awal || $awal->format('Y-m-d') !== $tanggalAwal ||
            !$akhir || $akhir->format('Y-m-d') !== $tanggalAkhir ||
            $tanggalAwal > $tanggalAkhir
        ) {
            $tanggalAwal = date('Y-m-01');
            $tanggalAkhir = date('Y-m-d');
        }

        // Filter tanggal dan poli
        $terapkanFilter = function ($builder) use (
            $tanggalAwal,
            $tanggalAkhir,
            $filterPoli
        ) {
            $builder
                ->where(
                    'rekam_medis.tanggal_pemeriksaan >=',
                    $tanggalAwal . ' 00:00:00'
                )
                ->where(
                    'rekam_medis.tanggal_pemeriksaan <=',
                    $tanggalAkhir . ' 23:59:59'
                );

            if ($filterPoli !== '') {
                $builder->where('poli.nama_poli', $filterPoli);
            }

            return $builder;
        };

        // Daftar poli
        $daftarPoli = $db->table('poli')
            ->select('nama_poli')
            ->orderBy('nama_poli', 'ASC')
            ->get()
            ->getResultArray();

        // Statistik pemeriksaan
        $builderStatistik = $db->table('rekam_medis')
            ->select("
                COUNT(*) AS total_pemeriksaan,
                COUNT(DISTINCT rekam_medis.id_dokter) AS total_dokter,
                COUNT(DISTINCT rekam_medis.id_pasien) AS total_pasien,
                COUNT(DISTINCT dokter.id_poli) AS total_poli
            ")
            ->join(
                'dokter',
                'dokter.id_dokter = rekam_medis.id_dokter'
            )
            ->join(
                'poli',
                'poli.id_poli = dokter.id_poli'
            );

        $terapkanFilter($builderStatistik);
        $statistik = $builderStatistik->get()->getRowArray();

        // Kinerja masing-masing dokter
        $builderDokter = $db->table('rekam_medis')
            ->select("
                dokter.id_dokter,
                dokter.nama_dokter,
                poli.nama_poli,
                COUNT(rekam_medis.id_rekam_medis) AS total_pemeriksaan,
                COUNT(DISTINCT rekam_medis.id_pasien) AS total_pasien,
                MAX(rekam_medis.tanggal_pemeriksaan) AS pemeriksaan_terakhir
            ")
            ->join(
                'dokter',
                'dokter.id_dokter = rekam_medis.id_dokter'
            )
            ->join(
                'poli',
                'poli.id_poli = dokter.id_poli'
            )
            ->groupBy('dokter.id_dokter')
            ->orderBy('total_pemeriksaan', 'DESC');

        $terapkanFilter($builderDokter);
        $kinerjaDokter = $builderDokter->get()->getResultArray();

        // Detail pemeriksaan
        $builderDetail = $db->table('rekam_medis')
            ->select("
                rekam_medis.id_rekam_medis,
                rekam_medis.tanggal_pemeriksaan,
                rekam_medis.diagnosis,
                pasien.no_rm,
                pasien.nama_pasien,
                dokter.nama_dokter,
                poli.nama_poli
            ")
            ->join(
                'pasien',
                'pasien.id_pasien = rekam_medis.id_pasien'
            )
            ->join(
                'dokter',
                'dokter.id_dokter = rekam_medis.id_dokter'
            )
            ->join(
                'poli',
                'poli.id_poli = dokter.id_poli'
            )
            ->orderBy(
                'rekam_medis.tanggal_pemeriksaan',
                'DESC'
            );

        $terapkanFilter($builderDetail);
        $detailPemeriksaan = $builderDetail->get()->getResultArray();

        // Dokter dengan pemeriksaan terbanyak
        $dokterTeratas = !empty($kinerjaDokter)
            ? $kinerjaDokter[0]['nama_dokter']
            : '-';

        $jumlahPemeriksaanTeratas = !empty($kinerjaDokter)
            ? (int) $kinerjaDokter[0]['total_pemeriksaan']
            : 0;

        return view('laporan/kinerja_dokter', [
            'title' => 'Laporan Kinerja Dokter',
            'activeMenu' => 'laporan_dokter',
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'filterPoli' => $filterPoli,
            'daftarPoli' => $daftarPoli,
            'statistik' => $statistik,
            'kinerjaDokter' => $kinerjaDokter,
            'detailPemeriksaan' => $detailPemeriksaan,
            'dokterTeratas' => $dokterTeratas,
            'jumlahPemeriksaanTeratas' => $jumlahPemeriksaanTeratas
        ]);
    }
}
