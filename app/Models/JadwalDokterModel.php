<?php

namespace App\Models;

use CodeIgniter\Model;

class JadwalDokterModel extends Model
{
    protected $table = 'jadwal_dokter';
    protected $primaryKey = 'id_jadwal';

    protected $allowedFields = [
        'id_dokter',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'status',
        'keterangan'
    ];

    protected $useTimestamps = false;
}
