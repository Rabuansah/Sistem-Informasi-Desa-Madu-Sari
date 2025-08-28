<?php
include '../includes/config.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Daftar Berita</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f1c40f;
            color: #2c3e50;
        }

        .actions a {
            margin-right: 10px;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="content">
        <h1>Daftar Berita</h1>
        <br>
        <a href="add_news.php" class="btn">+ Tambah Berita</a>
        <table>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
            <?php
            $result = mysqli_query($conn, "SELECT * FROM news ORDER BY tanggal DESC");
            $no = 1;
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . $row['judul'] . "</td>";
                echo "<td>" . $row['tanggal'] . "</td>";
                echo "<td class='actions'>
                <a href='edit_news.php?id=" . $row['id'] . "'>✏️ Edit</a>
                <a href='delete_news.php?id=" . $row['id'] . "' onclick=\"return confirm('Yakin hapus berita ini?');\">🗑️ Hapus</a>
              </td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</body>

</html>