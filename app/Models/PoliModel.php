<?php

namespace App\Models;

use CodeIgniter\Model;

class PoliModel extends Model
{
    protected $table = 'poli';
    protected $primaryKey = 'id_poli';

    protected $allowedFields = [
        'kode_poli',
        'nama_poli',
        'lokasi',
        'status'
    ];

    protected $useTimestamps = false;
}
