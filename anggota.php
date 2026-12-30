<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota - Gym Dadan Bysep QWERTYU</title>
</head>
<body>
    <h2>aData Anggota Gym Dadan Bysep COY</h2>
    <a href="tambah_anggota.php">Tambah Anggota Baru</a><br><br>
    
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Anggota</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM anggota ORDER BY id_anggota DESC";
            $result = mysqli_query($koneksi, $query);
            
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_anggota'] . "</td>";
                echo "<td>" . $row['nama_anggota'] . "</td>";
                echo "<td>" . $row['jenis_kelamin'] . "</td>";
                echo "<td>" . $row['alamat'] . "</td>";
                echo "<td>" . $row['no_hp'] . "</td>";
                echo "<td>
                        <a href='edit_anggota.php?id=" . $row['id_anggota'] . "'>Edit</a> | 
                        <a href='hapus_anggota.php?id=" . $row['id_anggota'] . "' onclick='return confirm(\"Yakin hapus data?\")'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>
