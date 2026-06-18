<?php

namespace App\Libraries;

class QuranLibrary
{
    protected $alquran;

    public function __construct()
    {
        $json = file_get_contents(
            APPPATH . 'Data/Avior/alquran.json'
        );

        $this->alquran = json_decode($json, true);
    }

    public function getAllJuz()
    {
        return $this->alquran;
    }

    public function cariJuz($halaman)
    {
        foreach ($this->alquran as $juz) {

            if (
                $halaman >= $juz['Page_Start'] &&
                $halaman <= $juz['Page_End']
            ) {
                return $juz;
            }
        }

        return null;
    }
}