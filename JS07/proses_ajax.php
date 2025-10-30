<?php
// Pastikan skrip hanya memproses permintaan POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data
    $nama  = $_POST["nama"] ?? '';
    $email = $_POST["email"] ?? '';
    $errors = array(); 

    // 1. Validasi Nama (Server-Side)
    if (empty($nama)) {
        $errors[] = "Nama harus diisi.";
    }

    // 2. Validasi Email (Server-Side)
    if (empty($email)) {
        $errors[] = "Email harus diisi.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Format email tidak valid.";
    }
    
    // Tangani hasil validasi
    if (!empty($errors)) {
        echo "<div style='color: red; background-color: #ffeaea; padding: 10px; border: 1px solid red;'>";
        echo "<h4>Validasi Server GAGAL:</h4>";
        foreach ($errors as $error) {
            echo "- " . htmlspecialchars($error) . "<br>";
        }
        echo "</div>";
    } else {
        // Data berhasil divalidasi oleh server
        echo "<div style='color: green; background-color: #eafbe7; padding: 10px; border: 1px solid green;'>";
        echo "<h4>Data Berhasil Dikirim dan Divalidasi oleh SERVER!</h4>";
        echo "Nama: " . htmlspecialchars($nama) . "<br>";
        echo "Email: " . htmlspecialchars($email);
        echo "</div>";
    }
} else {
    // Tangani jika diakses langsung
    echo "Akses ditolak: Form harus dikirim via POST.";
}
?>