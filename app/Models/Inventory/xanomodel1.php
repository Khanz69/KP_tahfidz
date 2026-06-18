<?php

namespace App\Models\Inventory;

use CodeIgniter\Model;

class xanomodel1 extends Model
{
    protected string $baseUrl =
        'https://x8ki-letl-twmt.n7.xano.io/api:abc123';

    public function getData()
    {
        $client = \Config\Services::curlrequest();
        $response = $client->get($this->baseUrl.'/data');
        return json_decode($response->getBody(), true);
    }
}