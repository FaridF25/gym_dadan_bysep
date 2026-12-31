<?php
include 'koneksi.php';

// Mengambil ID anggota dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: anggota.php");
    exit;
}

// Mengambil data anggota berdasarkan ID
$query = mysqli_prepare(
    $koneksi,
    "SELECT * FROM anggota WHERE id_anggota = ?"
);

mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data anggota tidak ditemukan!");
}

$error = "";

// Proses update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama = trim($_POST['nama_anggota'] ?? '');
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $alamat = trim($_POST['alamat'] ?? '');
    $no_hp = trim($_POST['no_hp'] ?? '');

    if (
        $nama === '' ||
        !in_array($jenis_kelamin, ['Laki-laki', 'Perempuan'], true) ||
        $alamat === '' ||
        $no_hp === ''
    ) {
        $error = "Data tidak lengkap atau tidak valid!";
    } else {

        $update = mysqli_prepare(
            $koneksi,
            "UPDATE anggota
             SET nama_anggota = ?,
                 jenis_kelamin = ?,
                 alamat = ?,
                 no_hp = ?
             WHERE id_anggota = ?"
        );

        mysqli_stmt_bind_param(
            $update,
            "ssssi",
            $nama,
            $jenis_kelamin,
            $alamat,
            $no_hp,
            $id
        );

        if (mysqli_stmt_execute($update)) {
            header("Location: anggota.php?status=updated");
            exit;
        } else {
            $error = "Gagal memperbarui data!";
        }
    }

    $data['nama_anggota'] = $nama;
    $data['jenis_kelamin'] = $jenis_kelamin;
    $data['alamat'] = $alamat;
    $data['no_hp'] = $no_hp;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Anggota</title>

    <link rel="stylesheet" href="style.css">
    <style>

        .text{
            color: orange;
        }

    </style>
</head>

<body class="edit-page">

<div class="page slide-in">

    <div class="edit-container">

        <h2 style="color:orange">Edit Data Anggota</h2>

        <p style="color:orange">Silakan ubah informasi Member di bawah ini.</p>

        <?php if ($error): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="text">
                <label class="text">Nama Anggota</label>

                <input
                    type="text"
                    name="nama_anggota"
                    value="<?= htmlspecialchars($data['nama_anggota']) ?>"
                    required
                >
                

            </div>

            <br>
            
            <div class="text">
                <label class="text">Jenis Kelamin</label>

                <select name="jenis_kelamin" required>

                    <option value="Laki-laki"
                        <?= $data['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>
                        Laki-laki
                    </option>

                    <option value="Perempuan"
                        <?= $data['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>
                        Perempuan
                    </option>

                </select>
            </div>

            <br>

            <div class="text">
                <label class="text">Alamat</label>

                <textarea name="alamat" required><?= htmlspecialchars($data['alamat']) ?></textarea>
            </div>

            <br>
            
            <div class="text">
                <label class="text">Nomor HP</label>

                <input
                    type="text"
                    name="no_hp"
                    value="<?= htmlspecialchars($data['no_hp']) ?>"
                    required
                >
            </div>

           <br>
           
            <div class="button-group">

                <button type="submit" class="btn-simpan">
                    Simpan Perubahan
                </button>

                <button
                    type="button"
                    class="btn-kembali"
                    onclick="kembali()"
                >
                    Kembali
                </button>

            </div>

        </form>

    </div>

</div>

<script>
function kembali() {
    const page = document.querySelector('.page');

    page.classList.remove('slide-in');
    page.classList.add('slide-out-right');

    sessionStorage.setItem('arahSlide', 'kanan');

    setTimeout(function() {
        window.location.href = 'anggota.php';
    }, 500);
}
</script>

</body>
</html>