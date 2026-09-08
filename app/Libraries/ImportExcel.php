<?php

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ImportExcel
{
    protected ?Spreadsheet $spreadsheet = null;

    /**
     * Header Excel (label) → key snake_case untuk controller/model.
     */
    protected array $headerMap = [
        'nama santri'      => 'nama_santri',
        'kelas'            => 'kelas',
        'kamar'            => 'kamar',
        'tingkat'          => 'tingkat',
        'angkatan'         => 'angkatan',
        'tanggal masuk'    => 'tanggal_masuk',
        'juz'              => 'juz',
        'halaman'          => 'halaman',
        'surat'            => 'surat',
        'ayat'             => 'ayat',
        'tanggal setor'    => 'tanggal_setor',
        'status'           => 'status',
        'status hafalan'   => 'status_hafalan',
        'keterangan'       => 'keterangan',
        'jenis laporan'    => 'jenis_laporan',
        'tanggal laporan'  => 'tanggal_laporan',
        'surat awal'       => 'surat_awal',
        'ayat awal'        => 'ayat_awal',
        'surat akhir'      => 'surat_akhir',
        'ayat akhir'       => 'ayat_akhir',
        'jumlah baris'     => 'jumlah_baris',
    ];

    public function load(string $filePath): self
    {
        if (!is_file($filePath)) {
            throw new \InvalidArgumentException('File Excel tidak ditemukan: ' . $filePath);
        }

        $this->spreadsheet = IOFactory::load($filePath);

        return $this;
    }

    /**
     * Baca sheet Data Santri (sama judul dengan ExportExcel).
     *
     * @return list<array<string, mixed>>
     */
    public function santri(): array
    {
        return $this->readSheet(['Data Santri']);
    }

    /**
     * Baca sheet hafalan.
     * Utama: Laporan Mingguan (ExportExcel). Alias: Data Hafalan (view import).
     *
     * @return list<array<string, mixed>>
     */
    public function hafalan(): array
    {
        return $this->readSheet(['Laporan Mingguan', 'Data Hafalan']);
    }

    /**
     * Baca sheet laporan.
     * Utama: Laporan Bulanan (ExportExcel). Alias: Data Laporan (view import).
     *
     * @return list<array<string, mixed>>
     */
    public function laporan(): array
    {
        return $this->readSheet(['Laporan Bulanan', 'Data Laporan']);
    }

    /**
     * Baca semua sheet yang dikenal (santri + hafalan + laporan).
     *
     * @return array{santri: list, hafalan: list, laporan: list}
     */
    public function all(): array
    {
        return [
            'santri'  => $this->santri(),
            'hafalan' => $this->hafalan(),
            'laporan' => $this->laporan(),
        ];
    }

    /**
     * @param list<string> $sheetNames nama sheet yang dicoba berurutan
     * @return list<array<string, mixed>>
     */
    private function readSheet(array $sheetNames): array
    {
        $sheet = $this->findSheet($sheetNames);
        if ($sheet === null) {
            return [];
        }

        return $this->parseSheet($sheet);
    }

    /**
     * @param list<string> $names
     */
    private function findSheet(array $names): ?Worksheet
    {
        if ($this->spreadsheet === null) {
            throw new \RuntimeException('Spreadsheet belum di-load. Panggil load() terlebih dahulu.');
        }

        foreach ($names as $name) {
            $sheet = $this->spreadsheet->getSheetByName($name);
            if ($sheet !== null) {
                return $sheet;
            }
        }

        // Fallback: cocokkan case-insensitive
        foreach ($this->spreadsheet->getAllSheets() as $sheet) {
            $title = trim($sheet->getTitle());
            foreach ($names as $name) {
                if (strcasecmp($title, $name) === 0) {
                    return $sheet;
                }
            }
        }

        return null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function parseSheet(Worksheet $sheet): array
    {
        $highestRow = (int) $sheet->getHighestDataRow();
        $highestColumn = $sheet->getHighestDataColumn();
        $highestColumnIndex = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($highestColumn);

        if ($highestRow < 1) {
            return [];
        }

        // Baris 1 = header (PhpSpreadsheet 5: getCell([col, row]))
        $columnKeys = [];
        for ($col = 1; $col <= $highestColumnIndex; $col++) {
            $raw = $sheet->getCell([$col, 1])->getValue();
            $label = $this->normalizeHeaderLabel($raw);
            $columnKeys[$col] = $this->headerMap[$label] ?? null;
        }

        $rows = [];
        for ($row = 2; $row <= $highestRow; $row++) {
            $assoc = [];
            $hasValue = false;

            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                $key = $columnKeys[$col] ?? null;
                if ($key === null) {
                    continue;
                }

                $value = $sheet->getCell([$col, $row])->getCalculatedValue();
                if ($value !== null && trim((string) $value) !== '') {
                    $hasValue = true;
                }

                $assoc[$key] = $value;
            }

            if ($hasValue) {
                $rows[] = $assoc;
            }
        }

        return $rows;
    }

    private function normalizeHeaderLabel($value): string
    {
        if ($value === null) {
            return '';
        }

        $label = strtolower(trim((string) $value));
        $label = preg_replace('/\s+/', ' ', $label) ?? $label;

        return $label;
    }
}
