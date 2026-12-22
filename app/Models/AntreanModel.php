<?php

namespace App\Models;

use CodeIgniter\Model;

class AntreanModel extends Model
{
    protected $table = 'antrean';
    protected $primaryKey = 'id_antrean';

    protected $allowedFields = [
        'id_pendaftaran',
        'nomor_antrean',
        'tanggal_antrean',
        'status_antrean'
    ];
}
