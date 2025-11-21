<?php
// televisi.php

interface kontrolTv {
    public function hidupkan(bool $hidup): void;
    public function pindahChannel(int $channel): void;
    public function keraskanVolume(int $tambah): void;
    public function pelankanVolume(int $kurangi): void;
}

class Televisi implements kontrolTv {
    private string $merek;
    private bool $hidup = false;
    private array $saluran = [
        "RCTI","SCTV","INDOSIAR","TPI","ANTV","TRANSTV","TRANS7"
    ];
    private int $volume = 0;
    private int $channelIndex = 0;

    public function __construct(string $merek) {
        $this->merek = $merek;
    }

    public function hidupkan(bool $hidup): void {
        if ($hidup) {
            $this->hidup = true;
            echo "Televisi {$this->merek} dihidupkan\n";
        } else {
            $this->hidup = false;
            echo "Televisi {$this->merek} dimatikan\n";
        }
    }

    public function keraskanVolume(int $tambah): void {
        if ($this->hidup) {
            $this->volume += $tambah;
            echo "Volume menjadi {$this->volume}\n";
        } else {
            echo "Televisi dalam keadaan mati\n";
        }
    }

    public function pelankanVolume(int $kurangi): void {
        if ($this->hidup) {
            $this->volume -= $kurangi;
            if ($this->volume < 0) $this->volume = 0;
            echo "Volume di set ke {$this->volume}\n";
        } else {
            echo "Televisi dalam keadaan mati\n";
        }
    }

    public function pindahChannel(int $channel): void {
        if ($this->hidup) {
            // pengecekan batas index channel
            if ($channel >= 0 && $channel < count($this->saluran)) {
                $this->channelIndex = $channel;
                echo "TV menjadi " . $this->saluran[$this->channelIndex] . "\n";
            } else {
                echo "Channel tidak tersedia (index harus 0 sampai " . (count($this->saluran)-1) . ")\n";
            }
        } else {
            echo "Televisi dalam keadaan mati\n";
        }
    }
}

// ---- main ----
// Anda bisa menganggap $tvku bertipe kontrolTv meskipun PHP tidak memaksa declaration variable,
// tetapi object yang dibuat memang instance dari class yang mengimplementasi interface.
$tvku = new Televisi("SHARP");

$tvku->hidupkan(true);
$tvku->keraskanVolume(10);
$tvku->pelankanVolume(3);
$tvku->pindahChannel(5);
$tvku->hidupkan(false);
