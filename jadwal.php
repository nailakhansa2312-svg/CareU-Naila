<?php
include 'includes/header.php';

// Cek login
if (!isset($_SESSION['id_siswa'])) {
    header("Location: auth.php");
    exit();
}

$id_siswa = $_SESSION['id_siswa'];

// Ambil data jadwal konseling siswa
$sql = "SELECT j.waktu_mulai, j.status, g.nama_lengkap AS nama_guru
        FROM jadwal_konseling j
        JOIN guru_bk g ON j.id_guru = g.id_guru
        WHERE j.id_siswa = ?
        ORDER BY j.waktu_mulai DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_siswa);
$stmt->execute();
$result = $stmt->get_result();

// Ambil daftar guru untuk form
$guru_sql = "SELECT id_guru, nama_lengkap FROM guru_bk";
$guru_result = $conn->query($guru_sql);

?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="display-6">Jadwal Konseling Anda</h1>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#buatJanjiModal">
            + Buat Janji Konseling
        </button>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Riwayat Janji Temu</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal & Waktu</th>
                            <th>Guru BK</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while($jadwal = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo date('d M Y, H:i', strtotime($jadwal['waktu_mulai'])); ?></td>
                                    <td><?php echo htmlspecialchars($jadwal['nama_guru']); ?></td>
                                    <td>
                                        <?php 
                                            $status = htmlspecialchars($jadwal['status']);
                                            $badge_class = 'bg-secondary';
                                            if ($status == 'Dikonfirmasi') $badge_class = 'bg-success';
                                            if ($status == 'Dibatalkan') $badge_class = 'bg-danger';
                                            if ($status == 'Dipesan') $badge_class = 'bg-warning text-dark';
                                            echo "<span class='badge {$badge_class}'>{$status}</span>";
                                        ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center">Anda belum memiliki janji temu.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Buat Janji -->
<div class="modal fade" id="buatJanjiModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Buat Janji Konseling Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="buat_janji.php" method="POST">
          <div class="modal-body">
                <div class="mb-3">
                    <label for="id_guru" class="form-label">Pilih Guru BK</label>
                    <select class="form-select" id="id_guru" name="id_guru" required>
                        <?php while($guru = $guru_result->fetch_assoc()): ?>
                            <option value="<?php echo $guru['id_guru']; ?>"><?php echo htmlspecialchars($guru['nama_lengkap']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="tanggal" class="form-label">Pilih Tanggal</label>
                    <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                </div>
                <div class="mb-3">
                    <label for="waktu" class="form-label">Pilih Waktu</label>
                    <input type="time" class="form-control" id="waktu" name="waktu" required>
                </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Buat Janji</button>
          </div>
      </form>
    </div>
  </div>
</div>

<?php 
$stmt->close();
$conn->close();
include 'includes/footer.php'; 
?>