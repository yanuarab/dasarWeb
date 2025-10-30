<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $errors = array(); 
    if (empty($nama)) {
        $errors[] = "Nama harus diisi.";
    }

    if (empty($email)) {
        $errors[] = "Email harus diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }

    if (!empty($errors)) {
        
        echo "<h3>Kesalahan Validasi:</h3>";
        // Menampilkan semua error
        foreach ($errors as $error) {
            echo "<li>" . $error . "</li>";
        }
        
    } else {
        
        echo "<h3>Validasi Berhasil!</h3>";
        echo "Data berhasil dikirim: Nama = " . $nama . ", Email = " . $email;
    }
} else {
    echo "Metode pengiriman tidak valid. Silakan akses melalui form.";
}
?>