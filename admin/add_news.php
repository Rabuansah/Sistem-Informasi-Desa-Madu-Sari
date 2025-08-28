<?php
include '../includes/config.php';

if (isset($_POST['submit'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi   = mysqli_real_escape_string($conn, $_POST['isi']);
    $tanggal = date("Y-m-d");

    $sql = "INSERT INTO news (judul, isi, tanggal) VALUES ('$judul', '$isi', '$tanggal')";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Berita berhasil ditambahkan');window.location='../news.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Berita</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="content">
        <h1>Tambah Berita Baru</h1>
        <form method="POST">
            <input type="text" name="judul" placeholder="Judul Berita" required><br><br>
            <textarea name="isi" rows="6" placeholder="Isi Berita..." required></textarea><br><br>
            <button type="submit" name="submit" class="btn">Simpan</button>
        </form>
    </div>
</body>

</html>