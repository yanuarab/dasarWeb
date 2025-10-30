<?php
$angka1 = 10;
$angka2 =5;
$hasil = $angka1 + $angka2;
echo "Hasil penjummlahan $angka1 + $angka2 = $hasil";

$benar = true;
$salah = false;
echo "benar = $benar, salah = $salah";

// mendefinisikan konstanta
define("NAMA_SITUS", "Websiteku.com");
define("Tahun_Pendirian", 2023);
echo "Selamat datang di" . NAMA_SITUS .", Situs yang didirikan pada tahun " . Tahun_Pendirian . ".";
?>