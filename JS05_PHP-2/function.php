<?php
//membuat fungsi
function perkenalan($nama, $salam="Assalamualaikum"){
    echo $salam.", ";
    echo "Perkenalkan, nama saya ".$nama."<br/>";
    echo "Senang berkenalan dengan Anda<br/>";
}

//memanggil fungsi yang sudah dibuat
perkenalan("alda", "Hallo");

echo "<hr>";

$saya = "Yanuar";

//memanggil lagi tanpa mengisi parameter salam
perkenalan($saya);
?>