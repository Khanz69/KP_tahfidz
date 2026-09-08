<?php

namespace App\Libraries;

use DateTimeImmutable;
use DateTimeInterface;
use InvalidArgumentException;
use RuntimeException;

class KurikulumLibrary
{
    private const DATE_FORMAT = 'Y-m-d';

    private string $filePath;

    public function __construct(?string $filePath = null)
    {
        $this->filePath = $filePath ?? APPPATH . 'Data/kurikulum.json';
    }

    /** @return array{Tahun_Ajaran: int, Start_Date: string, UTS: string, UAS: string} */
    public function get(): array
    {
        return $this->read();
    }

    /** @param int|string $tahunAjaran */
    public function create(int|string $tahunAjaran, string|DateTimeInterface $startDate, string|DateTimeInterface $uts, string|DateTimeInterface $uas): array
    {
        $data = $this->normalize($tahunAjaran, $startDate, $uts, $uas);
        $this->write($data);

        return $data;
    }

    /** @param int|string $tahunAjaran */
    public function update(int|string $tahunAjaran, string|DateTimeInterface $startDate, string|DateTimeInterface $uts, string|DateTimeInterface $uas): array
    {
        return $this->create($tahunAjaran, $startDate, $uts, $uas);
    }

    public function delete(): bool
    {
        if (!is_file($this->filePath)) {
            return false;
        }

        return file_put_contents($this->filePath, "{}\n", LOCK_EX) !== false;
    }

    /** @return array{Tahun_Ajaran: int, Start_Date: string, UTS: string, UAS: string} */
    private function read(): array
    {
        if (!is_file($this->filePath)) {
            throw new RuntimeException('File data kurikulum tidak ditemukan.');
        }

        $data = json_decode((string) file_get_contents($this->filePath), true);
        if (!is_array($data)) {
            throw new RuntimeException('Format data kurikulum tidak valid.');
        }

        return $this->normalize(
            $data['Tahun_Ajaran'] ?? 0,
            $data['Start_Date'] ?? '',
            $data['UTS'] ?? '',
            $data['UAS'] ?? ''
        );
    }

    /** @param int|string $tahunAjaran */
    private function normalize(int|string $tahunAjaran, string|DateTimeInterface $startDate, string|DateTimeInterface $uts, string|DateTimeInterface $uas): array
    {
        $year = filter_var($tahunAjaran, FILTER_VALIDATE_INT);
        if ($year === false || $year < 1900 || $year > 2100) {
            throw new InvalidArgumentException('Tahun ajaran tidak valid.');
        }

        return [
            'Tahun_Ajaran' => $year,
            'Start_Date' => $this->formatDate($startDate),
            'UTS' => $this->formatDate($uts),
            'UAS' => $this->formatDate($uas),
        ];
    }

    private function formatDate(string|DateTimeInterface $date): string
    {
        if ($date instanceof DateTimeInterface) {
            return $date->format(self::DATE_FORMAT);
        }

        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', trim($date));
        if ($parsed === false || $parsed->format(self::DATE_FORMAT) !== trim($date)) {
            throw new InvalidArgumentException('Tanggal harus berformat Y-m-d.');
        }

        return $parsed->format(self::DATE_FORMAT);
    }

    /** @param array{Tahun_Ajaran: int, Start_Date: string, UTS: string, UAS: string} $data */
    private function write(array $data): void
    {
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        if ($json === false || file_put_contents($this->filePath, $json . PHP_EOL, LOCK_EX) === false) {
            throw new RuntimeException('Data kurikulum gagal disimpan.');
        }
    }
}