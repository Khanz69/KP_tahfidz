<?php

namespace App\Libraries;

class SantriObjectify
{
    protected QuranLibrary $quranLibrary;

    private const TOTAL_MUSHAF_PAGES = 604;
    private const TARGET_JUZ = 30;

    public function __construct(?QuranLibrary $quranLibrary = null)
    {
        $this->quranLibrary = $quranLibrary ?? new QuranLibrary();
    }

    /**
     * Ubah baris database menjadi objek santri siap export.
     *
     * @return list<object>
     */
    public function fromRows(array $santriRows, array $hafalanRows = [], array $penilaianRows = []): array
    {
        $hafalanIndex = $this->buildHafalanIndex($hafalanRows);
        $penilaianIndex = $this->buildPenilaianIndex($penilaianRows);
        $objects = [];

        foreach ($santriRows as $row) {
            $santriId = (int) ($row['santri_id'] ?? 0);
            $hafalan = $hafalanIndex[$santriId] ?? [];
            $penilaian = $penilaianIndex[$santriId] ?? [];

            $totalHalaman = (int) ($hafalan['total_halaman'] ?? 0);
            $latestHalaman = $hafalan['latest_lulus_halaman'] ?? null;
            $progressPercent = self::TOTAL_MUSHAF_PAGES > 0
                ? round(($totalHalaman / self::TOTAL_MUSHAF_PAGES) * 100, 1)
                : 0;

            $progressJuz = '-';
            if ($latestHalaman !== null) {
                $juzInfo = $this->quranLibrary->cariJuz((int) $latestHalaman);
                $progressJuz = $juzInfo !== null ? (string) $juzInfo['Juz'] : '-';
            }

            $object = new \stdClass();
            $object->Nama_Santri = $row['nama_santri'] ?? '-';
            $object->Kelas = $row['kelas'] ?? '-';
            $object->Kamar = $row['kamar'] ?? '-';
            $object->Tingkat = !empty($row['angkatan'])
                ? 'Angkatan ' . $row['angkatan']
                : ($row['kelas'] ?? '-');

            $object->Total_Hafalan = (int) ($row['total_hafalan'] ?? 0);
            $object->Total_Halaman = $totalHalaman;
            $object->Progress_Hafalan = $totalHalaman > 0
                ? $totalHalaman . ' hal (' . $progressPercent . '%)'
                : '0 hal (0%)';
            $object->Status = $this->resolveStatus($hafalan, $row);

            $object->Kelancaran = isset($penilaian['kelancaran'])
                ? round((float) $penilaian['kelancaran'], 1)
                : '-';
            $object->Makhroj = isset($penilaian['makhroj'])
                ? round((float) $penilaian['makhroj'], 1)
                : '-';
            $object->Nilai_Akhir = isset($penilaian['nilai_akhir'])
                ? round((float) $penilaian['nilai_akhir'], 1)
                : '-';

            $object->Target_Hafalan = self::TOTAL_MUSHAF_PAGES . ' hal';
            $object->Target_Juz = (string) self::TARGET_JUZ;
            $object->Progress_Juz = $progressJuz;

            $objects[] = $object;
        }

        return $objects;
    }

    private function buildHafalanIndex(array $hafalanRows): array
    {
        $index = [];

        foreach ($hafalanRows as $row) {
            $santriId = (int) ($row['santri_id'] ?? 0);
            if ($santriId === 0) {
                continue;
            }

            if (!isset($index[$santriId])) {
                $index[$santriId] = [
                    'total_halaman' => 0,
                    'latest_status' => null,
                    'latest_tanggal' => null,
                    'latest_lulus_halaman' => null,
                    'latest_lulus_tanggal' => null,
                ];
            }

            if (($row['status'] ?? '') === 'lulus' && !empty($row['halaman'])) {
                $index[$santriId]['total_halaman'] += (int) $row['halaman'];
            }

            $tanggalSetor = $row['tanggal_setor'] ?? null;
            if ($tanggalSetor !== null
                && ($index[$santriId]['latest_tanggal'] === null
                    || $tanggalSetor >= $index[$santriId]['latest_tanggal'])) {
                $index[$santriId]['latest_tanggal'] = $tanggalSetor;
                $index[$santriId]['latest_status'] = $row['status'] ?? null;
            }

            if (($row['status'] ?? '') === 'lulus'
                && !empty($row['halaman'])
                && ($index[$santriId]['latest_lulus_tanggal'] === null
                    || $tanggalSetor >= $index[$santriId]['latest_lulus_tanggal'])) {
                $index[$santriId]['latest_lulus_tanggal'] = $tanggalSetor;
                $index[$santriId]['latest_lulus_halaman'] = (int) $row['halaman'];
            }
        }

        return $index;
    }

    private function buildPenilaianIndex(array $penilaianRows): array
    {
        $index = [];

        foreach ($penilaianRows as $row) {
            $santriId = (int) ($row['santri_id'] ?? 0);
            if ($santriId === 0) {
                continue;
            }

            $index[$santriId] = [
                'kelancaran' => $row['kelancaran'] ?? $row['Nilai_Kelancaran'] ?? null,
                'makhroj' => $row['makhroj'] ?? $row['Nilai_Makhroj'] ?? null,
                'nilai_akhir' => $row['nilai_akhir'] ?? $row['Nilai'] ?? null,
            ];
        }

        return $index;
    }

    private function resolveStatus(array $hafalan, array $santriRow): string
    {
        if (!empty($hafalan['latest_status'])) {
            return $hafalan['latest_status'] === 'lulus' ? 'Lulus' : 'Tidak Lulus';
        }

        $total = (int) ($santriRow['total_hafalan'] ?? 0);
        return $total > 0 ? 'Aktif' : 'Belum Setor';
    }
}
