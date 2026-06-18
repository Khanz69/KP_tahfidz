<?php

namespace App\Models\accounting;

use CodeIgniter\Model;

class account extends Model
{
    protected string $baseUrl =
        'https://x8ki-letl-twmt.n7.xano.io/api:ZBg3zfDx/name_list/';

    public function getData()
    {
        $client = \Config\Services::curlrequest();
        $response = $client->get($this->baseUrl.'/data');
        return json_decode($response->getBody(), true);
    }
}
 
/* 
    Kode berikut mengambil name_list api XANO berupa endpoint by id.
*/