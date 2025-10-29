<?php
include 'includes/header.php';

// Cek login
if (!isset($_SESSION['id_siswa'])) {
    header("Location: auth.php");
    exit();
}

// Cek apakah ID artikel ada di URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Redirect jika ID tidak valid
    header("Location: artikel.php");
    exit();
}

$id_artikel = intval($_GET['id']);

// Ambil detail artikel dari database
$sql = "SELECT a.judul, a.isi, a.gambar_thumbnail, a.tanggal_publikasi, g.nama_lengkap as nama_penulis 
        FROM artikel a 
        JOIN guru_bk g ON a.id_penulis = g.id_guru 
        WHERE a.id_artikel = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_artikel);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $artikel = $result->fetch_assoc();
} else {
    // Jika artikel tidak ditemukan
    echo "<p>Artikel tidak ditemukan.</p>";
    include 'includes/footer.php';
    exit();
}

$stmt->close();
$conn->close();
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <article>
                <!-- Judul Artikel -->
                <h1 class="mb-3"><?php echo htmlspecialchars($artikel['judul']); ?></h1>

                <!-- Info Penulis dan Tanggal -->
                <p class="text-muted">
                    Ditulis oleh <?php echo htmlspecialchars($artikel['nama_penulis']); ?> <br>
                    <small>Dipublikasikan pada <?php echo date('d F Y', strtotime($artikel['tanggal_publikasi'])); ?></small>
                </p>

                <hr>

                <!-- Gambar Artikel -->
                <img src="<?php echo htmlspecialchars($artikel['gambar_thumbnail']); ?>" class="img-fluid rounded mb-4" alt="Gambar Artikel">

                <!-- Isi Artikel -->
                <div class="fs-5">
                    <?php 
                        // Menggunakan nl2br untuk mengubah newline menjadi <br> agar format paragraf tetap terjaga
                        echo nl2br(htmlspecialchars($artikel['isi'])); 
                    ?>
                </div>
            </article>

            <hr class="my-4">

            <a href="artikel.php" class="btn btn-outline-primary">← Kembali ke Daftar Artikel</a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>