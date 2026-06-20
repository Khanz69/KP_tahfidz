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

    public function hafalan(array $rows, string $filename = 'Data_Hafalan.xlsx'): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Hafalan');

        $headers = [
            'ID', 'Nama Santri', 'Kamar', 'Kelas', 'Juz', 'Halaman',
            'Surat', 'Tanggal Setor', 'Status', 'Keterangan',
        ];

        $sheet->fromArray($headers, null, 'A1');

        $excelRows = [];
        foreach ($rows as $row) {
            $excelRows[] = [
                $row['hafalan_id'] ?? '',
                $row['nama_santri'] ?? '',
                $row['kamar'] ?? '',
                $row['kelas'] ?? '',
                $row['juz'] ?? '',
                $row['halaman'] ?? '',
                $row['surat'] ?? '',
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

    public function laporan(array $rows, string $filename = 'Data_Laporan.xlsx'): string
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Laporan');

        $headers = [
            'ID', 'Nama Santri', 'Kamar', 'Kelas', 'Juz', 'Surat',
            'Status Hafalan', 'Jenis Laporan', 'Tanggal Laporan', 'Tanggal Setor',
        ];

        $sheet->fromArray($headers, null, 'A1');

        $excelRows = [];
        foreach ($rows as $row) {
            $excelRows[] = [
                $row['laporan_id'] ?? '',
                $row['nama_santri'] ?? '',
                $row['kamar'] ?? '',
                $row['kelas'] ?? '',
                $row['juz'] ?? '',
                $row['surat'] ?? '',
                $row['status'] ?? '',
                $row['jenis_laporan'] ?? '',
                $row['tanggal_laporan'] ?? '',
                $row['tanggal_setor'] ?? '',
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
        $hafalanSheet->setTitle('Data Hafalan');
        $this->fillHafalanSheet($hafalanSheet, $hafalanRows);

        $laporanSheet = $spreadsheet->createSheet();
        $laporanSheet->setTitle('Data Laporan');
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
        $sheet->fromArray([
            'ID', 'Nama Santri', 'Kamar', 'Kelas', 'Juz', 'Halaman',
            'Surat', 'Tanggal Setor', 'Status', 'Keterangan',
        ], null, 'A1');

        $excelRows = [];
        foreach ($rows as $row) {
            $excelRows[] = [
                $row['hafalan_id'] ?? '',
                $row['nama_santri'] ?? '',
                $row['kamar'] ?? '',
                $row['kelas'] ?? '',
                $row['juz'] ?? '',
                $row['halaman'] ?? '',
                $row['surat'] ?? '',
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
        $sheet->fromArray([
            'ID', 'Nama Santri', 'Kamar', 'Kelas', 'Juz', 'Surat',
            'Status Hafalan', 'Jenis Laporan', 'Tanggal Laporan', 'Tanggal Setor',
        ], null, 'A1');

        $excelRows = [];
        foreach ($rows as $row) {
            $excelRows[] = [
                $row['laporan_id'] ?? '',
                $row['nama_santri'] ?? '',
                $row['kamar'] ?? '',
                $row['kelas'] ?? '',
                $row['juz'] ?? '',
                $row['surat'] ?? '',
                $row['status'] ?? '',
                $row['jenis_laporan'] ?? '',
                $row['tanggal_laporan'] ?? '',
                $row['tanggal_setor'] ?? '',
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
