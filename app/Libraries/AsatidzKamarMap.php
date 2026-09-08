<?php

namespace App\Libraries;

use RuntimeException;

/**
 * Mapping user_id asatidz → id kamar (dari kamar.json).
 */
class AsatidzKamarMap
{
    private string $filePath;

    public function __construct(?string $filePath = null)
    {
        $this->filePath = $filePath ?? APPPATH . 'Data/asatidz_kamar.json';
    }

    /** @return array<string, int> user_id => Kamar id */
    public function all(): array
    {
        return $this->read();
    }

    public function get(int $userId): ?int
    {
        $map = $this->read();
        $key = (string) $userId;

        return isset($map[$key]) ? (int) $map[$key] : null;
    }

    public function set(int $userId, ?int $kamarId): void
    {
        $map = $this->read();
        $key = (string) $userId;

        if ($kamarId === null || $kamarId <= 0) {
            unset($map[$key]);
        } else {
            $map[$key] = $kamarId;
        }

        $this->write($map);
    }

    public function remove(int $userId): void
    {
        $this->set($userId, null);
    }

    /** @return array<string, int> */
    private function read(): array
    {
        if (!is_file($this->filePath)) {
            return [];
        }

        $data = json_decode((string) file_get_contents($this->filePath), true);
        if (!is_array($data)) {
            return [];
        }

        $result = [];
        foreach ($data as $userId => $kamarId) {
            $result[(string) $userId] = (int) $kamarId;
        }

        return $result;
    }

    /** @param array<string, int> $data */
    private function write(array $data): void
    {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false || file_put_contents($this->filePath, $json . PHP_EOL, LOCK_EX) === false) {
            throw new RuntimeException('Gagal menyimpan mapping asatidz-kamar.');
        }
    }
}
