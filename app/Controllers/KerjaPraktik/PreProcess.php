<?php
namespace App\Controllers\KerjaPraktik;

use App\Controllers\BaseController;
use App\Models\KerjaPraktik\Penilaian;
use App\Models\KerjaPraktik\Santri;
use App\Models\KerjaPraktik\setoran;

class PreProcess extends BaseController
{
    public $Model_Hafalan;
    public $Model_Siswa;
    public $Model_Penilaian;
    public $Data_SMA = [];
    public $Data_SMP = [];

    
    public function __construct()
    {
        $this->Model_Siswa = new Santri();
        $this->Model_Hafalan = new setoran();
        $this->Model_Penilaian = new Penilaian();
    }

    public function Staging()
    { 
            $data['hafalan'] = $this->Model_Hafalan
            ->join('santri', 'setoran.Id_Santri = santri.Id')
            ->join('penilaian', 'penilaian.Id = setoran.IdSetor','left')
            ->select('
                setoran.IdSetor,
                setoran.Id_Santri,
                santri.Nama,
                santri.Kelas,
                penilaian.Kelancaran,
                penilaian.Makhroj,
                setoran.status,
                santri.Progress
            ')
            ->findAll();

        /*
            Gunakan Comment untuk Debug, Aktifasi dan Mematikan fitur
        */    
        #return view('Debbug/Staging', $data);
        #($data['hafalan']);
        return $data;
    }

    public function index()
    {
        $result = $this->Staging();
        return view('Debbug/Staging', $result);    
    }


    public function Data_Stage()
    {
        $data = $this->Staging();

        foreach( $data as $row)
        {
            if(
                $row['Kelas'] >= 7 &&
                $row['Kelas'] <= 9
            )
            {
                $this->Data_SMP[] = $row;
            }
            elseif(
                $row['Kelas'] >= 10 &&
                $row['Kelas'] <= 12
            )
            {
                $this->Data_SMA[] = $row;
            }
        }
    }

    public function Get_DataSMP()
    {
        
        $data['hafalan'] = $this->Model_Hafalan
            ->join('santri', 'setoran.Id_Santri = santri.Id')
            ->join('penilaian', 'penilaian.Id = setoran.IdSetor','left')
            ->select('
                setoran.IdSetor,
                setoran.Id_Santri,
                santri.Nama,
                santri.Kelas,
                penilaian.Kelancaran,
                penilaian.Makhroj,
                setoran.status,
                santri.Progress
            ')
            ->whereIn('santri.kelas',[7,8,9])
            ->findAll();

        return view('Debbug/Staging',$data);
        #return $data;
    }

    public function Get_DataSMA()
    {
        
        $data['hafalan'] = $this->Model_Hafalan
            ->join('santri', 'setoran.Id_Santri = santri.Id')
            ->join('penilaian', 'penilaian.Id = setoran.IdSetor','left')
            ->select('
                setoran.IdSetor,
                setoran.Id_Santri,
                santri.Nama,
                santri.Kelas,
                penilaian.Kelancaran,
                penilaian.Makhroj,
                setoran.status,
                santri.Progress
            ')
            ->whereIn('santri.kelas',[10,11,12])
            ->findAll();

        return view('Debbug/Staging',$data);
        #return $data;
    }

    

}