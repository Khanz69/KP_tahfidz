<?php

namespace App\Models\KerjaPraktik;

use CodeIgniter\Model;

class setoran extends Model
{
    protected $table = 'setoran';
    protected $primaryKey = 'IdSetor';
    protected $useAutoIncrement = true;

    protected $protectFields = true;

    protected $allowedFields = ['Tanggal_Setor', 'Surah', 'Penguji', 'Jumlah_Halaman', 'Status','Id_Santri'];

}