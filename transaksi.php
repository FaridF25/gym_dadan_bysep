<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi - Gym Dadan Bysep</title>
</head>
<body>
    <h2>Laporan Transaksi Fitnes (Query JOIN)</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID Transaksi</th>
                <th>Tanggal Daftar</th>
                <th>Nama Anggota</th>
                <th>Nama Paket</th>
                <th>Harga</th>
                <th>Instruktur</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query_join = "SELECT t.id_transaksi, t.tanggal_daftar, a.nama_anggota, p.nama_paket, p.harga, i.nama_instruktur
                           FROM transaksi t
                           INNER JOIN anggota a ON t.id_anggota = a.id_anggota
                           INNER JOIN paket p ON t.id_paket = p.id_paket
                           INNER JOIN instruktur i ON t.id_instruktur = i.id_instruktur
                           ORDER BY t.id_transaksi ASC";
            
            $result_join = mysqli_query($koneksi, $query_join);
            
            while ($trans = mysqli_fetch_assoc($result_join)) {
                echo "<tr>";
                echo "<td>" . $trans['id_transaksi'] . "</td>";
                echo "<td>" . $trans['tanggal_daftar'] . "</td>";
                echo "<td>" . $trans['nama_anggota'] . "</td>";
                echo "<td>" . $trans['nama_paket'] . "</td>";
                echo "<td>Rp " . number_format($trans['harga'], 0, ',', '.') . "</td>";
                echo "<td>" . $trans['nama_instruktur'] . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <h2>Ringkasan Total Pendapatan (Query Agregasi)</h2>
    <?php
    $query_agregasi = "SELECT SUM(p.harga) AS total_omset, COUNT(t.id_transaksi) AS total_pendaftaran 
                       FROM transaksi t 
                       JOIN paket p ON t.id_paket = p.id_paket";
    $result_agregasi = mysqli_query($koneksi, $query_agregasi);
    $data_agregasi = mysqli_fetch_assoc($result_agregasi);
    ?>
    <p>Total Pendaftaran: <strong><?php echo $data_agregasi['total_pendaftaran']; ?> Transaksi</strong></p>
    <p>Total Pendapatan Akumulatif: <strong>Rp <?php echo number_format($data_agregasi['total_omset'], 0, ',', '.'); ?></strong></p>
</body>
</html>
