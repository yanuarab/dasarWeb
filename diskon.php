<?php
$hargaJaket = 250000;
$diskon = 0.15;
$batasDiskon = 200000;

if ($hargaJaket > $batasDiskon) {
    $hargaSetelahDiskon = $hargaJaket - ($hargaJaket * $diskon);
} else {
    $hargaSetelahDiskon = $hargaJaket;
}

echo "Harga awal jaket: Rp " . number_format($hargaJaket, 0, ',', '.') . "<br>";
echo "Harga yang harus dibayar setelah diskon: Rp " . number_format($hargaSetelahDiskon, 0, ',', '.') . "<br>";
?>