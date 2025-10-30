<?php
function tampilkanAngka($jumlah, $indeks = 1) {
    echo "Perulangan ke-" . $indeks . "<br>";
    
    //panggil diri sendiri selama $indeks < $jumlah
    if ($indeks < $jumlah) {
        tampilkanAngka($jumlah, $indeks + 1);
    }
}

tampilkanAngka(20);
?>