<?php
// Televisi.php

class televisi {
    private string $merk;
    private string $harga;
    private bool $nyala;
    private int $channel;

    public function __construct(string $merk, string $harga) {
        $this->merk = $merk;
        $this->harga = $harga;
        $this->nyala = false;
        $this->channel = 0;
    }

    public function informasiTv(): void {
        echo "Televisi {$this->merk} harga {$this->harga}\n";
    }

    public function hidupkanTv(): void {
        $this->nyala = true;
        echo "Televisi hidup\n";
    }

    public function matikanTv(): void {
        $this->nyala = false;
        echo "Televisi mati\n";
    }

    public function setChannel(int $ch): void {
        if (!$this->nyala) {
            echo "Tidak bisa mengganti channel: televisi mati.\n";
            return;
        }
        $this->channel = $ch;
        echo "Televisi diset pada channel:{$this->channel}\n";
    }

    public function getChannel(): int {
        return $this->channel;
    }
}
