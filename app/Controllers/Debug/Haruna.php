<?php

namespace App\Controllers\Debug;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\KerjaPraktik\Santri;

class Haruna extends BaseController
{   
    
    public function index()
    {
        #

        return view ('Debbug/DebugPage');
        #return "OK";
    }
    public function debugSantri()
    {
        $model = new Santri();
        $data['santri'] = $model->findAll();

        return view ('Debbug/DebugSantriModel', $data);
    }
}
    