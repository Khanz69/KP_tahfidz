<?php

namespace App\Models\KerjaPraktik;

use CodeIgniter\Model;

class Santri extends Model
{
    protected $table = 'santri';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

    protected $protectFields = true;

    protected $allowedFields = ['Nama', 'Gender', 'Kelas', 'Kamar', 'Progress'];

    protected $validationRules = [
        'Nama'   => 'required|min_length[3]',
        'Gender' => 'required|in_list[L,P]',
        'Kelas'  => 'required|integer',
        'Kamar'  => 'required|integer',
        'Progress'  => 'required|integer',
    ];
}