<?php
$a = 10;
$b = 5;

$hasilTambah = $a + $b;
$hasilKurang = $a - $b;
$hasilKali = $a * $b;
$hasilBagi = $a / $b;
$sisaBagi = $a % $b;
$pangkat = $a ** $b; 

echo "Hasil tambah: $hasilTambah <br>";
echo "Hasil kurang: $hasilKurang <br>";
echo "Hasil kali: $hasilKali <br>";
echo "Hasil bagi: $hasilBagi <br>";
echo "Sisa bagi: $sisaBagi <br>";
echo "Pangkat: $pangkat <br>";
echo "<br>";

$hasilSama = $a == $b;
$hasilTidakSama = $a != $b;
$hasilLebihKecil = $a < $b;
$hasilLebihBesar = $a > $b;
$hasilLebihKecilSama = $a <= $b;
$hasilLebihBesarSama = $a >= $b;

echo "Apakah \$a sama dengan \$b? " . ($hasilSama ? 'true' : 'false') . "<br>";
echo "Apakah \$a tidak sama dengan \$b? " . ($hasilTidakSama ? 'true' : 'false') . "<br>";
echo "Apakah \$a lebih kecil dari \$b? " . ($hasilLebihKecil ? 'true' : 'false') . "<br>";
echo "Apakah \$a lebih besar dari \$b? " . ($hasilLebihBesar ? 'true' : 'false') . "<br>";
echo "Apakah \$a lebih kecil atau sama dengan \$b? " . ($hasilLebihKecilSama ? 'true' : 'false') . "<br>";
echo "Apakah \$a lebih besar atau sama dengan \$b? " . ($hasilLebihBesarSama ? 'true' : 'false') ."<br>";
echo "<br>";

$hasilAnd = $a && $b; 
$hasilOr = $a || $b;  
$hasilNotA = !$a;     
$hasilNotB = !$b;

echo "## Hasil Operator Logika<br>";
echo "\$a && \$b: " . var_dump($hasilAnd) . "<br>";
echo "\$a || \$b: " . var_dump($hasilOr) . "<br>";
echo "!\$a: " . var_dump($hasilNotA) . "<br>";
echo "!\$b: " . var_dump($hasilNotB) . "<br>";
echo "<br>";    

$a + $b;
$a - $b;
$a * $b;
$a / $b;
$a % $b;

echo "Hasil penjumlahan ($a + $b): " . ($a + $b) . "<br>";
echo "Hasil pengurangan ($a - $b): " . ($a - $b) . "<br>";
echo "Hasil perkalian ($a * $b): " . ($a * $b) . "<br>";
echo "Hasil pembagian ($a / $b): " . ($a / $b) . "<br>";
echo "Sisa bagi ($a % $b): " . ($a % $b) . "<br>";
echo "<br>";

$hasilIdentik = $a === $b;
$hasilTidakIdentik = $a !== $b;

echo "## Hasil Operator Identik<br>";
echo "Isi dan tipe data \$a sama dengan \$b?: ";
var_dump($hasilIdentik);
echo "<br>";

echo "Isi dan tipe data \$a tidak sama dengan \$b?: ";
var_dump($hasilTidakIdentik);
echo "<br>";
?>

