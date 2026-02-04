<?php
// user-profile.php - VERSI TANPA TOMBOL DASHBOARD DI HEADER
session_start();

// Cek login
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: user-login.php');
    exit;
}

include 'config.php';

$user_id = $_SESSION['user_id'];
$message = '';
$message_type = '';

// PROSES UBAH PASSWORD JIKA ADA POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ubah_password'])) {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    
    if (empty($password_lama) || empty($password_baru) || empty($konfirmasi_password)) {
        $message = 'Semua field harus diisi!';
        $message_type = 'danger';
    } elseif ($password_baru !== $konfirmasi_password) {
        $message = 'Password baru tidak sama!';
        $message_type = 'danger';
    } elseif (strlen($password_baru) < 6) {
        $message = 'Password baru minimal 6 karakter!';
        $message_type = 'danger';
    } else {
        // Ambil password hash dari database
        $stmt = $conn->prepare("SELECT password_hash FROM users WHERE id = ?");
        
        if ($stmt === false) {
            $message = 'Error sistem: ' . htmlspecialchars($conn->error);
            $message_type = 'danger';
        } else {
            $stmt->bind_param("i", $user_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                
                if (password_verify($password_lama, $user['password_hash'])) {
                    // Update password baru
                    $new_hash = password_hash($password_baru, PASSWORD_DEFAULT);
                    $update_stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                    
                    if ($update_stmt === false) {
                        $message = 'Error sistem: ' . htmlspecialchars($conn->error);
                        $message_type = 'danger';
                    } else {
                        $update_stmt->bind_param("si", $new_hash, $user_id);
                        
                        if ($update_stmt->execute()) {
                            $message = 'Password berhasil diubah!';
                            $message_type = 'success';
                            
                            // Log activity
                            $log_stmt = $conn->prepare("INSERT INTO user_activity (user_id, aktivitas) VALUES (?, 'Mengubah password')");
                            if ($log_stmt) {
                                $log_stmt->bind_param("i", $user_id);
                                if (!$log_stmt->execute()) {
                                    // Log error tapi jangan tampilkan ke user
                                    error_log("Gagal log activity: " . $log_stmt->error);
                                }
                                $log_stmt->close();
                            }
                        } else {
                            $message = 'Gagal mengubah password!';
                            $message_type = 'danger';
                        }
                        
                        $update_stmt->close();
                    }
                } else {
                    $message = 'Password lama salah!';
                    $message_type = 'danger';
                }
            } else {
                $message = 'User tidak ditemukan!';
                $message_type = 'danger';
            }
            
            $stmt->close();
        }
    }
}

// AMBIL DATA USER DARI DATABASE - SESUAI STRUKTUR TABEL YANG BENAR
$stmt = $conn->prepare("SELECT nama_lengkap, kelas, username, tanggal_daftar, terakhir_login, status FROM users WHERE id = ?");
if ($stmt === false) {
    die("Error sistem: Tidak dapat mengambil data user. Error: " . htmlspecialchars($conn->error));
}
$stmt->bind_param("i", $user_id);
if (!$stmt->execute()) {
    die("Error execute query: " . htmlspecialchars($stmt->error));
}
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user_data = $result->fetch_assoc();
    
    // Set session variables
    $_SESSION['nama_lengkap'] = $user_data['nama_lengkap'];
    $_SESSION['kelas'] = $user_data['kelas'];
    $_SESSION['username'] = $user_data['username'];
    $_SESSION['status'] = $user_data['status'];
    
    // Untuk tampilan
    $nama_lengkap = $user_data['nama_lengkap'];
    $kelas = $user_data['kelas'];
    $username = $user_data['username'];
    $status = $user_data['status'];
    
    // NIS dari session (jika ada) - meskipun tidak ada di tabel
    $nis = isset($_SESSION['nis']) ? $_SESSION['nis'] : '';
} else {
    die("User tidak ditemukan di database!");
}
$stmt->close();

// Hitung statistik peminjaman
$stats_stmt = $conn->prepare("SELECT 
    COUNT(*) as total_pinjaman,
    SUM(CASE WHEN status_peminjaman = 'dipinjam' THEN 1 ELSE 0 END) as sedang_dipinjam,
    SUM(CASE WHEN status_peminjaman = 'dikembalikan' THEN 1 ELSE 0 END) as sudah_dikembalikan
    FROM peminjaman WHERE user_id = ?");
    
if ($stats_stmt) {
    $stats_stmt->bind_param("i", $user_id);
    $stats_stmt->execute();
    $stats_result = $stats_stmt->get_result();
    $stats = $stats_result->fetch_assoc();
    $stats_stmt->close();
} else {
    $stats = ['total_pinjaman' => 0, 'sedang_dipinjam' => 0, 'sudah_dikembalikan' => 0];
}

// Ambil aktivitas terbaru
$activity_stmt = $conn->prepare("SELECT aktivitas, waktu FROM user_activity WHERE user_id = ? ORDER BY waktu DESC LIMIT 5");
if ($activity_stmt) {
    $activity_stmt->bind_param("i", $user_id);
    $activity_stmt->execute();
    $activities = $activity_stmt->get_result();
} else {
    $activities = false;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Perpustakaan Digital MTs IN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }
        .profile-header {
            background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 100%);
            color: white;
            padding: 25px 0;
            box-shadow: 0 4px 12px rgba(30, 100, 30, 0.15);
        }
        .profile-card {
            background: white;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }
        .profile-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.8rem;
            color: #2e7d32;
            margin: 0 auto 20px;
            border: 4px solid white;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .info-section {
            padding: 20px;
            border-bottom: 1px solid #eee;
        }
        .info-section:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #2e7d32;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        .info-value {
            font-size: 1rem;
            color: #333;
            margin-bottom: 15px;
        }
        .nav-sidebar {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        .nav-sidebar a {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            color: #555;
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: all 0.3s;
            font-weight: 500;
        }
        .nav-sidebar a:hover {
            background: #f8f9fa;
            color: #2e7d32;
            border-left-color: #2e7d32;
        }
        .nav-sidebar a.active {
            background: #e8f5e9;
            color: #2e7d32;
            border-left-color: #2e7d32;
        }
        .stat-circle {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: #e8f5e9;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 1.8rem;
            color: #2e7d32;
            font-weight: bold;
        }
        .btn-profile {
            background: #2e7d32;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-profile:hover {
            background: #1b5e20;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.2);
        }
        .btn-outline-profile {
            border: 2px solid #2e7d32;
            color: #2e7d32;
            background: transparent;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-outline-profile:hover {
            background: #2e7d32;
            color: white;
        }
        .activity-item {
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .activity-item:last-child {
            border-bottom: none;
        }
        .activity-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #e8f5e9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2e7d32;
            margin-right: 12px;
        }
        .badge-status {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .badge-status-nonaktif {
            background: #ffebee;
            color: #c62828;
        }
        
        /* Modal styling */
        .modal-header-success {
            background: #2e7d32;
            color: white;
        }
        .password-input-group {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
            background: none;
            border: none;
            padding: 0;
        }
        
        /* Logo container style */
        .logo-container {
            display: flex;
            align-items: center;
        }
        .logo-container img {
            border-radius: 8px;
        }
        .logo-text {
            margin-left: 15px;
        }
        .logo-text h4 {
            margin-bottom: 5px;
        }
        .logo-text p {
            margin-bottom: 0;
            opacity: 0.85;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .profile-avatar {
                width: 80px;
                height: 80px;
                font-size: 2.2rem;
            }
            .stat-circle {
                width: 70px;
                height: 70px;
                font-size: 1.5rem;
            }
        }
        
        @media (max-width: 576px) {
            .profile-header {
                padding: 20px 0;
            }
            .info-section {
                padding: 15px;
            }
            .btn-profile, .btn-outline-profile {
                padding: 8px 16px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header - DIMODIFIKASI: Hilangkan tombol Dashboard -->
    <div class="profile-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="logo-container">
                        <img src="logo_mts.png" height="60" alt="Logo MTs IN" class="rounded">
                        <div class="logo-text">
                            <h4 class="fw-bold mb-1">Profil Siswa</h4>
                            <p class="mb-0">Perpustakaan Digital MTs IN</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-4">
        <!-- Message Alert -->
        <?php if($message): ?>
        <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show mb-4" role="alert">
            <i class="bi <?php echo $message_type == 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle'; ?> me-2"></i>
            <?php echo $message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-4 mb-4">
                <!-- Profile Card -->
                <div class="profile-card">
                    <div class="text-center p-4">
                        <div class="profile-avatar">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <h4 class="fw-bold mb-2"><?php echo htmlspecialchars($nama_lengkap); ?></h4>
                        <p class="text-muted mb-3"><?php echo htmlspecialchars($kelas); ?></p>
                        <div class="badge-status <?php echo $status == 'nonaktif' ? 'badge-status-nonaktif' : ''; ?> mb-4">
                            <i class="bi <?php echo $status == 'aktif' ? 'bi-check-circle' : 'bi-x-circle'; ?> me-2"></i>
                            <?php echo $status == 'aktif' ? 'Siswa Aktif' : 'Siswa Nonaktif'; ?>
                        </div>
                        
                        <!-- Navigation -->
                        <div class="nav-sidebar">
                            <a href="user-profile.php" class="active">
                                <i class="bi bi-person me-3"></i>Profil Saya
                            </a>
                            <a href="user-dashboard.php">
                                <i class="bi bi-speedometer2 me-3"></i>Dashboard
                            </a>
                            <a href="semua-buku.php">
                                <i class="bi bi-search me-3"></i>Cari Buku
                            </a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#ubahPasswordModal">
                                <i class="bi bi-key me-3"></i>Ubah Password
                            </a>
                            <a href="user-logout.php" class="text-danger">
                                <i class="bi bi-box-arrow-right me-3"></i>Logout
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Statistics -->
                <div class="profile-card">
                    <div class="p-4">
                        <h6 class="fw-bold text-success mb-3"><i class="bi bi-graph-up me-2"></i>Statistik</h6>
                        <div class="row text-center">
                            <div class="col-4 mb-3">
                                <div class="stat-circle">
                                    <?php echo $stats['sedang_dipinjam'] ?? 0; ?>
                                </div>
                                <div class="small text-muted">Dipinjam</div>
                            </div>
                            <div class="col-4 mb-3">
                                <div class="stat-circle">
                                    <?php echo $stats['sudah_dikembalikan'] ?? 0; ?>
                                </div>
                                <div class="small text-muted">Dikembali</div>
                            </div>
                            <div class="col-4 mb-3">
                                <div class="stat-circle">
                                    <?php echo $stats['total_pinjaman'] ?? 0; ?>
                                </div>
                                <div class="small text-muted">Total</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Informasi Akun -->
                <div class="profile-card mb-4">
                    <div class="p-4">
                        <h5 class="fw-bold text-success mb-4"><i class="bi bi-person-badge me-2"></i>Informasi Akun</h5>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-section">
                                    <div class="info-label">Nama Lengkap</div>
                                    <div class="info-value"><?php echo htmlspecialchars($nama_lengkap); ?></div>
                                    
                                    <div class="info-label">Username</div>
                                    <div class="info-value"><?php echo htmlspecialchars($username); ?></div>
                                    
                                    <div class="info-label">Kelas</div>
                                    <div class="info-value">
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                            <?php echo htmlspecialchars($kelas); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-section">
                                    <?php if(!empty($nis)): ?>
                                    <div class="info-label">NIS</div>
                                    <div class="info-value"><?php echo htmlspecialchars($nis); ?></div>
                                    <?php endif; ?>
                                    
                                    <div class="info-label">Status Akun</div>
                                    <div class="info-value">
                                        <span class="badge <?php echo $status == 'aktif' ? 'bg-success' : 'bg-danger'; ?>">
                                            <?php echo $status == 'aktif' ? 'Aktif' : 'Nonaktif'; ?>
                                        </span>
                                    </div>
                                    
                                    <div class="info-label">Tanggal Daftar</div>
                                    <div class="info-value">
                                        <?php echo date('d F Y', strtotime($user_data['tanggal_daftar'] ?? date('Y-m-d'))); ?>
                                    </div>
                                    
                                    <div class="info-label">Terakhir Login</div>
                                    <div class="info-value">
                                        <?php 
                                        if(isset($user_data['terakhir_login']) && !empty($user_data['terakhir_login'])) {
                                            echo date('d F Y H:i', strtotime($user_data['terakhir_login']));
                                        } else {
                                            echo 'Belum pernah login';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Aktivitas Terbaru -->
                <div class="profile-card">
                    <div class="p-4">
                        <h5 class="fw-bold text-success mb-4"><i class="bi bi-clock-history me-2"></i>Aktivitas Terbaru</h5>
                        
                        <div class="alert alert-success mb-4">
                            <i class="bi bi-info-circle me-2"></i>
                            Riwayat aktivitas akun Anda di perpustakaan digital.
                        </div>
                        
                        <div>
                            <?php if($activities && $activities->num_rows > 0): ?>
                                <?php while($activity = $activities->fetch_assoc()): ?>
                                <div class="activity-item">
                                    <div class="d-flex align-items-center">
                                        <div class="activity-icon">
                                            <i class="bi bi-activity"></i>
                                        </div>
                                        <div>
                                            <div class="fw-medium"><?php echo htmlspecialchars($activity['aktivitas']); ?></div>
                                            <small class="text-muted">
                                                <?php 
                                                if(isset($activity['waktu']) && !empty($activity['waktu'])) {
                                                    echo date('d/m/Y H:i', strtotime($activity['waktu']));
                                                } else {
                                                    echo date('d/m/Y H:i');
                                                }
                                                ?>
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="text-center py-3">
                                    <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada aktivitas</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mt-4 pt-3 border-top">
                            <a href="semua-buku.php" class="btn btn-profile">
                                <i class="bi bi-search me-2"></i>Cari Buku untuk Dipinjam
                            </a>
                            <a href="user-dashboard.php" class="btn btn-outline-profile ms-2">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Ubah Password -->
    <div class="modal fade" id="ubahPasswordModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header modal-header-success">
                    <h5 class="modal-title"><i class="bi bi-key me-2"></i>Ubah Password</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Lama</label>
                            <div class="password-input-group">
                                <input type="password" name="password_lama" class="form-control" 
                                       placeholder="Masukkan password lama" required>
                                <button type="button" class="password-toggle" data-target="password_lama">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password Baru</label>
                            <div class="password-input-group">
                                <input type="password" name="password_baru" class="form-control" 
                                       placeholder="Masukkan password baru" required>
                                <button type="button" class="password-toggle" data-target="password_baru">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div class="form-text">Minimal 6 karakter</div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                            <div class="password-input-group">
                                <input type="password" name="konfirmasi_password" class="form-control" 
                                       placeholder="Ulangi password baru" required>
                                <button type="button" class="password-toggle" data-target="konfirmasi_password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="ubah_password" class="btn btn-success">Ubah Password</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="py-4 bg-white border-top mt-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <img src="logo_mts.png" height="35" alt="Logo" class="me-2">
                        <div>
                            <p class="mb-0 text-success fw-bold">MTs Ishthifaiyah Nahdliyah</p>
                            <p class="small text-muted mb-0">Sistem Profil Siswa</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="small text-muted mb-0">
                        © 2024 Perpustakaan Digital<br>
                        <a href="index.php" class="text-decoration-none text-success">Kembali ke Beranda</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        document.querySelectorAll('.password-toggle').forEach(toggle => {
            toggle.addEventListener('click', function() {
                const targetName = this.getAttribute('data-target');
                const input = document.querySelector(`input[name="${targetName}"]`);
                const icon = this.querySelector('i');
                
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
            });
        });
        
        // Auto focus on modal open
        const passwordModal = document.getElementById('ubahPasswordModal');
        if (passwordModal) {
            passwordModal.addEventListener('shown.bs.modal', function() {
                const input = this.querySelector('input[name="password_lama"]');
                if (input) input.focus();
            });
        }
        
        // Form validation
        const passwordForm = document.querySelector('form[action*="user-profile.php"]');
        if (passwordForm) {
            passwordForm.addEventListener('submit', function(e) {
                const newPass = this.querySelector('input[name="password_baru"]').value;
                const confirmPass = this.querySelector('input[name="konfirmasi_password"]').value;
                
                if (newPass !== confirmPass) {
                    e.preventDefault();
                    alert('Password baru dan konfirmasi tidak sama!');
                    return false;
                }
                
                if (newPass.length < 6) {
                    e.preventDefault();
                    alert('Password baru minimal 6 karakter!');
                    return false;
                }
                
                return true;
            });
        }
        
        // Smooth animations
        document.addEventListener('DOMContentLoaded', function() {
            // Animate cards on load
            const cards = document.querySelectorAll('.profile-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '0';
                    card.style.transform = 'translateY(20px)';
                    card.style.transition = 'all 0.5s ease';
                    
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    }, 100);
                }, index * 100);
            });
        });
    </script>
</body>
</html>