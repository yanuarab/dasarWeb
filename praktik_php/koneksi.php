<?php
// --- KONFIGURASI KONEKSI POSTGRESQL ---
$host   = 'localhost';
$port   = '5433';
$dbname = 'prakwebdb';        // ganti sesuai nama database kamu
$user   = 'postgres';         // ganti sesuai user PostgreSQL kamu
$pass   = '12345678';         // ganti sesuai password PostgreSQL kamu

// Membuat koneksi ke PostgreSQL
$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$pass");
if (!$conn) {
    die('Koneksi gagal: ' . pg_last_error());
}

// Set encoding (opsional, tapi disarankan)
pg_set_client_encoding($conn, 'UTF8');

// Ambil data dari tabel public."user"
$sql = 'SELECT id AS "ID", username AS "Username", password AS "Password" 
        FROM public."user" 
        ORDER BY id';
$result = pg_query($conn, $sql);
if (!$result) {
    die('Query gagal: ' . pg_last_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Users</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8; /* Background abu-abu muda */
            margin: 30px;
        }
        h1 {
            text-align: center; /* Judul di tengah */
            color: #333;
        }
        table {
            margin: auto; /* Tabel di tengah */
            border-collapse: collapse;
            width: 80%;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #556575ff; /* Header biru */
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9; /* Selang-seling warna baris */
        }
        a {
            text-decoration: none;
            color: #435567ff;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h1>Daftar Users</h1>
    </div>
    <table>
        <tr>
            <th>No.</th>
            <th>Username</th>
            <th>Password (MD5)</th>
            <th>Aksi</th>
        </tr>

        <?php 
        // Variabel $result HARUS berisi hasil query SELECT dari tabel 'user'.
        // Fungsi pg_fetch_assoc() mengindikasikan database Anda adalah PostgreSQL.
        
        $i = 1;
        while ($row = pg_fetch_assoc($result)): 
        ?>
        <tr>
            <td><?= $i; ?></td>
            <td><?= htmlspecialchars($row["Username"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td><?= htmlspecialchars($row["Password"], ENT_QUOTES, 'UTF-8'); ?></td>
            <td>
                <a href="#">Edit</a> |
                <a href="#">Hapus</a>
            </td>
        </tr>
        <?php 
        $i++;
        endwhile; 
        ?>
    </table>
</body>
</html>

<?php
// Bebaskan hasil dan tutup koneksi
pg_free_result($result);
?>
