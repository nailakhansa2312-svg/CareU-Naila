<?php
require_once 'includes/db.php';

// Default response
$response = ['status' => 'error', 'message' => 'Terjadi kesalahan.'];

// Cek apakah user sudah login dan metodenya adalah POST
if (!isset($_SESSION['id_siswa']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Akses ditolak.';
} else {
    // Ambil data dari POST
    $id_siswa = $_SESSION['id_siswa'];
    $id_penerima = $_POST['id_penerima']; // Ini adalah ID guru BK
    $pesan = trim($_POST['pesan']);
    $pengirim_role = 'siswa';

    if (empty($pesan) || empty($id_penerima)) {
        $response['message'] = 'Pesan tidak boleh kosong.';
    } else {
        $sql = "INSERT INTO chat (id_pengirim, id_penerima, pesan, pengirim_role) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("iiss", $id_siswa, $id_penerima, $pesan, $pengirim_role);
            if ($stmt->execute()) {
                $response['status'] = 'success';
                $response['message'] = 'Pesan terkirim.';
            } else {
                error_log("Gagal menyimpan pesan: " . $stmt->error);
                $response['message'] = 'Gagal menyimpan pesan ke database.';
            }
            $stmt->close();
        } else {
            error_log("Gagal menyiapkan statement: " . $conn->error);
            $response['message'] = 'Gagal menyiapkan query database.';
        }
    }
    $conn->close();
}

// Cek apakah ini request AJAX atau bukan
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    header('Content-Type: application/json');
    echo json_encode($response);
    exit();
} else {
    // Fallback untuk non-AJAX request
    header("Location: chat.php");
    exit();
}
?>