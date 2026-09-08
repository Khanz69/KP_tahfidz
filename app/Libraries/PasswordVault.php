<?php

namespace App\Libraries;

use RuntimeException;

/**
 * Menyimpan salinan password terenkripsi (reversible) untuk tampilan admin.
 * Login tetap memakai hash bcrypt di tabel user.
 */
class PasswordVault
{
    private string $filePath;
    private string $secret;

    public function __construct(?string $filePath = null, ?string $secret = null)
    {
        $this->filePath = $filePath ?? WRITEPATH . 'asatidz_passwords.json';
        $this->secret = $secret ?? $this->resolveSecret();
    }

    public function store(int $userId, string $plainPassword): void
    {
        $data = $this->read();
        $data[(string) $userId] = $this->encrypt($plainPassword);
        $this->write($data);
    }

    public function reveal(int $userId): ?string
    {
        $data = $this->read();
        $cipher = $data[(string) $userId] ?? null;
        if ($cipher === null || $cipher === '') {
            return null;
        }

        try {
            return $this->decrypt($cipher);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function forget(int $userId): void
    {
        $data = $this->read();
        unset($data[(string) $userId]);
        $this->write($data);
    }

    private function encrypt(string $plain): string
    {
        $iv = random_bytes(16);
        $encrypted = openssl_encrypt($plain, 'AES-256-CBC', $this->secret, OPENSSL_RAW_DATA, $iv);
        if ($encrypted === false) {
            throw new RuntimeException('Gagal mengenkripsi password.');
        }

        return base64_encode($iv . $encrypted);
    }

    private function decrypt(string $payload): string
    {
        $raw = base64_decode($payload, true);
        if ($raw === false || strlen($raw) < 17) {
            throw new RuntimeException('Payload enkripsi tidak valid.');
        }

        $iv = substr($raw, 0, 16);
        $cipher = substr($raw, 16);
        $plain = openssl_decrypt($cipher, 'AES-256-CBC', $this->secret, OPENSSL_RAW_DATA, $iv);
        if ($plain === false) {
            throw new RuntimeException('Gagal mendekripsi password.');
        }

        return $plain;
    }

    private function resolveSecret(): string
    {
        $key = env('encryption.key') ?: (config('Encryption')->key ?? '');
        if (is_string($key) && str_starts_with($key, 'hex2bin:')) {
            $bin = @hex2bin(substr($key, 8));
            if ($bin !== false && $bin !== '') {
                return hash('sha256', $bin, true);
            }
        }

        if (is_string($key) && $key !== '') {
            return hash('sha256', $key, true);
        }

        // Fallback lokal (proyek KP) agar fitur dekripsi tetap jalan tanpa .env key.
        return hash('sha256', 'kp_tahfidz_asatidz_vault_v1', true);
    }

    /** @return array<string, string> */
    private function read(): array
    {
        if (!is_file($this->filePath)) {
            return [];
        }

        $data = json_decode((string) file_get_contents($this->filePath), true);
        return is_array($data) ? $data : [];
    }

    /** @param array<string, string> $data */
    private function write(array $data): void
    {
        $dir = dirname($this->filePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false || file_put_contents($this->filePath, $json . PHP_EOL, LOCK_EX) === false) {
            throw new RuntimeException('Gagal menyimpan vault password.');
        }
    }
}
