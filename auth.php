<?php
require_once 'includes/db.php';

$login_error = '';
$register_error = '';

// Redirect jika sudah login
if (isset($_SESSION['id_siswa'])) {
    header("Location: index.php");
    exit();
} elseif (isset($_SESSION['id_guru'])) {
    header("Location: admin/index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'] ?? '';

    // --- PROSES LOGIN ---
    if ($action == 'login') {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';

        if (empty($email) || empty($password) || empty($role)) {
            $login_error = "Semua kolom harus diisi.";
        } else {
            // Logika untuk Siswa
            if ($role == 'siswa') {
                if ($email == 'siswa@siswa' && $password == 'siswa') {
                    unset($_SESSION['id_guru']); // Hapus sesi guru jika ada
                    $_SESSION['id_siswa'] = 101; // ID Siswa Statis
                    $_SESSION['nama_lengkap'] = 'Siswa';
                    header("Location: /CareU/index.php");
                    exit();
                } else {
                    $login_error = "Email atau password untuk Siswa salah.";
                }
            }
            // Logika untuk Guru
            elseif ($role == 'guru') {
                if ($email == 'guru@guru' && $password == 'guru') {
                    // Ambil guru pertama dari database untuk memastikan ID valid
                    $sql_guru = "SELECT id_guru, nama_lengkap FROM guru_bk ORDER BY id_guru ASC LIMIT 1";
                    $result_guru = $conn->query($sql_guru);
                    if ($result_guru->num_rows > 0) {
                        $guru = $result_guru->fetch_assoc();
                        unset($_SESSION['id_siswa']); // Hapus sesi siswa jika ada
                        $_SESSION['id_guru'] = $guru['id_guru'];
                        $_SESSION['nama_guru'] = $guru['nama_lengkap'];
                        header("Location: /CareU/admin/index.php");
                        exit();
                    } else {
                        // Tidak ada guru di database, berikan pesan error
                        $login_error = "Login gagal: Tidak ada data guru di sistem.";
                    }
                } else {
                    $login_error = "Email atau password untuk Guru salah.";
                }
            }
            // Jika peran tidak valid (seharusnya tidak terjadi)
            else {
                $login_error = "Peran yang dipilih tidak valid.";
            }
        }
    }

    // --- PROSES REGISTER ---
    if ($action == 'register') {
        // ... (logika register tetap sama)
        $nama_lengkap = $_POST['nama_lengkap'];
        $kelas = $_POST['kelas'];
        $usia = $_POST['usia'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        if (empty($nama_lengkap) || empty($kelas) || empty($usia) || empty($email) || empty($password)) {
            $register_error = "Semua kolom harus diisi.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $register_error = "Format email tidak valid.";
        } else {
            $sql_check = "SELECT id_siswa FROM siswa WHERE email = ?";
            $stmt_check = $conn->prepare($sql_check);
            $stmt_check->bind_param("s", $email);
            $stmt_check->execute();
            if ($stmt_check->get_result()->num_rows > 0) {
                $register_error = "Email sudah terdaftar.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql_insert = "INSERT INTO siswa (nama_lengkap, kelas, usia, email, password) VALUES (?, ?, ?, ?, ?)";
                $stmt_insert = $conn->prepare($sql_insert);
                $stmt_insert->bind_param("ssiss", $nama_lengkap, $kelas, $usia, $email, $hashed_password);
                if ($stmt_insert->execute()) {
                    $new_user_id = $conn->insert_id;
                    $_SESSION['id_siswa'] = $new_user_id;
                    $_SESSION['nama_lengkap'] = $nama_lengkap;
                    header("Location: index.php");
                    exit();
                } else {
                    $register_error = "Terjadi kesalahan saat mendaftar.";
                }
                $stmt_insert->close();
            }
            $stmt_check->close();
        }
    }
}

$conn->close();
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header">
                <ul class="nav nav-tabs card-header-tabs" id="authTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#login" type="button" role="tab">Login</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#register" type="button" role="tab">Daftar (Khusus Siswa)</button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-4 p-md-5">
                <div class="tab-content" id="authTabsContent">
                    <!-- Panel Login -->
                    <div class="tab-pane fade show active" id="login" role="tabpanel">
                        <div class="text-center mb-4">
                            <i class="bi bi-heart-pulse-fill text-primary" style="font-size: 3rem;"></i>
                            <h5 class="card-title mt-2">Login ke CareU</h5>
                        </div>
                        <?php if ($login_error): ?>
                            <div class="alert alert-danger"><?php echo $login_error; ?></div>
                        <?php endif; ?>
                        <form action="auth.php" method="POST">
                            <input type="hidden" name="action" value="login">
                            <div class="mb-3">
                                <label for="email-login" class="form-label">Alamat Email</label>
                                <input type="email" class="form-control" id="email-login" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password-login" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password-login" name="password" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" id="roleLabel">Login sebagai:</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="role" id="roleSiswa" value="siswa" checked>
                                    <label class="form-check-label" for="roleSiswa">Siswa</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="role" id="roleGuru" value="guru">
                                    <label class="form-check-label" for="roleGuru">Guru BK</label>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Login</button>
                            </div>
                        </form>
                    </div>

                    <!-- Panel Register -->
                    <div class="tab-pane fade" id="register" role="tabpanel">
                         <div class="text-center mb-4">
                            <i class="bi bi-person-plus-fill text-primary" style="font-size: 3rem;"></i>
                            <h5 class="card-title mt-2">Daftar Akun Siswa Baru</h5>
                        </div>
                        <?php if ($register_error): ?>
                            <div class="alert alert-danger"><?php echo $register_error; ?></div>
                        <?php endif; ?>
                        <form action="auth.php" method="POST">
                             <input type="hidden" name="action" value="register">
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="kelas" class="form-label">Kelas</label>
                                    <input type="text" class="form-control" id="kelas" name="kelas" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="usia" class="form-label">Usia</label>
                                    <input type="number" class="form-control" id="usia" name="usia" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="email-register" class="form-label">Alamat Email</label>
                                <input type="email" class="form-control" id="email-register" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password-register" class="form-label">Password</label>
                                <input type="password" class="form-control" id="password-register" name="password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Daftar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const roleLabel = document.getElementById('roleLabel');
    const radioSiswa = document.getElementById('roleSiswa');
    const radioGuru = document.getElementById('roleGuru');

    function updateRoleLabel() {
        if (radioSiswa.checked) {
            roleLabel.textContent = 'Login sebagai Siswa';
        } else if (radioGuru.checked) {
            roleLabel.textContent = 'Login sebagai Guru BK';
        }
    }

    // Atur teks label awal saat halaman dimuat
    updateRoleLabel();

    // Tambahkan event listener ke kedua radio button
    radioSiswa.addEventListener('change', updateRoleLabel);
    radioGuru.addEventListener('change', updateRoleLabel);
});
</script>

<?php include 'includes/footer.php'; ?>