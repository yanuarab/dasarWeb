<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        
        $SelectedBuah = $_POST['buah'];

        if (isset($_POST['warna'])) {
            $SelectedWarna = $_POST['warna'];
        } else {
            $SelectedWarna = []; 
        }

        $SelectedJenisKelamin = $_POST['jenis_kelamin'];
        
       
        echo "<br>Anda memilih buah: " . $SelectedBuah . "<br>";

        if (!empty($SelectedWarna)) {

            echo "Warna favorit Anda: " . implode(", ", $SelectedWarna) . "<br>";
        } else {
            echo "Anda tidak memilih warna favorit.<br>";
        }
        echo "Jenis kelamin Anda: " . $SelectedJenisKelamin;
    }
    ?>