<?php

namespace App\Controllers\KerjaPraktik;

use App\Controllers\BaseController;

class Distribute extends BaseController
{
    public array $Distribusi_SMP = [];
    public array $Distribusi_SMA = [];

    public function Generate(array $records)
    {
        foreach ($records as $row) {

            $kelas = (int)$row['kelas'];

            if ($kelas >= 7 && $kelas <= 9) {

                $this->Distribusi_SMP[] = $row;

            } elseif ($kelas >= 10 && $kelas <= 12) {

                $this->Distribusi_SMA[] = $row;
            }
        }

        return [
            'SMP' => $this->Distribusi_SMP,
            'SMA' => $this->Distribusi_SMA
        ];
    }

    public function index()
    {
        return view('KerjaPraktik/dashboard/index');
        #return view('KerjaPraktik/layouts/main');
    }

    public function santri()
    {
        return view('KerjaPraktik/santri/index');
    }
}