<?php
$nilaiSiswa = [80, 95, 67, 72, 88, 91, 76, 84, 69, 93, 78, 85];
sort($nilaiSiswa);
$nilaiSiswa = array_slice($nilaiSiswa, 2, -2);

$totalNilai = 0;
foreach ($nilaiSiswa as $nilai) {
    $totalNilai += $nilai;
}

$rataRata = $totalNilai / count($nilaiSiswa);

echo "Nilai yang digunakan untuk rata-rata: " . implode(", ", $nilaiSiswa) . "<br>";
echo "Total nilai: " . $totalNilai . "<br>";
echo "Rata-rata kelas: " . number_format($rataRata, 2) . "<br>";
?>