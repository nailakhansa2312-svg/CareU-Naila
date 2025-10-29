<?php
include 'includes/header.php';

// Cek login
if (!isset($_SESSION['id_siswa'])) {
    header("Location: auth.php");
    exit();
}

$id_siswa = $_SESSION['id_siswa'];

// Ambil data lengkap siswa dari database
$sql = "SELECT nama_lengkap, kelas, usia, email, foto_profil FROM siswa WHERE id_siswa = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_siswa);
$stmt->execute();
$result = $stmt->get_result();
$siswa = $result->fetch_assoc();

$stmt->close();
$conn->close();

if (!$siswa) {
    // Jika data siswa tidak ditemukan, handle error
    echo "Data siswa tidak ditemukan.";
    include 'includes/footer.php';
    exit();
}
?>

<div class="container">
    <div class="text-center mb-4">
        <h1 class="display-6">Profil Anda</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-4 text-center">
                            <img src="<?php echo htmlspecialchars($siswa['foto_profil']); ?>" alt="Foto Profil" class="img-fluid rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                        </div>
                        <div class="col-md-8">
                            <h3><?php echo htmlspecialchars($siswa['nama_lengkap']); ?></h3>
                            <p class="text-muted mb-1"><strong>Kelas:</strong> <?php echo htmlspecialchars($siswa['kelas']); ?></p>
                            <p class="text-muted mb-1"><strong>Usia:</strong> <?php echo htmlspecialchars($siswa['usia']); ?> tahun</p>
                            <p class="text-muted mb-3"><strong>Email:</strong> <?php echo htmlspecialchars($siswa['email']); ?></p>
                            
                            <hr>

                            <div class="d-flex flex-wrap gap-2 mt-3">
                                <button class="btn btn-outline-primary" disabled>✏️ Edit Profil</button>
                                <a href="jadwal.php" class="btn btn-outline-secondary">🗓️ Riwayat Konseling</a>
                                <a href="logout.php" class="btn btn-danger">🚪 Keluar</a>
                            </div>
                             <small class="d-block text-muted mt-2">*Fitur Edit Profil akan segera tersedia.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>