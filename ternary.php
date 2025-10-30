<?php
$totalJarak = 100;

$bonus = ($totalJarak > 100) ? "YA" : "TIDAK";

echo "Total jarak latihan (kilometer): " . $totalJarak . "<br>";
echo "Apakah atlet mendapatkan bonus latihan? (" . $bonus . ")";
?>