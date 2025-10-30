<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>
    <style>
        table {
            border-collapse: collapse;
            width: 50%;
            margin: 20px 0;
            font-family: Arial, sans-serif;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Data Mahasiswa</h2>
    <?php
    $Mahasiswa = [
        'nama' => 'Yanuar Alda Baran',
        'domisili' => 'Malang',
        'jenis_kelamin' => 'Laki-laki'
    ];
    ?>
    <table>
        <tr>
            <th>Nama</th>
            <th>Domisili</th>
            <th>Jenis Kelamin</th>
        </tr>
        <tr>
            <td><?php echo $Mahasiswa['nama']; ?></td>
            <td><?php echo $Mahasiswa['domisili']; ?></td>
            <td><?php echo $Mahasiswa['jenis_kelamin']; ?></td>
        </tr>
    </table>
</body>
</html>
