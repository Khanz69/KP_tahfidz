<?php

namespace App\Models;

use CodeIgniter\Model;

class SklModel extends Model
{
    protected $table      = 'skl';
    protected $primaryKey = 'id_skl';

    protected $allowedFields = [
        'jenjang',
        'deskripsi'
    ];

    protected $useTimestamps = false;
}
