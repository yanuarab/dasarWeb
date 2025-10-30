<?php
$nilaiSiswa = [
    ["Andi", 75],
    ["Budi", 88],
    ["Citra", 95],
    ["Dinda", 70],
    ["Farhan", 82]
];

$totalNilai = 0;
$jumlahSiswa = 0;

foreach ($nilaiSiswa as $siswa) {
    $totalNilai += $siswa[1];
    $jumlahSiswa++;
}

$rataRata = $totalNilai / $jumlahSiswa;

echo "Rata-rata nilai kelas: $rataRata <br><br>";
echo "Daftar siswa dengan nilai di atas rata-rata:<br>";

foreach ($nilaiSiswa as $siswa) {
    if ($siswa[1] > $rataRata) {
        echo "Nama: {$siswa[0]}, Nilai: {$siswa[1]} <br>";
    }
}
?> 
