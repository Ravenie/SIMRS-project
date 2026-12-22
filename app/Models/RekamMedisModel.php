<?php

namespace App\Models;

use CodeIgniter\Model;

class RekamMedisModel extends Model
{
    protected $table = 'rekam_medis';
    protected $primaryKey = 'id_rekam_medis';

    protected $allowedFields = [
        'id_antrean',
        'id_pasien',
        'id_dokter',
        'tanggal_pemeriksaan',
        'keluhan',
        'tekanan_darah',
        'suhu',
        'berat_badan',
        'tinggi_badan',
        'diagnosis',
        'tindakan',
        'catatan'
    ];

    protected $useTimestamps = false;
}
