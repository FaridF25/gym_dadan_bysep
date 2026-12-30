<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM anggota WHERE id_anggota = '$id'";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: anggota.php");
    } else {
        echo "Gagal menghapus data: " . mysqli_error($koneksi);
    }
}
?>