<?php

namespace App\Models\KerjaPraktik;

use CodeIgniter\Model;

class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'Id';
    protected $useAutoIncrement = true;
    protected $protectFields = true;

    protected $allowedFields = ['Username', 'Pass', 'Email', 'role'];

}