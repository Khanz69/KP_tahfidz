<?php
namespace App\Controllers\Relic;

use App\Controllers\BaseController;

/*
    Controller ini mengatur pemahaman Emosi sebagai Implikasi, 
    dan Konsekuensi.
*/

class Spica extends BaseController
{

    protected $Joy;
    protected $Sadness;
    protected $Anger;
    protected $Fear;
    public function Hope($Joy, $Sadness)
    {
        $Joy = $this->Joy;
        $Sadness = $this->Sadness;
        return $Joy + $Sadness;

    }
}
