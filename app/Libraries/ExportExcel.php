<?php

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportExcel
{
    public function santri(array $data, string $filename = 'Laporan_Hafalan.xlsx'): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Santri');

        $header = [
            'Nama Santri',
            'Kelas',
            'Kamar',
            'Tingkat',
            'Total Hafalan',
            'Total Halaman',
            'Progress Hafalan',
            'Status',
            'Kelancaran',
            'Makhroj',
            'Nilai Akhir',
            'Target Hafalan',
            'Target Juz',
            'Progress Juz',
        ];

        $sheet->fromArray($header, null, 'A1');

        $row = 2;
        foreach ($data as $santri) {
            $sheet->fromArray([
                $santri->Nama_Santri,
                $santri->Kelas,
                $santri->Kamar,
                $santri->Tingkat,
                $santri->Total_Hafalan,
                $santri->Total_Halaman,
                $santri->Progress_Hafalan,
                $santri->Status,
                $santri->Kelancaran,
                $santri->Makhroj,
                $santri->Nilai_Akhir,
                $santri->Target_Hafalan,
                $santri->Target_Juz,
                $santri->Progress_Juz,
            ], null, "A{$row}");
            $row++;
        }

        return $this->saveSpreadsheet($spreadsheet);
    }

    public function hafalan(array $rows, string $filename = 'Laporan_Mingguan.xlsx'): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Mingguan');

        // Sort by nama_santri
        usort($rows, function ($a, $b) {
            return strcmp($a['nama_santri'] ?? '', $b['nama_santri'] ?? '');
        });

        $headers = [
            'Nama Santri', 'Kamar', 'Kelas', 'Juz', 'Halaman',
            'Surat', 'Ayat', 'Tanggal Setor', 'Status', 'Keterangan',
        ];

        $sheet->fromArray($headers, null, 'A1');

        $excelRows = [];
        foreach ($rows as $row) {
            $excelRows[] = [
                $row['nama_santri'] ?? '',
                $row['kamar'] ?? '',
                $row['kelas'] ?? '',
                $row['juz'] ?? '',
                $row['halaman'] ?? '',
                $row['surat'] ?? '',
                $row['ayat'] ?? '',
                $row['tanggal_setor'] ?? '',
                $row['status'] ?? '',
                $row['keterangan'] ?? '',
            ];
        }

        if ($excelRows !== []) {
            $sheet->fromArray($excelRows, null, 'A2');
        }

        return $this->saveSpreadsheet($spreadsheet);
    }

    public function laporan(array $rows, string $filename = 'Laporan_Bulanan.xlsx'): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan Bulanan');

        $headers = [
            'Nama Santri', 'Kamar', 'Kelas', 'Juz', 'Surat Awal', 'Ayat Awal',
            'Surat Akhir', 'Ayat Akhir', 'Jumlah Baris', 'Status Hafalan',
            'Jenis Laporan', 'Tanggal Laporan', 'Tanggal Setor',
        ];

        $sheet->fromArray($headers, null, 'A1');

        // Kelompokkan hafalan per santri
        $hafalanBySantri = [];
        foreach ($rows as $row) {
            $santriId = $row['santri_id'] ?? null;
            if (!isset($hafalanBySantri[$santriId])) {
                $hafalanBySantri[$santriId] = [];
            }
            $hafalanBySantri[$santriId][] = $row;
        }

        $excelRows = [];
        foreach ($hafalanBySantri as $santriId => $hafalanList) {
            // Ambil hafalan terakhir dan sebelumnya
            $lastHafalan = end($hafalanList);
            $prevHafalan = (count($hafalanList) > 1) ? $hafalanList[count($hafalanList) - 2] : null;
            
            // Surat Awal dan Ayat Awal dari hafalan sebelumnya
            $suratAwal = $prevHafalan ? ($prevHafalan['surat_awal'] ?? $prevHafalan['surat'] ?? '') : '';
            $ayatAwal = $prevHafalan ? ($prevHafalan['ayat_awal'] ?? $prevHafalan['ayat'] ?? '') : '';
            
            // Surat Akhir dan Ayat Akhir dari hafalan terakhir
            $suratAkhir = $lastHafalan['surat_akhir'] ?? $lastHafalan['surat'] ?? '';
            $ayatAkhir = $lastHafalan['ayat_akhir'] ?? $lastHafalan['ayat'] ?? '';
            
            $excelRows[] = [
                $lastHafalan['nama_santri'] ?? '',
                $lastHafalan['kamar'] ?? '',
                $lastHafalan['kelas'] ?? '',
                $lastHafalan['juz'] ?? '',
                $suratAwal,
                $ayatAwal,
                $suratAkhir,
                $ayatAkhir,
                $lastHafalan['jumlah_baris'] ?? '',
                $lastHafalan['status'] ?? '',
                $lastHafalan['jenis_laporan'] ?? '',
                $lastHafalan['tanggal_laporan'] ?? '',
                $lastHafalan['tanggal_setor'] ?? '',
            ];
        }

        if ($excelRows !== []) {
            $sheet->fromArray($excelRows, null, 'A2');
        }

        return $this->saveSpreadsheet($spreadsheet);
    }

    public function all(array $santriObjects, array $hafalanRows, array $laporanRows): string
    {
        $spreadsheet = new Spreadsheet();

        $this->fillSantriSheet($spreadsheet->getActiveSheet(), $santriObjects);

        $hafalanSheet = $spreadsheet->createSheet();
        $this->fillHafalanSheet($hafalanSheet, $hafalanRows);

        $laporanSheet = $spreadsheet->createSheet();
        $this->fillLaporanSheet($laporanSheet, $laporanRows);

        $spreadsheet->setActiveSheetIndex(0);

        return $this->saveSpreadsheet($spreadsheet);
    }

    public function toCsv(array $headers, array $rows): string
    {
        $handle = fopen('php://temp', 'r+');
        fputcsv($handle, $headers);

        foreach ($rows as $row) {
            fputcsv($handle, $row);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return $content === false ? '' : $content;
    }

    public function santriCsv(array $objects): string
    {
        $headers = [
            'Nama Santri', 'Kelas', 'Kamar', 'Tingkat', 'Total Hafalan',
            'Total Halaman', 'Progress Hafalan', 'Status', 'Kelancaran',
            'Makhroj', 'Nilai Akhir', 'Target Hafalan', 'Target Juz', 'Progress Juz',
        ];

        $rows = [];
        foreach ($objects as $santri) {
            $rows[] = [
                $santri->Nama_Santri,
                $santri->Kelas,
                $santri->Kamar,
                $santri->Tingkat,
                $santri->Total_Hafalan,
                $santri->Total_Halaman,
                $santri->Progress_Hafalan,
                $santri->Status,
                $santri->Kelancaran,
                $santri->Makhroj,
                $santri->Nilai_Akhir,
                $santri->Target_Hafalan,
                $santri->Target_Juz,
                $santri->Progress_Juz,
            ];
        }

        return $this->toCsv($headers, $rows);
    }

    private function fillSantriSheet($sheet, array $objects): void
    {
        $sheet->setTitle('Data Santri');
        $sheet->fromArray([
            'Nama Santri', 'Kelas', 'Kamar', 'Tingkat', 'Total Hafalan',
            'Total Halaman', 'Progress Hafalan', 'Status', 'Kelancaran',
            'Makhroj', 'Nilai Akhir', 'Target Hafalan', 'Target Juz', 'Progress Juz',
        ], null, 'A1');

        $row = 2;
        foreach ($objects as $santri) {
            $sheet->fromArray([
                $santri->Nama_Santri,
                $santri->Kelas,
                $santri->Kamar,
                $santri->Tingkat,
                $santri->Total_Hafalan,
                $santri->Total_Halaman,
                $santri->Progress_Hafalan,
                $santri->Status,
                $santri->Kelancaran,
                $santri->Makhroj,
                $santri->Nilai_Akhir,
                $santri->Target_Hafalan,
                $santri->Target_Juz,
                $santri->Progress_Juz,
            ], null, "A{$row}");
            $row++;
        }
    }

    private function fillHafalanSheet($sheet, array $rows): void
    {
        $sheet->setTitle('Laporan Mingguan');
        
        // Sort by nama_santri
        usort($rows, function ($a, $b) {
            return strcmp($a['nama_santri'] ?? '', $b['nama_santri'] ?? '');
        });
        
        $sheet->fromArray([
            'Nama Santri', 'Kamar', 'Kelas', 'Juz', 'Halaman',
            'Surat', 'Ayat', 'Tanggal Setor', 'Status', 'Keterangan',
        ], null, 'A1');

        $excelRows = [];
        foreach ($rows as $row) {
            $excelRows[] = [
                $row['nama_santri'] ?? '',
                $row['kamar'] ?? '',
                $row['kelas'] ?? '',
                $row['juz'] ?? '',
                $row['halaman'] ?? '',
                $row['surat'] ?? '',
                $row['ayat'] ?? '',
                $row['tanggal_setor'] ?? '',
                $row['status'] ?? '',
                $row['keterangan'] ?? '',
            ];
        }

        if ($excelRows !== []) {
            $sheet->fromArray($excelRows, null, 'A2');
        }
    }

    private function fillLaporanSheet($sheet, array $rows): void
    {
        $sheet->setTitle('Laporan Bulanan');
        
        $sheet->fromArray([
            'Nama Santri', 'Kamar', 'Kelas', 'Juz', 'Surat Awal', 'Ayat Awal',
            'Surat Akhir', 'Ayat Akhir', 'Jumlah Baris', 'Status Hafalan',
            'Jenis Laporan', 'Tanggal Laporan', 'Tanggal Setor',
        ], null, 'A1');

        // Kelompokkan hafalan per santri
        $hafalanBySantri = [];
        foreach ($rows as $row) {
            $santriId = $row['santri_id'] ?? null;
            if (!isset($hafalanBySantri[$santriId])) {
                $hafalanBySantri[$santriId] = [];
            }
            $hafalanBySantri[$santriId][] = $row;
        }

        $excelRows = [];
        foreach ($hafalanBySantri as $santriId => $hafalanList) {
            // Ambil hafalan terakhir dan sebelumnya
            $lastHafalan = end($hafalanList);
            $prevHafalan = (count($hafalanList) > 1) ? $hafalanList[count($hafalanList) - 2] : null;
            
            // Surat Awal dan Ayat Awal dari hafalan sebelumnya
            $suratAwal = $prevHafalan ? ($prevHafalan['surat_awal'] ?? $prevHafalan['surat'] ?? '') : '';
            $ayatAwal = $prevHafalan ? ($prevHafalan['ayat_awal'] ?? $prevHafalan['ayat'] ?? '') : '';
            
            // Surat Akhir dan Ayat Akhir dari hafalan terakhir
            $suratAkhir = $lastHafalan['surat_akhir'] ?? $lastHafalan['surat'] ?? '';
            $ayatAkhir = $lastHafalan['ayat_akhir'] ?? $lastHafalan['ayat'] ?? '';
            
            $excelRows[] = [
                $lastHafalan['nama_santri'] ?? '',
                $lastHafalan['kamar'] ?? '',
                $lastHafalan['kelas'] ?? '',
                $lastHafalan['juz'] ?? '',
                $suratAwal,
                $ayatAwal,
                $suratAkhir,
                $ayatAkhir,
                $lastHafalan['jumlah_baris'] ?? '',
                $lastHafalan['status'] ?? '',
                $lastHafalan['jenis_laporan'] ?? '',
                $lastHafalan['tanggal_laporan'] ?? '',
                $lastHafalan['tanggal_setor'] ?? '',
            ];
        }

        if ($excelRows !== []) {
            $sheet->fromArray($excelRows, null, 'A2');
        }
    }

    private function saveSpreadsheet(Spreadsheet $spreadsheet): string
    {
        $writer = new Xlsx($spreadsheet);
        $temp = fopen('php://temp', 'r+');
        $writer->save($temp);
        rewind($temp);
        $content = stream_get_contents($temp);
        fclose($temp);

        return $content === false ? '' : $content;
    }
}
