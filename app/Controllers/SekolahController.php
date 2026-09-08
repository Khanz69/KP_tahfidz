<?php

namespace App\Controllers;

use App\Libraries\KamarLibrary;
use App\Libraries\KurikulumLibrary;

class SekolahController extends BaseController
{
    protected KamarLibrary $kamarLibrary;
    protected KurikulumLibrary $kurikulumLibrary;

    public function __construct()
    {
        $this->kamarLibrary = new KamarLibrary();
        $this->kurikulumLibrary = new KurikulumLibrary();
    }

    public function index()
    {
        $kurikulum = null;
        try {
            $kurikulum = $this->kurikulumLibrary->get();
            if (($kurikulum['Tahun_Ajaran'] ?? 0) <= 0) {
                $kurikulum = null;
            }
        } catch (\Throwable $e) {
            $kurikulum = null;
        }

        $kamarList = [];
        try {
            $kamarList = $this->kamarLibrary->getAll();
        } catch (\Throwable $e) {
            return redirect()->to('/dashboard')->with('error', $e->getMessage());
        }

        return view('sekolah/index', [
            'title' => 'Data Sekolah - Sistem Monitoring Tahfidz',
            'kurikulum' => $kurikulum,
            'kamar_list' => $kamarList,
        ]);
    }

    public function storeKamar()
    {
        $nama = trim((string) $this->request->getPost('nama_kamar'));

        if ($nama === '') {
            return redirect()->to('/sekolah')->with('error', 'Nama kamar wajib diisi.');
        }

        try {
            $this->kamarLibrary->create($nama);
            return redirect()->to('/sekolah')->with('success', 'Kamar berhasil ditambahkan.');
        } catch (\Throwable $e) {
            return redirect()->to('/sekolah')->with('error', $e->getMessage());
        }
    }

    public function updateKamar($id)
    {
        $nama = trim((string) $this->request->getPost('nama_kamar'));

        if ($nama === '') {
            return redirect()->to('/sekolah')->with('error', 'Nama kamar wajib diisi.');
        }

        try {
            $this->kamarLibrary->update((int) $id, $nama);
            return redirect()->to('/sekolah')->with('success', 'Kamar berhasil diperbarui.');
        } catch (\Throwable $e) {
            return redirect()->to('/sekolah')->with('error', $e->getMessage());
        }
    }

    public function deleteKamar($id)
    {
        try {
            if (!$this->kamarLibrary->delete((int) $id)) {
                return redirect()->to('/sekolah')->with('error', 'Kamar tidak ditemukan.');
            }

            return redirect()->to('/sekolah')->with('success', 'Kamar berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/sekolah')->with('error', $e->getMessage());
        }
    }

    public function updateKurikulum()
    {
        $tahun = $this->request->getPost('tahun_ajaran');
        $start = (string) $this->request->getPost('start_date');
        $uts = (string) $this->request->getPost('uts');
        $uas = (string) $this->request->getPost('uas');

        try {
            $this->kurikulumLibrary->update($tahun, $start, $uts, $uas);
            return redirect()->to('/sekolah')->with('success', 'Data kurikulum berhasil disimpan.');
        } catch (\Throwable $e) {
            return redirect()->to('/sekolah')->withInput()->with('error', $e->getMessage());
        }
    }

    public function deleteKurikulum()
    {
        try {
            $this->kurikulumLibrary->delete();
            return redirect()->to('/sekolah')->with('success', 'Data kurikulum dikosongkan.');
        } catch (\Throwable $e) {
            return redirect()->to('/sekolah')->with('error', $e->getMessage());
        }
    }
}
