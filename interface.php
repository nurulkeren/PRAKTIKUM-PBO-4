<?php

interface Komputer {
    public function konekInternet(bool $konek);
}

interface KontrolTv {
    public function hidupkan(bool $hidup);
    public function pindahChannel(int $channel);
    public function keraskanVolume(int $tambah);
    public function pelankanVolume(int $kurangi);
}

class Televisi implements KontrolTv, Komputer {
    private string $merek;
    private bool $hidup = false;

    private array $saluran = ["RCTI","SCTV","INDOSIAR","TPI","ANTV","TRANSTV","TRANS7"];
    private int $volume = 0;

    public function __construct(string $merek) {
        $this->merek = $merek;
    }

    public function konekInternet(bool $konek) {
        if ($konek) {
            echo "TV terkoneksiInternet\n";
        } else {
            echo "TV tidak terkoneksiInternet\n";
        }
    }

    public function hidupkan(bool $hidup) {
        $this->hidup = $hidup;
        if ($hidup) {
            echo "Televisi dihidupkan\n";
        } else {
            echo "Televisi dimatikan\n";
        }
    }

    public function keraskanVolume(int $tambah) {
        if ($this->hidup) {
            $this->volume += $tambah;
            echo "volume menjadi ".$this->volume."\n";
        } else {
            echo "Televisi dalam keadaan mati\n";
        }
    }

    public function pelankanVolume(int $kurangi) {
        if ($this->hidup) {
            $this->volume -= $kurangi;
            echo "volume di set ke ".$this->volume."\n";
        } else {
            echo "Televisi dalam keadaan mati\n";
        }
    }

    public function pindahChannel(int $channel) {
        if ($this->hidup) {
            if ($channel < count($this->saluran)) {
                echo "TV menjadi ".$this->saluran[$channel]."\n";
            } else {
                echo "Channel tidak tersedia\n";
            }
        } else {
            echo "Televisi dalam keadaan mati\n";
        }
    }
}


$googleTv = new Televisi("Google");

$googleTv->hidupkan(true);
$googleTv->konekInternet(true);
$googleTv->keraskanVolume(10);
$googleTv->pindahChannel(2);
$googleTv->hidupkan(false);

?>
