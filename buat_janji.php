<?php
require_once 'includes/db.php';

// Cek apakah user sudah login dan metodenya adalah POST
if (!isset($_SESSION['id_siswa']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 403 Forbidden');
    exit("Akses ditolak.");
}

// Ambil data dari POST
$id_siswa = $_SESSION['id_siswa'];
$id_guru = $_POST['id_guru'];
$tanggal = $_POST['tanggal'];
$waktu = $_POST['waktu'];

// Validasi input
if (empty($id_guru) || empty($tanggal) || empty($waktu)) {
    // Seharusnya divalidasi di frontend, tapi sebagai pengaman tambahan
    header("Location: jadwal.php?error=kolom_kosong");
    exit();
}

// Gabungkan tanggal dan waktu menjadi format DATETIME MySQL
$waktu_mulai_str = $tanggal . ' ' . $waktu;
$waktu_mulai = new DateTime($waktu_mulai_str);

// Validasi tanggal tidak boleh di masa lalu
$sekarang = new DateTime();
if ($waktu_mulai < $sekarang) {
    header("Location: jadwal.php?error=waktu_lampau");
    exit();
}

// Asumsikan durasi konseling adalah 1 jam
$waktu_selesai = clone $waktu_mulai;
$waktu_selesai->add(new DateInterval('PT1H'));

$waktu_mulai_sql = $waktu_mulai->format('Y-m-d H:i:s');
$waktu_selesai_sql = $waktu_selesai->format('Y-m-d H:i:s');

// Siapkan statement untuk insert jadwal
$sql = "INSERT INTO jadwal_konseling (id_siswa, id_guru, waktu_mulai, waktu_selesai, status) VALUES (?, ?, ?, ?, 'Dipesan')";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("iiss", $id_siswa, $id_guru, $waktu_mulai_sql, $waktu_selesai_sql);
    
    if (!$stmt->execute()) {
        error_log("Gagal membuat janji: " . $stmt->error);
        header("Location: jadwal.php?error=gagal_simpan");
        exit();
    }
    
    $stmt->close();
} else {
    error_log("Gagal menyiapkan statement: " . $conn->error);
    header("Location: jadwal.php?error=gagal_sql");
    exit();
}

$conn->close();

// Redirect kembali ke halaman jadwal dengan pesan sukses
header("Location: jadwal.php?sukses=berhasil");
exit();
?>