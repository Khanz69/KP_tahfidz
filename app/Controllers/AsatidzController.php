<?php

namespace App\Controllers;

use App\Libraries\AsatidzKamarMap;
use App\Libraries\KamarLibrary;
use App\Libraries\PasswordVault;
use App\Models\UserModel;

class AsatidzController extends BaseController
{
    protected UserModel $userModel;
    protected KamarLibrary $kamarLibrary;
    protected AsatidzKamarMap $kamarMap;
    protected PasswordVault $passwordVault;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kamarLibrary = new KamarLibrary();
        $this->kamarMap = new AsatidzKamarMap();
        $this->passwordVault = new PasswordVault();
    }

    public function index()
    {
        // Asatidz = role user (1) sesuai UserModel
        $users = $this->userModel->getUsersByRole(UserModel::ROLE_USER);
        $kamarList = $this->safeKamarList();
        $kamarById = [];
        foreach ($kamarList as $kamar) {
            $kamarById[$kamar['Kamar']] = $kamar['Nama_Kamar'];
        }

        $kamarMap = $this->kamarMap->all();
        $rows = [];
        foreach ($users as $user) {
            $userId = (int) $user['user_id'];
            $kamarId = isset($kamarMap[(string) $userId]) ? (int) $kamarMap[(string) $userId] : null;
            $rows[] = [
                'user' => $user,
                'role_label' => UserModel::roleLabel($user['role'] ?? null),
                'kamar_id' => $kamarId,
                'nama_kamar' => $kamarId !== null ? ($kamarById[$kamarId] ?? '-') : null,
                'password_plain' => $this->passwordVault->reveal($userId),
            ];
        }

        return view('asatidz/index', [
            'title' => 'Data Asatidz - Sistem Monitoring Tahfidz',
            'rows' => $rows,
            'kamar_list' => $kamarList,
        ]);
    }

    public function store()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $nama = trim((string) $this->request->getPost('nama'));
        $kamarId = $this->nullableInt($this->request->getPost('kamar_id'));

        $this->userModel->setValidationRule(
            'username',
            'required|min_length[3]|max_length[50]|is_unique[user.username]'
        );

        $data = [
            'username' => $username,
            'password' => $password,
            'nama' => $nama,
            'role' => UserModel::ROLE_USER, // 1 = user (asatidz)
            'created_at' => date('Y-m-d H:i:s'),
        ];

        if (!$this->userModel->insert($data)) {
            return redirect()->to('/asatidz')
                ->withInput()
                ->with('error', 'Gagal menambah asatidz.')
                ->with('errors', $this->userModel->errors());
        }

        $userId = (int) $this->userModel->getInsertID();

        try {
            $this->passwordVault->store($userId, $password);
            if ($kamarId !== null) {
                $this->assertKamarExists($kamarId);
                $this->kamarMap->set($userId, $kamarId);
            }
        } catch (\Throwable $e) {
            return redirect()->to('/asatidz')->with('error', $e->getMessage());
        }

        return redirect()->to('/asatidz')->with('success', 'Asatidz berhasil ditambahkan.');
    }

    public function update($id)
    {
        $userId = (int) $id;
        $user = $this->userModel->find($userId);

        if (!$user || !UserModel::isUserRole($user['role'] ?? null)) {
            return redirect()->to('/asatidz')->with('error', 'Asatidz tidak ditemukan.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $nama = trim((string) $this->request->getPost('nama'));
        $kamarId = $this->nullableInt($this->request->getPost('kamar_id'));
        $role = $this->request->getPost('role');

        if (!in_array((string) $role, ['0', '1'], true)) {
            return redirect()->to('/asatidz')
                ->withInput()
                ->with('error', 'Role yang dipilih tidak valid.');
        }

        $this->userModel->setValidationRule(
            'username',
            "required|min_length[3]|max_length[50]|is_unique[user.username,user_id,{$userId}]"
        );

        $data = [
            'username' => $username,
            'nama' => $nama,
            'role' => (int) $role,
        ];

        if (trim($password) !== '') {
            $this->userModel->setValidationRule('password', 'required|min_length[6]');
            $data['password'] = $password;
        } else {
            $this->userModel->setValidationRule('password', 'permit_empty');
        }

        if (!$this->userModel->update($userId, $data)) {
            return redirect()->to('/asatidz')
                ->withInput()
                ->with('error', 'Gagal memperbarui asatidz.')
                ->with('errors', $this->userModel->errors());
        }

        try {
            if (trim($password) !== '') {
                $this->passwordVault->store($userId, $password);
            }
            $this->assertKamarExists($kamarId);
            $this->kamarMap->set($userId, $kamarId);
        } catch (\Throwable $e) {
            return redirect()->to('/asatidz')->with('error', $e->getMessage());
        }

        return redirect()->to('/asatidz')->with('success', 'Asatidz berhasil diperbarui.');
    }

    public function delete($id)
    {
        $userId = (int) $id;
        $user = $this->userModel->find($userId);

        if (!$user || !UserModel::isUserRole($user['role'] ?? null)) {
            return redirect()->to('/asatidz')->with('error', 'Asatidz tidak ditemukan.');
        }

        if (!$this->userModel->delete($userId)) {
            return redirect()->to('/asatidz')->with('error', 'Gagal menghapus asatidz.');
        }

        $this->passwordVault->forget($userId);
        $this->kamarMap->remove($userId);

        return redirect()->to('/asatidz')->with('success', 'Asatidz berhasil dihapus.');
    }

    /**
     * Endpoint AJAX: dekripsi / tampilkan password dari vault.
     */
    public function revealPassword($id)
    {
        $userId = (int) $id;
        $user = $this->userModel->find($userId);

        if (!$user || !UserModel::isUserRole($user['role'] ?? null)) {
            return $this->response->setStatusCode(404)->setJSON([
                'success' => false,
                'message' => 'Asatidz tidak ditemukan.',
            ]);
        }

        $plain = $this->passwordVault->reveal($userId);
        if ($plain === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Password tidak bisa ditampilkan. Akun lama hanya punya hash bcrypt (one-way). Set ulang password untuk mengaktifkan dekripsi.',
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'password' => $plain,
        ]);
    }

    /** @return list<array{Kamar: int, Nama_Kamar: string}> */
    private function safeKamarList(): array
    {
        try {
            return $this->kamarLibrary->getAll();
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function assertKamarExists(?int $kamarId): void
    {
        if ($kamarId === null) {
            return;
        }

        if ($this->kamarLibrary->find($kamarId) === null) {
            throw new \InvalidArgumentException('Kamar yang dipilih tidak ditemukan.');
        }
    }

    private function nullableInt($value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (!is_numeric($value)) {
            return null;
        }

        $id = (int) $value;

        return $id > 0 ? $id : null;
    }
}
