<?php include 'includes/header.php'; ?>
<?php include 'includes/config.php'; ?>

<section class="page-header">
    <h1 class="fade-in">Berita & Pengumuman</h1>
    <p class="fade-in-delay">Informasi terbaru dari Desa Madu Sari</p>
</section>

<section class="content">
    <?php
    $result = mysqli_query($conn, "SELECT * FROM news ORDER BY tanggal DESC");
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<article class='news-item'>";
            echo "<h2>" . $row['judul'] . "</h2>";
            echo "<small>Diposting: " . $row['tanggal'] . "</small>";
            echo "<p>" . nl2br($row['isi']) . "</p>";
            echo "</article>";
        }
    } else {
        echo "<p>Belum ada berita.</p>";
    }
    ?>
</section>

<?php include 'includes/footer.php'; ?>