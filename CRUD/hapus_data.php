<?php
session_start();
include 'koneksi.php';
include 'csrf.php';

$id = $_POST['id'];

// Query DELETE dengan parameter agar aman dari SQL Injection
$query = "DELETE FROM anggota WHERE id = $1";
$result = pg_query_params($conn, $query, array($id));

if (!$result) {
    echo json_encode(['error' => pg_last_error($conn)]);
} else {
    echo json_encode(['success' => 'Sukses']);
}

pg_close($conn);
?>
