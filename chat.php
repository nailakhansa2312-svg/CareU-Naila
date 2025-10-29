<?php
include 'includes/header.php';

// Cek login
if (!isset($_SESSION['id_siswa'])) {
    header("Location: auth.php");
    exit();
}

$id_siswa = $_SESSION['id_siswa'];
// Untuk saat ini, asumsikan siswa chat dengan guru BK pertama (ID=1)
$id_guru = 1;

// Ambil data guru BK
$guru_info_sql = "SELECT nama_lengkap, status_online, foto_profil FROM guru_bk WHERE id_guru = ?";
$stmt_guru = $conn->prepare($guru_info_sql);
$stmt_guru->bind_param("i", $id_guru);
$stmt_guru->execute();
$guru_result = $stmt_guru->get_result();
$guru = $guru_result->fetch_assoc();
$stmt_guru->close();

// Ambil riwayat chat
$chat_sql = "SELECT id_pengirim, pesan, timestamp, pengirim_role FROM chat WHERE (id_pengirim = ? AND id_penerima = ?) OR (id_pengirim = ? AND id_penerima = ?) ORDER BY timestamp ASC";
$stmt_chat = $conn->prepare($chat_sql);
$stmt_chat->bind_param("iiii", $id_siswa, $id_guru, $id_guru, $id_siswa);
$stmt_chat->execute();
$chat_result = $stmt_chat->get_result();

?>

<div class="chat-container shadow-sm">
    <!-- Header Chat -->
    <div class="chat-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <img src="<?php echo htmlspecialchars($guru['foto_profil']); ?>" alt="Foto Profil Guru" class="rounded-circle me-3" width="50" height="50">
            <div>
                <h5 class="mb-0"><?php echo htmlspecialchars($guru['nama_lengkap']); ?></h5>
                <small class="text-muted"><span class="badge bg-<?php echo $guru['status_online'] == 'Online' ? 'success' : 'secondary'; ?>"><?php echo $guru['status_online']; ?></span></small>
            </div>
        </div>
        <button class="btn btn-outline-danger btn-sm">Laporkan Masalah</button>
    </div>

    <!-- Kotak Pesan -->
    <div class="chat-box" id="chat-box">
        <?php if ($chat_result->num_rows > 0): ?>
            <?php while($msg = $chat_result->fetch_assoc()): ?>
                <?php 
                    $is_sender = ($msg['pengirim_role'] == 'siswa');
                    $message_class = $is_sender ? 'sender' : 'receiver';
                ?>
                <div class="message <?php echo $message_class; ?>">
                    <div class="message-content">
                        <p class="mb-0"><?php echo htmlspecialchars($msg['pesan']); ?></p>
                        <div class="message-time text-end"><?php echo date('H:i', strtotime($msg['timestamp'])); ?></div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-muted">Mulai percakapan Anda dengan guru BK.</p>
        <?php endif; ?>
    </div>

    <!-- Form Input Pesan -->
    <form action="kirim_pesan.php" method="POST" class="chat-input-form" id="chat-form">
        <input type="hidden" name="id_penerima" value="<?php echo $id_guru; ?>">
        <input type="text" name="pesan" class="form-control" placeholder="Ketik pesan Anda..." autocomplete="off" required>
        <button type="submit" class="btn btn-primary">➤</button>
    </form>
</div>

<?php 
$stmt_chat->close();
$conn->close();
include 'includes/footer.php'; 
?>