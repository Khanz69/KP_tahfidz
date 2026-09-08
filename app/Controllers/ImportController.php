<?php

namespace App\Controllers;

use App\Libraries\ImportExcel;
use App\Models\HafalanModel;
use App\Models\LaporanModel;
use App\Models\LogImportModel;
use App\Models\SantriModel;

/**
 * Alur import:
 * 1. Terima file Excel dari form
 * 2. Baca sheet lewat ImportExcel (library baca saja)
 * 3. Cocokkan baris dengan SantriModel / HafalanModel (dan LaporanModel)
 * 4. Insert lewat model
 */
class ImportController extends BaseController
{
    protected SantriModel $santriModel;
    protected HafalanModel $hafalanModel;
    protected LaporanModel $laporanModel;
    protected LogImportModel $logImportModel;

    public function __construct()
    {
        $this->santriModel = new SantriModel();
        $this->hafalanModel = new HafalanModel();
        $this->laporanModel = new LaporanModel();
        $this->logImportModel = new LogImportModel();
    }

    public function index()
    {
        return view('import/index', [
            'title' => 'Import Data - Sistem Monitoring Tahfidz',
            'import_stats' => $this->logImportModel->getImportStats(),
            'log_imports' => $this->logImportModel->getLogImportWithUser(),
        ]);
    }

    public function process()
    {
        $rules = [
            'file_excel' => [
                'label' => 'File Excel',
                'rules' => 'uploaded[file_excel]|ext_in[file_excel,xlsx,xls]|max_size[file_excel,10240]',
            ],
            'tipe_import' => [
                'label' => 'Tipe Import',
                'rules' => 'required|in_list[santri,hafalan,laporan,all]',
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 1. Terima file
        $file = $this->request->getFile('file_excel');
        $tipeImport = (string) $this->request->getPost('tipe_import');

        if ($file === null || !$file->isValid()) {
            return redirect()->back()->with('error', 'File Excel tidak valid.');
        }

        $uploadPath = WRITEPATH . 'uploads/import';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $originalName = $file->getClientName();
        $newName = $file->getRandomName();
        $filePath = null;

        try {
            $file->move($uploadPath, $newName);
            $filePath = $uploadPath . DIRECTORY_SEPARATOR . $newName;

            // 2. Baca Excel (ImportExcel hanya membaca)
            $importer = (new ImportExcel())->load($filePath);

            // 3–4. Cocokkan ke model lalu insert
            $result = $this->importByType($importer, $tipeImport);

            $totalImported = (int) ($result['total'] ?? 0);
            $errors = $result['errors'] ?? [];

            if ($totalImported > 0) {
                $user = $this->getCurrentUser();
                $userId = is_object($user)
                    ? ($user->user_id ?? null)
                    : ($user['user_id'] ?? null);

                if ($userId !== null) {
                    $this->logImportModel->insert([
                        'user_id' => $userId,
                        'jumlah_data' => $totalImported,
                        'sumber_file' => $originalName,
                    ]);
                }
            }

            @unlink($filePath);

            if ($totalImported === 0) {
                $message = 'Tidak ada data yang berhasil diimpor.';
                if ($errors !== []) {
                    $message .= ' ' . implode(' ', array_slice($errors, 0, 5));
                }

                return redirect()->to('/import')->with('error', $message)->with('errors', $errors);
            }

            $summary = sprintf(
                'Import berhasil: %d data (%s).',
                $totalImported,
                implode(', ', array_filter([
                    ($result['santri'] ?? 0) > 0 ? ($result['santri'] . ' santri') : null,
                    ($result['hafalan'] ?? 0) > 0 ? ($result['hafalan'] . ' hafalan') : null,
                    ($result['laporan'] ?? 0) > 0 ? ($result['laporan'] . ' laporan') : null,
                ]))
            );

            if ($errors !== []) {
                return redirect()->to('/import')
                    ->with('success', $summary . ' Beberapa baris gagal diproses.')
                    ->with('errors', $errors);
            }

            return redirect()->to('/import')->with('success', $summary);
        } catch (\Throwable $e) {
            if ($filePath !== null && is_file($filePath)) {
                @unlink($filePath);
            }

            log_message('error', 'Import Excel gagal: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Gagal mengimpor file: ' . $e->getMessage());
        }
    }

    /**
     * Urutan penting untuk tipe "all": santri dulu, baru hafalan/laporan
     * (hafalan butuh santri_id yang sudah ada).
     */
    protected function importByType(ImportExcel $importer, string $tipe): array
    {
        $result = [
            'santri' => 0,
            'hafalan' => 0,
            'laporan' => 0,
            'total' => 0,
            'errors' => [],
        ];

        if ($tipe === 'santri' || $tipe === 'all') {
            $santriResult = $this->importSantri($importer->santri());
            $result['santri'] = $santriResult['imported'];
            $result['errors'] = array_merge($result['errors'], $santriResult['errors']);
        }

        if ($tipe === 'hafalan' || $tipe === 'all') {
            $hafalanResult = $this->importHafalan($importer->hafalan());
            $result['hafalan'] = $hafalanResult['imported'];
            $result['errors'] = array_merge($result['errors'], $hafalanResult['errors']);
        }

        if ($tipe === 'laporan' || $tipe === 'all') {
            $laporanResult = $this->importLaporan($importer->laporan());
            $result['laporan'] = $laporanResult['imported'];
            $result['errors'] = array_merge($result['errors'], $laporanResult['errors']);
        }

        $result['total'] = $result['santri'] + $result['hafalan'] + $result['laporan'];

        return $result;
    }

    /**
     * Map baris Excel → allowedFields SantriModel, skip jika nama sudah ada.
     */
    protected function importSantri(array $rows): array
    {
        $imported = 0;
        $errors = [];
        $santriCache = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2;
            $nama = trim((string) ($row['nama_santri'] ?? ''));

            if ($nama === '') {
                $errors[] = "Data Santri baris {$line}: Nama Santri wajib diisi.";
                continue;
            }

            if ($this->resolveSantriId($nama, $santriCache) !== null) {
                continue; // sudah ada di DB — dilewati
            }

            $data = [
                'nama_santri' => $nama,
                'kamar' => $this->nullableString($row['kamar'] ?? null),
                'kelas' => $this->nullableString($row['kelas'] ?? null),
                'angkatan' => $this->parseAngkatan($row['tingkat'] ?? $row['angkatan'] ?? null),
                'tanggal_masuk' => $this->normalizeDate($row['tanggal_masuk'] ?? null),
            ];

            if (!$this->santriModel->insert($data)) {
                $errors[] = "Data Santri baris {$line}: " . implode(' ', $this->santriModel->errors());
                continue;
            }

            $santriCache[mb_strtolower($nama)] = (int) $this->santriModel->getInsertID();
            $imported++;
        }

        return ['imported' => $imported, 'errors' => $errors];
    }

    /**
     * Cocokkan nama_santri → santri_id, lalu insert ke HafalanModel.
     */
    protected function importHafalan(array $rows): array
    {
        $imported = 0;
        $errors = [];
        $santriCache = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2;
            $nama = trim((string) ($row['nama_santri'] ?? ''));

            if ($nama === '') {
                $errors[] = "Data Hafalan baris {$line}: Nama Santri wajib diisi.";
                continue;
            }

            $santriId = $this->resolveSantriId($nama, $santriCache);
            if ($santriId === null) {
                $errors[] = "Data Hafalan baris {$line}: Santri '{$nama}' tidak ditemukan.";
                continue;
            }

            $status = $this->normalizeStatus($row['status'] ?? $row['status_hafalan'] ?? null);
            if ($status === null) {
                $errors[] = "Data Hafalan baris {$line}: Status harus lulus/tidak_lulus.";
                continue;
            }

            $juz = $this->nullableInt($row['juz'] ?? null);
            $tanggalSetor = $this->normalizeDate($row['tanggal_setor'] ?? null);

            if ($juz === null) {
                $errors[] = "Data Hafalan baris {$line}: Juz wajib diisi.";
                continue;
            }

            if ($tanggalSetor === null) {
                $errors[] = "Data Hafalan baris {$line}: Tanggal Setor wajib diisi.";
                continue;
            }

            // Field wajib sesuai HafalanModel
            $data = [
                'santri_id' => $santriId,
                'juz' => $juz,
                'tanggal_setor' => $tanggalSetor,
                'status' => $status,
            ];

            // Field opsional (permit_empty di model)
            $halaman = $this->nullableInt($row['halaman'] ?? null);
            $surat = $this->nullableString($row['surat'] ?? null);
            $ayat = $this->nullableInt($row['ayat'] ?? null);
            $keterangan = $this->nullableString($row['keterangan'] ?? null);

            if ($halaman !== null) {
                $data['halaman'] = $halaman;
            }
            if ($surat !== null) {
                $data['surat'] = $surat;
            }
            if ($ayat !== null) {
                $data['ayat'] = $ayat;
            }
            if ($keterangan !== null) {
                $data['keterangan'] = $keterangan;
            }

            try {
                if (!$this->hafalanModel->insert($data)) {
                    $errors[] = "Data Hafalan baris {$line}: " . implode(' ', $this->hafalanModel->errors());
                    continue;
                }
            } catch (\Throwable $e) {
                $errors[] = "Data Hafalan baris {$line}: " . $e->getMessage();
                continue;
            }

            $imported++;
        }

        return ['imported' => $imported, 'errors' => $errors];
    }

    /**
     * Cocokkan nama_santri → santri_id, lalu insert ke LaporanModel.
     */
    protected function importLaporan(array $rows): array
    {
        $imported = 0;
        $errors = [];
        $santriCache = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2;
            $nama = trim((string) ($row['nama_santri'] ?? ''));

            if ($nama === '') {
                $errors[] = "Data Laporan baris {$line}: Nama Santri wajib diisi.";
                continue;
            }

            $santriId = $this->resolveSantriId($nama, $santriCache);
            if ($santriId === null) {
                $errors[] = "Data Laporan baris {$line}: Santri '{$nama}' tidak ditemukan.";
                continue;
            }

            $jenis = strtolower(trim((string) ($row['jenis_laporan'] ?? '')));
            if (!in_array($jenis, ['mingguan', 'bulanan', 'semesteran'], true)) {
                $errors[] = "Data Laporan baris {$line}: Jenis laporan harus mingguan/bulanan/semesteran.";
                continue;
            }

            $tanggalLaporan = $this->normalizeDate($row['tanggal_laporan'] ?? null);
            if ($tanggalLaporan === null) {
                $errors[] = "Data Laporan baris {$line}: Tanggal Laporan wajib diisi.";
                continue;
            }

            $data = [
                'santri_id' => $santriId,
                'jenis_laporan' => $jenis,
                'tanggal_laporan' => $tanggalLaporan,
            ];

            if (!$this->laporanModel->insert($data)) {
                $errors[] = "Data Laporan baris {$line}: " . implode(' ', $this->laporanModel->errors());
                continue;
            }

            $imported++;
        }

        return ['imported' => $imported, 'errors' => $errors];
    }

    /**
     * Cari santri_id berdasarkan nama (case-insensitive, trim).
     */
    protected function resolveSantriId(string $namaSantri, array &$cache): ?int
    {
        $key = mb_strtolower($namaSantri);

        if (array_key_exists($key, $cache)) {
            return $cache[$key];
        }

        $db = $this->santriModel->db;
        $santri = $this->santriModel
            ->builder()
            ->select('santri_id')
            ->where('LOWER(TRIM(nama_santri)) = ' . $db->escape($key), null, false)
            ->get()
            ->getRowArray();

        $cache[$key] = $santri ? (int) $santri['santri_id'] : null;

        return $cache[$key];
    }

    /** "Angkatan 2024" → 2024 */
    protected function parseAngkatan($value): ?int
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $value = trim((string) $value);

        if (is_numeric($value)) {
            return (int) $value;
        }

        if (preg_match('/(\d{4})/', $value, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }

    protected function normalizeStatus($status): ?string
    {
        if ($status === null || trim((string) $status) === '') {
            return null;
        }

        $normalized = strtolower(trim((string) $status));
        $normalized = str_replace([' ', '-'], '_', $normalized);

        if (in_array($normalized, ['lulus', 'tidak_lulus'], true)) {
            return $normalized;
        }

        return null;
    }

    protected function normalizeDate($value): ?string
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $value = trim((string) $value);

        if (is_numeric($value)) {
            try {
                $date = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float) $value);
                return $date->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        }

        $timestamp = strtotime($value);
        if ($timestamp === false) {
            return null;
        }

        return date('Y-m-d', $timestamp);
    }

    protected function nullableString($value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    protected function nullableInt($value): ?int
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        if (!is_numeric($value)) {
            return null;
        }

        return (int) $value;
    }
}
