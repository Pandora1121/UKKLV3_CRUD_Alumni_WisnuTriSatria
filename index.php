<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data_Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>Data Alumni stella</h2>
    <a href="tambah.php">+ tambah data </a>
    <table border="1">
        <tr>
            <th>Id_Alumni</th>
            <th>nama lengkap</th>
            <th>Tahun lulus</th>
            <th>jurusan</th>
            <th>Pekerjaan saat ini</th>
            <th>Nomor telepon</th>
            <th>email</th>
            <th>Alamat</th>
            <th>ubah</th>
        </tr>
        <?php
        $result = mysqli_query($conn, "SELECT * FROM alumni");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr> 
             <td>{$row['Id_Alumni']}</td>
            <td>{$row['Nama_Lengkap']}</td>
             <td>{$row['Tahun_Lulus']}</td>
            <td>{$row['Jurusan']}</td>
             <td>{$row['Pekerjaan_Saat_Ini']}</td>
             <td>{$row['Nomor_Telepon']}</td>
             <td>{$row['Email']}</td>
             <td>{$row['Alamat']}</td>
            <td>
            <a href='edit.php?id={$row['Id_Alumni']}'>edit</a>
             <a href='hapus.php?id={$row['Id_Alumni']}'onclick=\"return confirm('Yakin ingin hapus?')\">hapus</a>
            </td>
             </tr>";
        }
        ?>
    </table>
</body>

</html>