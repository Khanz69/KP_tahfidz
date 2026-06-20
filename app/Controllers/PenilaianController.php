<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SantriModel;
use App\Models\HafalanModel;
use App\Models\PenilaianModel;

class PenilaianController extends BaseController
{
    protected $santriModel;
    protected $hafalanModel;
    protected $penilaianModel;

    public function __construct()
    {
        $this->santriModel    = new SantriModel();
        $this->hafalanModel   = new HafalanModel();
        $this->penilaianModel = new PenilaianModel();
    }

    public function index()
    {
        return view('penilaian/index', [
            'santri' => $this->santriModel->findAll()
        ]);
    }

    // AJAX
    public function getHafalanBySantri($santri_id)
    {
        $data = $this->hafalanModel->getHafalanBySantri($santri_id);
        return $this->response->setJSON($data);
    }

    // ✅ SIMPAN PENILAIAN
    public function simpan()
    {
        $data = $this->request->getPost();

        // 🔒 Validasi dasar
        $rules = [
            'santri_id'         => 'required|numeric',
            'Id_Hafalan'        => 'required|numeric',
            'Nilai_Kelancaran'  => 'required|numeric|greater_than_equal_to[20]|less_than_equal_to[100]',
            'Nilai_Makhroj'     => 'required|numeric|greater_than_equal_to[20]|less_than_equal_to[100]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // 🔢 Hitung ulang nilai akhir (JANGAN percaya JS)
        $nilaiAkhir = round(
            ($data['Nilai_Kelancaran'] + $data['Nilai_Makhroj']) / 2
        );

        // 📦 Siapkan data insert
        $insertData = [
            'santri_id'        => $data['santri_id'],
            'Id_Hafalan'       => $data['Id_Hafalan'],
            'Nilai_Kelancaran' => $data['Nilai_Kelancaran'],
            'Nilai_Makhroj'    => $data['Nilai_Makhroj'],
            'Nilai'            => $nilaiAkhir,
        ];

        // 💾 Simpan
        $this->penilaianModel->insert($insertData);

        return redirect()->to('/penilaian')
            ->with('success', 'Penilaian berhasil disimpan');
    }
}
