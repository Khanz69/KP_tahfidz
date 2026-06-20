<?php

namespace App\Models;

use CodeIgniter\Model;

class KdModel extends Model
{
    protected $table      = 'kd';
    protected $primaryKey = 'id_kd';

    protected $allowedFields = [
        'kode_kd',
        'deskripsi',
        'domain',
        'id_skl'
    ];

    protected $useTimestamps = false;
}
