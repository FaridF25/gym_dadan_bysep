<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Anggota - Gym Dadan Bysep </title>
    <link rel="stylesheet" href="style.css">

<style>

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

    .text {
        color: orange;
    }

</style>


</head>
<body align="center" style="background-color: black">
    <div class="page">
    <h2 style="color: orange">List Member GYM DADAN BYSEP</h2>
    
    
    <img align="left" src="LOGO_UNJANI-removebg-preview.png" class="logo" >

    <table align="center" border="2" cellpadding="10" cellspacing="1">
        <thead>
            <tr class="text">
                <th>ID</th>
                <th>Nama Anggota</th>
                <th>Jenis Kelamin</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        
        <tbody class="text" align="left">
            <?php
            $query = "SELECT * FROM anggota ORDER BY id_anggota ASC";
            $result = mysqli_query($koneksi, $query);
            
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['id_anggota'] . "</td>";
                echo "<td>" . htmlspecialchars($row['nama_anggota']) . "</td>";
                echo "<td>" . htmlspecialchars($row['jenis_kelamin']) . "</td>";
                echo "<td>" . htmlspecialchars($row['alamat']) . "</td>";
                echo "<td>" . htmlspecialchars($row['no_hp']) . "</td>";

                echo "<td>";

                echo '<a href="edit_anggota.php?id='
                    . (int)$row['id_anggota']
                    . '" class="btn-edit">Edit</a> ';

                echo '<a href="hapus_anggota.php?id='
                    . (int)$row['id_anggota']
                    . '" class="btn-hapus">Hapus</a>';

                echo "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>

    </table>
    <br>
    
    <button class="btn" onclick="window.location.href='tambah_anggota.php'">Tambah Anggota Baru</button>

    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const page = document.querySelector('.page');

            if (sessionStorage.getItem('arahSlide') === 'kanan') {
                page.classList.add('slide-in-left');

                sessionStorage.removeItem('arahSlide');
            }
        });
    </script>

</body>
</html>
