<?php

namespace App\Models;

use CodeIgniter\Model;

class PendaftaranModel extends Model
{
    protected $table = 'pendaftaran';
    protected $primaryKey = 'id_pendaftaran';

    protected $allowedFields = [
        'no_pendaftaran',
        'id_pasien',
        'tanggal_kunjungan',
        'jenis_layanan',
        'status_pendaftaran'
    ];
}