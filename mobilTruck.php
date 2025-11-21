<?php
// Class induk
class Mobil {
    private $merek;
    private $roda;
    private $kursi;
    private $transmisi;

    public function __construct($merek, $roda, $kursi, $transmisi) {
        $this->merek = $merek;
        $this->roda = $roda;
        $this->kursi = $kursi;
        $this->transmisi = $transmisi;
    }

    public function getMerek() {
        return $this->merek;
    }

    public function setMerek($merek) {
        $this->merek = $merek;
    }

    public function getRoda() {
        return $this->roda;
    }

    public function setRoda($roda) {
        $this->roda = $roda;
    }

    public function getKursi() {
        return $this->kursi;
    }

    public function setKursi($kursi) {
        $this->kursi = $kursi;
    }

    public function getTransmisi() {
        return $this->transmisi;
    }

    public function setTransmisi($transmisi) {
        $this->transmisi = $transmisi;
    }
}

// Class turunan
class MobilTruck extends Mobil {
    private $bakPasir;
    private $gandengan;

    public function __construct($merek, $roda, $kursi, $transmisi, $bakPasir, $gandengan) {
        parent::__construct($merek, $roda, $kursi, $transmisi); // memanggil konstruktor dari class induk
        $this->bakPasir = $bakPasir;
        $this->gandengan = $gandengan;
    }

    public function tampilkanTruck() {
        echo "Mobil dengan merek: " . $this->getMerek() . "\n";
        echo "Mempunyai roda: " . $this->getRoda() . "\n";
        echo "Transmisi: " . $this->getTransmisi() . "\n";
        echo "Dilengkapi bak pasir: " . $this->bakPasir . "\n";
        echo "Dilengkapi gandengan: " . $this->gandengan . "\n";
    }
}
?>
