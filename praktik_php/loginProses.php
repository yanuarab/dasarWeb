<?php
include "koneksi.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

// Gunakan pg_query, bukan mysqli_query karena sudah menggunakan postgresql
// Catatan: Nama tabel 'user' diapit dengan kutip ganda karena seringkali merupakan reserved keyword di PostgreSQL.
$query = "SELECT * FROM public.\"user\" WHERE username='$username' AND password='$password'";
$result = pg_query($conn, $query);

// Cek apakah query gagal dieksekusi
if (!$result) {
    die("Query gagal: " . pg_last_error($conn));
}

// Cek jumlah baris yang ditemukan
if (pg_num_rows($result) > 0) {
    echo "Login berhasil! Selamat datang, $username.";
} else {
    echo "Login gagal. Username atau password salah.";
}
?>