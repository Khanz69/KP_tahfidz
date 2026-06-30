<?php
namespace App\Libraries;



class QuranLibrary
{
    protected $Juz;
    protected $kurikulum;
    protected $surah;
    protected $rowperhalaman = 15;
    public $defaultPageStart;

    public function __construct()
    {
        $BasePath = APPPATH . 'Data/';

        $this->kurikulum = json_decode(
            file_get_contents($BasePath . 'kurikulum.json'),
            true
        );

        $this->Juz = json_decode(
            file_get_contents($BasePath . 'alquran.json'),
            true
        );

        $this->surah = json_decode(
            file_get_contents($BasePath . 'surah.json'),
            true
        );
    }

    public function getAllJuz()
    {
        return $this->Juz;
    }

    public function cariJuz($halaman)
    {
        foreach ($this->Juz as $juz) {
            if (
                $halaman >= $juz['Page_Start'] &&
                $halaman <= $juz['Page_End']
            ) {
                return $juz;
            }
        }

        return null;
    }

    public function cariSurah($halaman)
    {
        foreach ($this->surah as $surah)
        {
            if(
                $halaman >= $surah['Page_Start'] &&
                $halaman <= $surah['Page_End']
            ){
                return $surah;
            }
        }
        return null;
    }

    public function Translasi(int $input, $kondisi)
    {
        switch($kondisi)
        {
            case 'Halaman':
                return $input * $this->rowperhalaman;
            case 'Juz':
                $PageOffset = floor($input / $this->rowperhalaman);
                return $PageOffset;
        }
        return null;
    }

    public function Program($Progress)
    {
        $row30 = $this->Juz[30]['Page_End'] - $this->Juz[30]['Page_Start'];
        $row29 = $this->Juz[29]['Page_End'] - $this->Juz[29]['Page_Start'];
        $row28 = $this->Juz[28]['Page_End'] - $this->Juz[28]['Page_Start'];
        $Threshold = ($row30 + $row29 + $row28) * $this->rowperhalaman;
        if($Progress <= $Threshold)
        {
            if($Progress <= $row30)
                {
                    $A = $this->Translasi($Progress,'Juz');
                    return $this->Juz[30]['Page_Start'] + $A;
                }
            elseif($Progress > $row30 && $Progress <= ($row30 + $row29))
                {
                    $A = $this->Translasi($Progress,'Juz');
                    return $this->Juz[29]['Page_Start'] + $A;
                }
            elseif($Progress > ($row30 + $row29) && $Progress <= $Threshold)
                {
                    $A = $this->Translasi($Progress,'Juz');
                    return $this->Juz[28]['Page_Start'] + $A;
                }else{
			return null;
		}
        }elseif($Progress > $Threshold)
        {
		    $B = $Progress - $Threshold;
		    return $this->Translasi($B,'Juz');
        }else{
		    return null;
	    };
    }

    public function getSurahByJuz($juz)
    {
        // Validate juz
        if (!isset($this->Juz[$juz - 1])) {
            return [];
        }

        $juzData = $this->Juz[$juz - 1];
        $surahStart = $juzData['Surah_Start'];
        $surahEnd = $juzData['Surah_End'];
        
        $surahs = [];
        foreach ($this->surah as $surah) {
            if ($surah['No_Surah'] >= $surahStart && $surah['No_Surah'] <= $surahEnd) {
                $surahs[] = $surah;
            }
        }
        
        return $surahs;
    }
}
