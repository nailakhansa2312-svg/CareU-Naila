<?php
include 'includes/header.php';

// Cek apakah siswa sudah login, jika tidak, redirect ke halaman login
if (!isset($_SESSION['id_siswa'])) {
    header("Location: auth.php");
    exit();
}

// Ambil nama siswa dari session
$nama_siswa = $_SESSION['nama_lengkap'];

// Ambil kutipan motivasi acak dari database
$sql = "SELECT teks_kutipan FROM kutipan_motivasi ORDER BY RAND() LIMIT 1";
$result = $conn->query($sql);
$kutipan = $result->fetch_assoc();

$conn->close();
?>

<div class="text-center">
    <h1 class="display-5">Hai, <?php echo htmlspecialchars($nama_siswa); ?> 👋</h1>
    <p class="lead">Selamat datang di CareU. Kami siap membantumu.</p>
</div>

<div class="row mt-5 text-center">
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="fs-1">🗨️</h2>
                <h5 class="card-title">Konsultasi Sekarang</h5>
                <p class="card-text">Mulai percakapan rahasia dengan guru BK.</p>
                <a href="chat.php" class="btn btn-primary">Mulai Chat</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="fs-1">🗓️</h2>
                <h5 class="card-title">Jadwal Konseling</h5>
                <p class="card-text">Buat janji temu atau lihat jadwal yang ada.</p>
                <a href="jadwal.php" class="btn btn-primary">Lihat Jadwal</a>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h2 class="fs-1">📰</h2>
                <h5 class="card-title">Artikel Motivasi</h5>
                <p class="card-text">Baca artikel untuk kesehatan mentalmu.</p>
                <a href="artikel.php" class="btn btn-primary">Baca Artikel</a>
            </div>
        </div>
    </div>
</div>

<div class="mt-5 text-center">
    <figure>
        <blockquote class="blockquote">
            <p>"<?php echo htmlspecialchars($kutipan['teks_kutipan']); ?>"</p>
        </blockquote>
        <figcaption class="blockquote-footer">
            Kutipan Hari Ini
        </figcaption>
    </figure>
</div>

<?php include 'includes/footer.php'; ?>