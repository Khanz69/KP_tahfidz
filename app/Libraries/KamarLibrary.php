<?php

namespace App\Libraries;

use RuntimeException;

class KamarLibrary
{
    private string $filePath;

    public function __construct(?string $filePath = null)
    {
        $this->filePath = $filePath ?? APPPATH . 'Data/kamar.json';
    }

    /**
     * @return list<array{Kamar: int, Nama_Kamar: string}>
     */
    public function getAll(): array
    {
        return $this->read();
    }

    /**
     * @return array{Kamar: int, Nama_Kamar: string}|null
     */
    public function find(int $id): ?array
    {
        foreach ($this->read() as $kamar) {
            if ($kamar['Kamar'] === $id) {
                return $kamar;
            }
        }

        return null;
    }

    /**
     * @return array{Kamar: int, Nama_Kamar: string}
     */
    public function create(string $namaKamar): array
    {
        $namaKamar = trim($namaKamar);
        if ($namaKamar === '') {
            throw new \InvalidArgumentException('Nama kamar wajib diisi.');
        }

        $kamar = $this->read();
        $nextId = 1;
        foreach ($kamar as $item) {
            $nextId = max($nextId, $item['Kamar'] + 1);
        }

        $newKamar = ['Kamar' => $nextId, 'Nama_Kamar' => $namaKamar];
        $kamar[] = $newKamar;
        $this->write($kamar);

        return $newKamar;
    }

    /**
     * @return array{Kamar: int, Nama_Kamar: string}
     */
    public function update(int $id, string $namaKamar): array
    {
        $namaKamar = trim($namaKamar);
        if ($namaKamar === '') {
            throw new \InvalidArgumentException('Nama kamar wajib diisi.');
        }

        $kamar = $this->read();
        foreach ($kamar as &$item) {
            if ($item['Kamar'] === $id) {
                $item['Nama_Kamar'] = $namaKamar;
                $updatedKamar = $item;
                unset($item);
                $this->write($kamar);

                return $updatedKamar;
            }
        }
        unset($item);

        throw new \OutOfBoundsException('Kamar tidak ditemukan.');
    }

    public function delete(int $id): bool
    {
        $kamar = $this->read();
        $filtered = array_values(array_filter(
            $kamar,
            static fn (array $item): bool => $item['Kamar'] !== $id
        ));

        if (count($filtered) === count($kamar)) {
            return false;
        }

        $this->write($filtered);

        return true;
    }

    /**
     * @return list<array{Kamar: int, Nama_Kamar: string}>
     */
    private function read(): array
    {
        if (!is_file($this->filePath)) {
            throw new RuntimeException('File data kamar tidak ditemukan.');
        }

        $data = json_decode((string) file_get_contents($this->filePath), true);
        if (!is_array($data)) {
            throw new RuntimeException('Format data kamar tidak valid.');
        }

        return array_map(static function (array $item): array {
            return [
                'Kamar' => (int) ($item['Kamar'] ?? 0),
                'Nama_Kamar' => trim((string) ($item['Nama_Kamar'] ?? '')),
            ];
        }, $data);
    }

    /** @param list<array{Kamar: int, Nama_Kamar: string}> $data */
    private function write(array $data): void
    {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false || file_put_contents($this->filePath, $json . PHP_EOL, LOCK_EX) === false) {
            throw new RuntimeException('Data kamar gagal disimpan.');
        }
    }
}