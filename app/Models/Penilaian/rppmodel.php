<?php

namespace App\Models;

use CodeIgniter\Model;

class RppModel extends Model
{
    protected $table      = 'rpp';
    protected $primaryKey = 'id_rpp';

    protected $allowedFields = [
        'sekolah',
        'mata_pelajaran',
        'kelas',
        'semester',
        'tahun_ajaran',
        'guru',
        'pendekatan_penilaian',
        'kkm'
    ];

    protected $useTimestamps = true;
}
