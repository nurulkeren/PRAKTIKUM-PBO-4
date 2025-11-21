<?php
// Main.php
require 'classtelevisi.php';

$tvFlat = new Televisi("Sharp", "3Juta");

$tvFlat->informasiTv();
$tvFlat->hidupkanTv();
$tvFlat->setChannel(1);
$tvFlat->matikanTv();
