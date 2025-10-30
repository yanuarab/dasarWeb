<?php
session_start();

include 'koneksi.php';
include 'csrf.php';

$id = $_POST['id'];
$query = "SELECT * FROM anggota WHERE id = $1 ORDER BY id DESC";
$result = pg_query_params($conn, $query, array($id));

if (!$result) {
    die("Query gagal: " . pg_last_error());
}

$row = pg_fetch_assoc($result);

$h = array(
    'id' => $row['id'],
    'nama' => $row['nama'],
    'jenis_kelamin' => $row['jenis_kelamin'],
    'alamat' => $row['alamat'],
    'no_telp' => $row['no_telp']
);

echo json_encode($h);

pg_close($conn);
?>
