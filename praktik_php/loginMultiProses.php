<?php
include "koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']); // Sama seperti di DB

$query = "SELECT * FROM public.\"user\" WHERE username='$username' AND password='$password'";
$result = pg_query($conn, $query);

if (!$result) {
    die("Query gagal: " . pg_last_error($conn));
}

$row = pg_fetch_assoc($result);

// Login berhasil, cek level user
if ($row) { // Cek apakah ada baris yang dikembalikan
    if ($row['level'] == 1) {
        header("location: homeAdmin.html");
        exit;
    } elseif ($row['level'] == 2) {
        header("location: homeguest.html"); // Asumsi ini adalah nama file untuk guest
        exit;
    } else {
        echo "Level user tidak dikenali. <a href='loginForm.html'>Coba lagi</a>";
        exit;
    }
} else {
    echo "Username atau password salah. <a href='loginForm.html'>Coba lagi</a>";
}

pg_close($conn); // Menutup koneksi setelah selesai
?>