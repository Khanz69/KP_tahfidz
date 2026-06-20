<?php

namespace App\Models;

use CodeIgniter\Model;

class PenilaianModel extends Model
{
    protected $table      = 'penilaian'; // sesuaikan dengan nama tabel asli
    protected $primaryKey = null; // karena tidak terlihat ada id tunggal

    protected $returnType = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'santri_id',
        'Id_Hafalan',
        'Nilai_Kelancaran',
        'Nilai_Makhroj',
        'Nilai'
    ];

    /**
     * Ambil penilaian lengkap dengan data santri & hafalan
     */
    public function getPenilaianLengkap()
    {
        return $this->db->table($this->table)
            ->select('
                penilaian.*,
                santri.nama AS nama_santri,
                hafalan.judul AS judul_hafalan
            ')
            ->join('santri', 'santri.id = penilaian.santri_id', 'left')
            ->join('hafalan', 'hafalan.id = penilaian.Id_Hafalan', 'left')
            ->get()
            ->getResultArray();
    }

    /**
     * Hitung nilai akhir (opsional, logika bisa kamu ubah)
     */
    public function hitungNilaiAkhir($kelancaran, $makhroj)
    {
        return round(($kelancaran + $makhroj) / 2);
    }

    /**
     * Simpan penilaian dengan auto hitung nilai akhir
     */
    public function simpanPenilaian($data)
    {
        $data['Nilai'] = $this->hitungNilaiAkhir(
            $data['Nilai_Kelancaran'],
            $data['Nilai_Makhroj']
        );

        return $this->insert($data);
    }
}
