<?php
namespace App\Models\KerjaPraktik;

use CodeIgniter\Model;

class Penilaian extends Model
{
    protected $table = 'penilaian';
    protected $primaryKey = 'Id';
    protected $useAutoIncrement = true;

    protected $protectFields = true;

    protected $allowedFields = [
        'Kelancaran', 'Makhroj'
    ];


};