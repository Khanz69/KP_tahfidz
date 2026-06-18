<?php

namespace App\Controllers\KerjaPraktik;

use App\Controllers\BaseController;
use App\Models\KerjaPraktik\user;
use App\Models\KerjaPraktik\Santri;
use App\Models\KerjaPraktik\setoran;

class InputHandle extends BaseController
{
    public $Model_Santri;
    public $Model_Hafalan;
    public $Model_User;
    public $Id_Santri;
    public $Jumlah;
    public function __construct()
    {
        $this->Model_Santri = new Santri();
        $this->Model_Hafalan = new setoran();
        $this->Model_User = new user();
    }

    public function index()
    {
        return redirect()->to('/inputhandle/tambah');
    }

    public function tambah()
    {

        $data['users'] = $this->Model_User
            ->where('role', 'tamir')
            ->findAll();

        $data['santri'] = $this->Model_Santri->findAll();

        return view('Debbug/FormTambah', $data);
    }

    public function input()
    {
        $this->Jumlah = $this->request->getPost('Jumlah_Halaman');
        $this->Id_Santri = $this->request->getPost('Id_Santri');
        $Surah = $this->request->getPost('Surah');
        $santri = $this->Model_Santri->find($this->Id_Santri);
        $progress = $santri['Progress'];

        $this->Model_Hafalan->save([
            'Surah'          => $Surah,
            'Penguji'        => $this->request->getPost('Penguji'),
            'Jumlah_Halaman' => $this->Jumlah,
            'Status' => $this->request->getPost('Status'),
            'Id_Santri'      => $this->Id_Santri,
        ]);
        //$this->update();


        $this->Model_Santri->update($this->Id_Santri,[
            'Progress'=>$progress + $this->Jumlah
        ]);
        
        return redirect()->to('/test/hafalan');
    }

    public function update()
    {
        $santri = $this->Model_Santri->find($this->Id_Santri);
        $progress = $santri['Progress'];
        $this->Model_Santri->update($this->Id_Santri,[
            'Progress'=>$progress + $this->Jumlah
        ]);

    }
}