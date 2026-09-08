<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    /** Role numeric sesuai validasi: 0 = admin, 1 = user (asatidz) */
    public const ROLE_ADMIN = 0;
    public const ROLE_USER = 1;

    protected $table = 'user';
    protected $primaryKey = 'user_id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'username',
        'password',
        'nama',
        'role',
        'created_at'
    ];

    // Dates
    // Tabel user tidak memiliki kolom updated_at.
    protected $useTimestamps = false;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = '';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[50]|is_unique[user.username,user_id,{user_id}]',
        'password' => 'required|min_length[6]',
        'nama' => 'required|min_length[3]|max_length[100]',
        // Role stored as numeric: 0 = admin, 1 = user
        'role' => 'required|in_list[0,1]'
    ];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['hashPassword'];
    protected $afterInsert = [];
    protected $beforeUpdate = ['hashPassword'];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    /**
     * Hash password before insert/update
     */
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_BCRYPT);
        }
        return $data;
    }

    /**
     * Verify user credentials
     */
    public function verifyUser($username, $password)
    {
        $user = $this->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    /**
     * Get users by role (0 = admin, 1 = user)
     */
    public function getUsersByRole($role)
    {
        return $this->where('role', (int) $role)->orderBy('nama', 'ASC')->findAll();
    }

    /**
     * Label role: 0 = admin, 1 = user
     */
    public static function roleLabel($role): string
    {
        return match ((int) $role) {
            self::ROLE_ADMIN => 'admin',
            self::ROLE_USER => 'user',
            default => 'unknown',
        };
    }

    public static function isUserRole($role): bool
    {
        return (int) $role === self::ROLE_USER;
    }

    /**
     * Get user statistics
     */
    public function getUserStats()
    {
        $builder = $this->db->table('user');
        $builder->select('
            COUNT(*) as total_user,
            COUNT(CASE WHEN role = ' . self::ROLE_ADMIN . ' THEN 1 END) as total_admin,
            COUNT(CASE WHEN role = ' . self::ROLE_USER . ' THEN 1 END) as total_user_role
        ');

        return $builder->get()->getRowArray();
    }
}
