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
    <title>Register</title>

    <style>
        .text {
            color: orange;
        }
        .logo {
            width: 110px;
            height: auto;
            position: absolute;
            top: 40px;
            left: 40px; 
        }
        .btn {
            background-color: blue;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

    </style>

</head>
<body align="center" style="background-color: black">

    <img align="left" src="LOGO_UNJANI-removebg-preview.png" class="logo" > //logo

    <h2 style="color: orange">TAMBAH ANGGOTA</h2>
    <form method="POST" action="">
        <label class="text">Nama Member :</label><br>
        <input type="text" name="nama_anggota" required><br><br>
        
        <label class="text">Jenis Kelamin:</label><br>
        <select name="jenis_kelamin" required>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select><br><br>
        
        <label class="text">Alamat:</label><br>
        <input type="text" name="alamat" required><br><br>
        
        <label class="text">No HP:</label><br>
        <input type="text" name="no_hp" required><br><br>
        
        <button class="btn" onclick="window.location.href='anggota.php'"> Balik Again</button>
        
        <button class="btn" type="submit" name="submit">Simpan Anggota</button>

    </form>

</body>
</html>
