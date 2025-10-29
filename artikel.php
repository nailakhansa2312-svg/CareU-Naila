<?php
include 'includes/header.php';

// Cek login
if (!isset($_SESSION['id_siswa'])) {
    header("Location: auth.php");
    exit();
}

// Ambil semua artikel dari database
$sql = "SELECT id_artikel, judul, isi, gambar_thumbnail, tanggal_publikasi FROM artikel ORDER BY tanggal_publikasi DESC";
$result = $conn->query($sql);

$conn->close();
?>

<div class="container">
    <div class="text-center mb-5">
        <h1 class="display-6">Artikel Motivasi & Kesehatan Mental</h1>
        <p class="lead">Temukan wawasan positif dan dukungan untuk kesehatan mentalmu.</p>
    </div>

    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while($artikel = $result->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <img src="<?php echo htmlspecialchars($artikel['gambar_thumbnail']); ?>" class="card-img-top" alt="Gambar Artikel" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($artikel['judul']); ?></h5>
                            <p class="card-text text-muted"><small>Dipublikasikan pada <?php echo date('d M Y', strtotime($artikel['tanggal_publikasi'])); ?></small></p>
                            <p class="card-text">
                                <?php 
                                    // Ringkasan artikel (150 karakter)
                                    echo htmlspecialchars(substr($artikel['isi'], 0, 150)) . '...'; 
                                ?>
                            </p>
                            <a href="artikel_detail.php?id=<?php echo $artikel['id_artikel']; ?>" class="btn btn-primary mt-auto">Baca Selengkapnya</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <p class="text-center">Belum ada artikel yang tersedia.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>