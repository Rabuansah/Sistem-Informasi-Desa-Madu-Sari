<?php
include '../includes/config.php';

$id = $_GET['id'];
$sql = "DELETE FROM news WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    echo "<script>alert('Berita berhasil dihapus');window.location='list_news.php';</script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
