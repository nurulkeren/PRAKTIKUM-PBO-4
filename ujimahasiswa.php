<?php
require_once  "mahasiswa.php"; 

class UjiMahasiswa {
    public static function main() {
        $mhs1 = new mahasiswa("Nurul Maftuhah", "H1H024002");
        $mhs1->cetakInformasi();

        $mhs2 = new mahasiswa("Naya Kaira", "H1H024020", "Solo");
        echo $mhs2->getNama();
    }

        
    
}

UjiMahasiswa::main();