<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama          = $_POST['nama_anggota'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $alamat        = $_POST['alamat'];
    $no_hp         = $_POST['no_hp'];

    $query = "INSERT INTO anggota (nama_anggota, jenis_kelamin, alamat, no_hp) 
              VALUES ('$nama', '$jenis_kelamin', '$alamat', '$no_hp')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: anggota.php");
    } else {
        echo "Gagal menambahkan data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Anggota - Gym Dadan Bysep</title>
</head>
<body>
    <h2>Tambah Anggota Baru</h2>
    <form method="POST" action="">
        <label>Nama Anggota:</label><br>
        <input type="text" name="nama_anggota" required><br><br>
        
        <label>Jenis Kelamin:</label><br>
        <select name="jenis_kelamin" required>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select><br><br>
        
        <label>Alamat:</label><br>
        <input type="text" name="alamat" required><br><br>
        
        <label>No HP:</label><br>
        <input type="text" name="no_hp" required><br><br>
        
        <button type="submit" name="submit">Simpan Anggota</button>
    </form>
</body>
</html>
