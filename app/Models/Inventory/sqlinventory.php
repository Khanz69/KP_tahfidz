<?php

namespace App\Models\Inventory;
use CodeIgniter\Model;

class sqlinventory extends Model
{
    protected $table = 'inventory';
    protected $primaryKey = 'Id';
    protected $useAutoIncrement = true;
    protected $protectFields = true;

    protected $allowedFields =['Item_Name', 'Quantity', 'HPP', 'Jenis', 'Keterangan'];
}