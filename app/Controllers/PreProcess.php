<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KerjaPraktik\setoran;
use App\Models\KerjaPraktik\user;

class PreProcess extends BaseController
{
    public function index()
    {
        return redirect()->to('/preprocess/genesis');
    }

    public function Genesis()
    {
        $modelHafalan = new setoran();

        $data['records'] = $modelHafalan
            ->join('santri', 'setoran.Id_Santri = santri.Id')
            ->select('setoran.*, santri.nama')
            ->findAll();

        return view('Debbug/DebugLog', $data);
    }

    public function Genesis2()
    {
        $modelUser = new User();

        $data['user'] = $modelUser->findAll();

        return view('Debbug/DebugUser', $data);
    }
}