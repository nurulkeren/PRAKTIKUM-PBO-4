<?php
class Mahasiswa {
    private string $Nama;
    private string $NIM;
    private ?string $Alamat = null;
    private ?int $umur = null;
    private ?string $Jurusan = null;

    public function __construct(string $Nama, string $NIM, ?string $Alamat = null, ?int $umur = null, ?string $Jurusan = null) {
        $this->Nama = $Nama;
        $this->NIM = $NIM;
        $this->Alamat = $Alamat;
        $this->umur = $umur;
        $this->Jurusan = $Jurusan;
    }

    public function getNIM(): string {
        return $this->NIM;
    }

    public function getNama(): string {
        return $this->Nama;
    }

    public function getAlamat(): ?string {
        return $this->Alamat;
    }

    public function setNama(string $Nama): void {
        $this->Nama = $Nama;
    }

    public function setNIM(string $NIM): void {
        $this->NIM = $NIM;
    }

    public function setAlamat(string $Alamat): void {
        $this->Alamat = $Alamat;
    }

    public function cetakInformasi(): void {
        echo "NIM mahasiswa {$this->NIM} adalah {$this->Nama}";
        if ($this->Alamat) {
            echo " (Alamat: {$this->Alamat})";
        }
        echo "\n";
    }
}