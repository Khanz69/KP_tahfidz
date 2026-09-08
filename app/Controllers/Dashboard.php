<?php

namespace App\Controllers;

use App\Libraries\KurikulumLibrary;
use App\Models\SantriModel;
use App\Models\HafalanModel;
use App\Models\LaporanModel;
use App\Models\UserModel;
use App\Models\LogImportModel;
use App\Libraries\QuranLibrary;
use App\Libraries\SantriObjectify;
use App\Libraries\ExportExcel;

class Dashboard extends BaseController
{
    protected $santriModel;
    protected $hafalanModel;
    protected $laporanModel;
    protected $userModel;
    protected $logImportModel;
    protected $quranLibrary;
    protected $kurikulumLibrary;

    public function __construct()
    {
        $this->santriModel = new SantriModel();
        $this->hafalanModel = new HafalanModel();
        $this->laporanModel = new LaporanModel();
        $this->userModel = new UserModel();
        $this->logImportModel = new LogImportModel();
        $this->quranLibrary = new QuranLibrary();
        $this->kurikulumLibrary = new KurikulumLibrary();
    }

    public function index()
    {
        // Get statistics
        $data = [
            'title' => 'Dashboard - Sistem Monitoring Tahfidz',
            'santri_stats' => $this->getSantriStats(),
            'hafalan_stats' => $this->hafalanModel->getHafalanStats(),
            'laporan_stats' => $this->laporanModel->getLaporanStats(),
            'user_stats' => $this->userModel->getUserStats(),
            'import_stats' => $this->logImportModel->getImportStats(),
            'recent_hafalan' => $this->getRecentHafalan(),
            'recent_imports' => $this->logImportModel->getRecentImports(5),
            'chart_data' => $this->getChartData(),
            'top_santri_halaman' => $this->getTopSantriByHalaman(10),
            'distribusi_penghafal' => $this->getDistribusiPenghafal(),
            'distribusi_juz' => $this->getDistribusiJuz(),
            'distribusi_halaman' => $this->getDistribusiHalaman(),
            'notifikasi_hafalan' => $this->getNotifikasiHafalan()
        ];


        return view('dashboard/index', $data);
    }

    private function getNotifikasiHafalan(): ?array
    {
        $kurikulum = $this->kurikulumLibrary->get();
        $today = new \DateTimeImmutable('today');

        foreach (['UTS' => 'UTS', 'UAS' => 'UAS'] as $dateKey => $examName) {
            $examDate = \DateTimeImmutable::createFromFormat('!Y-m-d', $kurikulum[$dateKey]);
            if ($examDate === false) {
                continue;
            }

            $notificationStart = $examDate->modify('-14 days');
            if ($today < $notificationStart || $today >= $examDate) {
                continue;
            }

            $builder = $this->hafalanModel->db->table('hafalan');
            $builder->where('status', 'tidak_lulus');

            return [
                'jenis_ujian' => $examName,
                'tanggal_ujian' => $examDate->format('Y-m-d'),
                'sisa_hari' => (int) $today->diff($examDate)->days,
                'jumlah_belum_selesai' => (int) $builder->countAllResults(),
            ];
        }

        return null;
    }

    private function getSantriStats()
    {
        $builder = $this->santriModel->db->table('santri');
        $builder->select('
            COUNT(*) as total_santri,
            COUNT(DISTINCT angkatan) as total_angkatan,
            COUNT(DISTINCT kamar) as total_kamar,
            COUNT(DISTINCT kelas) as total_kelas
        ');
        
        return $builder->get()->getRowArray();
    }

    private function getRecentHafalan()
    {
        $builder = $this->hafalanModel->db->table('hafalan h');
        $builder->select('h.*, s.nama_santri, s.kamar, s.kelas');
        $builder->join('santri s', 'h.santri_id = s.santri_id');
        $builder->orderBy('h.tanggal_setor', 'DESC');
        $builder->limit(10);
        
        return $builder->get()->getResultArray();
    }

    private function getChartData()
    {
        // Data untuk chart hafalan per bulan (6 bulan terakhir)
        $builder = $this->hafalanModel->db->table('hafalan');
        $builder->select('
            DATE_FORMAT(tanggal_setor, "%Y-%m") as bulan,
            COUNT(*) as total_hafalan,
            COUNT(CASE WHEN status = "lulus" THEN 1 END) as hafalan_lulus,
            COUNT(CASE WHEN status = "tidak_lulus" THEN 1 END) as hafalan_tidak_lulus
        ');
        $builder->where('tanggal_setor >=', date('Y-m-01', strtotime('-5 months')));
        $builder->groupBy('DATE_FORMAT(tanggal_setor, "%Y-%m")');
        $builder->orderBy('bulan', 'ASC');
        
        return $builder->get()->getResultArray();
    }

    public function export()
    {
        // Export data functionality
        $data = [
            'title' => 'Export Data - Sistem Monitoring Tahfidz',
            'santri_data' => $this->santriModel->getSantriWithStats(),
            'hafalan_data' => $this->hafalanModel->getHafalanWithSantri(),
            'laporan_data' => $this->laporanModel->getLaporanWithDetails()
        ];

        return view('dashboard/export', $data);
    }

    public function exportDownload($type = 'santri', $format = 'excel')
    {
        $allowedTypes = ['santri', 'hafalan', 'laporan', 'all'];
        $allowedFormats = ['excel', 'csv'];

        if (!in_array($type, $allowedTypes, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (!in_array($format, $allowedFormats, true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $date = date('Y-m-d');
        $santriObjectify = new SantriObjectify($this->quranLibrary);
        $exportExcel = new ExportExcel();

        $santriRows = $this->santriModel->getSantriWithStats();
        $hafalanRows = $this->hafalanModel->getHafalanWithSantri();
        $laporanRows = $this->laporanModel->getLaporanWithDetails();
        $penilaianRows = $this->getPenilaianPerSantri();
        $santriObjects = $santriObjectify->fromRows($santriRows, $hafalanRows, $penilaianRows);

        if ($format === 'excel') {
            switch ($type) {
                case 'santri':
                    $filename = "tahfidz_santri_{$date}.xlsx";
                    $content = $exportExcel->santri($santriObjects, $filename);
                    $mime = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
                    break;
                case 'hafalan':
                    $filename = "tahfidz_hafalan_{$date}.xlsx";
                    $content = $exportExcel->hafalan($hafalanRows, $filename);
                    $mime = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
                    break;
                case 'laporan':
                    $filename = "tahfidz_laporan_{$date}.xlsx";
                    $content = $exportExcel->laporan($laporanRows, $filename);
                    $mime = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
                    break;
                default:
                    $filename = "tahfidz_all_data_{$date}.xlsx";
                    $content = $exportExcel->all($santriObjects, $hafalanRows, $laporanRows);
                    $mime = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
                    break;
            }
        } else {
            switch ($type) {
                case 'santri':
                    $filename = "tahfidz_santri_{$date}.csv";
                    $content = $exportExcel->santriCsv($santriObjects);
                    break;
                case 'hafalan':
                    $filename = "tahfidz_hafalan_{$date}.csv";
                    $content = $exportExcel->toCsv(
                        ['ID', 'Nama Santri', 'Kamar', 'Kelas', 'Juz', 'Halaman', 'Surat', 'Tanggal Setor', 'Status', 'Keterangan'],
                        array_map(static fn ($row) => [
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
                        ], $hafalanRows)
                    );
                    break;
                case 'laporan':
                    $filename = "tahfidz_laporan_{$date}.csv";
                    $content = $exportExcel->toCsv(
                        ['ID', 'Nama Santri', 'Kamar', 'Kelas', 'Juz', 'Surat', 'Status Hafalan', 'Jenis Laporan', 'Tanggal Laporan', 'Tanggal Setor'],
                        array_map(static fn ($row) => [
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
                        ], $laporanRows)
                    );
                    break;
                default:
                    $filename = "tahfidz_all_data_{$date}.csv";
                    $content = "=== DATA SANTRI ===\n"
                        . $exportExcel->santriCsv($santriObjects)
                        . "\n\n=== DATA HAFALAN ===\n"
                        . $exportExcel->toCsv(
                            ['ID', 'Nama Santri', 'Kamar', 'Kelas', 'Juz', 'Halaman', 'Surat', 'Tanggal Setor', 'Status', 'Keterangan'],
                            array_map(static fn ($row) => [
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
                            ], $hafalanRows)
                        )
                        . "\n\n=== DATA LAPORAN ===\n"
                        . $exportExcel->toCsv(
                            ['ID', 'Nama Santri', 'Kamar', 'Kelas', 'Juz', 'Surat', 'Status Hafalan', 'Jenis Laporan', 'Tanggal Laporan', 'Tanggal Setor'],
                            array_map(static fn ($row) => [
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
                            ], $laporanRows)
                        );
                    break;
            }

            $mime = 'text/csv; charset=UTF-8';
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($content);
    }

    private function getPenilaianPerSantri(): array
    {
        try {
            $builder = $this->santriModel->db->table('penilaian');
            $builder->select('
                santri_id,
                AVG(Nilai_Kelancaran) as kelancaran,
                AVG(Nilai_Makhroj) as makhroj,
                AVG(Nilai) as nilai_akhir
            ');
            $builder->groupBy('santri_id');

            return $builder->get()->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function getTopSantriByHalaman($limit = 10)
    {
        $builder = $this->hafalanModel->db->table('hafalan h');
        $builder->select('
            s.nama_santri,
            SUM(COALESCE(h.halaman,0)) as total_halaman
        ');
        $builder->join('santri s', 'h.santri_id = s.santri_id');
        $builder->groupBy('h.santri_id');
        $builder->orderBy('total_halaman', 'DESC');
        $builder->limit($limit);

        return $builder->get()->getResultArray();
    }

    /**
     * Menghitung jumlah distribusi santri (penghafal) per Juz,
     * berdasarkan posisi/halaman hafalan TERAKHIR (paling baru
     * tanggal setornya) dari masing-masing santri.
     *
     * Berbeda dengan chart "Tren Setoran Per Juz" yang menghitung
     * jumlah SETORAN per Juz, method ini menghitung jumlah SANTRI
     * yang saat ini berada/terakhir tercatat di Juz tersebut.
     */
    private function getDistribusiPenghafal()
    {
        // Ambil semua hafalan yang lulus, diurutkan dari yang terbaru,
        // supaya baris pertama untuk setiap santri_id adalah progres terakhirnya
        $builder = $this->hafalanModel->db->table('hafalan h');
        $builder->select('h.santri_id, h.halaman, h.tanggal_setor');
        $builder->where('h.status', 'lulus');
        $builder->where('h.halaman IS NOT NULL');
        $builder->orderBy('h.tanggal_setor', 'DESC');
        $rows = $builder->get()->getResultArray();

        // Ambil hanya progres (halaman) terbaru per santri
        $halamanTerakhirPerSantri = [];
        foreach ($rows as $row) {
            if (!isset($halamanTerakhirPerSantri[$row['santri_id']])) {
                $halamanTerakhirPerSantri[$row['santri_id']] = $row['halaman'];
            }
        }

        // Siapkan struktur distribusi untuk semua 30 Juz, diawali dengan total 0
        $distribusi = [];
        foreach ($this->quranLibrary->getAllJuz() as $juz) {
            $distribusi[$juz['Juz']] = [
                'juz'          => $juz['Juz'],
                'total_santri' => 0,
            ];
        }

        // Petakan progres tiap santri ke Juz yang sesuai menggunakan QuranLibrary
        foreach ($halamanTerakhirPerSantri as $halaman) {
            $juz = $this->quranLibrary->cariJuz((int) $halaman);

            if ($juz !== null) {
                $distribusi[$juz['Juz']]['total_santri']++;
            }
        }

        return array_values($distribusi);
    }

    /**
     * Jumlah SETORAN (baris hafalan) per Juz — untuk chart "Tren Setoran Per Juz".
     * Memastikan semua 30 Juz tetap muncul walaupun totalnya 0.
     */
    private function getDistribusiJuz()
    {
        $builder = $this->hafalanModel->db->table('hafalan');
        $builder->select('juz, COUNT(*) as total');
        $builder->groupBy('juz');
        $builder->orderBy('juz', 'ASC');
        $rows = $builder->get()->getResultArray();

        $distribusi = [];
        foreach (range(1, 30) as $j) {
            $distribusi[$j] = ['juz' => $j, 'total' => 0];
        }

        foreach ($rows as $row) {
            $distribusi[(int) $row['juz']]['total'] = (int) $row['total'];
        }

        return array_values($distribusi);
    }

    /**
     * Jumlah SETORAN (baris hafalan) per rentang halaman — untuk chart
     * "Tren Setoran Per Rentang Halaman". Rentang mengikuti label yang
     * dipakai di view: 1–50, 51–100, ..., 501–604 (11 bucket).
     */
    private function getDistribusiHalaman()
    {
        $builder = $this->hafalanModel->db->table('hafalan');
        $builder->select('halaman');
        $builder->where('halaman IS NOT NULL');
        $rows = $builder->get()->getResultArray();

        $batasAtas = [50, 100, 150, 200, 250, 300, 350, 400, 450, 500, 604];
        $distribusi = array_fill(0, count($batasAtas), 0);

        foreach ($rows as $row) {
            $halaman = (int) $row['halaman'];

            foreach ($batasAtas as $i => $batas) {
                if ($halaman <= $batas) {
                    $distribusi[$i]++;
                    break;
                }
            }
        }

        return $distribusi;
    }

}