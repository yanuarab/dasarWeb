<?php
$total_rak = 120;
$rak_terisi = 85;

$sisa_rak = $total_rak - $rak_terisi; 
$persentase_kosong = ($sisa_rak / $total_rak) * 100;

echo "### Persentase Rak Buku Kosong<br>";
echo "Total rak buku: $total_rak rak<br>";
echo "Rak yang sudah terisi: $rak_terisi rak<br>";
echo "Sisa rak yang kosong: $sisa_rak rak<br>";
echo "Persentase rak yang masih kosong: " . $persentase_kosong . "%";

?>