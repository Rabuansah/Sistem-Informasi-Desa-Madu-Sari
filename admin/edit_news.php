<?php
include '../includes/config.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM news WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $isi   = $_POST['isi'];
    $tanggal = date("Y-m-d");

    $sql = "UPDATE news SET judul='$judul', isi='$isi', tanggal='$tanggal' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Berita berhasil diupdate');window.location='list_news.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Berita</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="content">
        <h1>Edit Berita</h1>
        <form method="POST">
            <input type="text" name="judul" value="<?php echo $data['judul']; ?>" required><br><br>
            <textarea name="isi" rows="6" required><?php echo $data['isi']; ?></textarea><br><br>
            <button type="submit" name="update" class="btn">Update</button>
        </form>
    </div>
</body>

</html>