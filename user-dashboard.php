<?php
// user-dashboard.php - UPDATE
session_start();

// Cek login
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: user-login.php');
    exit;
}

include 'database-init.php'; // GANTI INI

$user_id = $_SESSION['user_id'];
$nama_lengkap = $_SESSION['nama_lengkap'];
$kelas = $_SESSION['kelas'];
$nis = $_SESSION['nis'];
$username = $_SESSION['username'];

// Ambil data user lengkap
$user_data = getUserData($user_id);

// Ambil statistik peminjaman
$stats_stmt = $conn->prepare("SELECT 
    COUNT(*) as total_pinjaman,
    SUM(CASE WHEN status_peminjaman = 'dipinjam' THEN 1 ELSE 0 END) as sedang_dipinjam,
    SUM(CASE WHEN status_peminjaman = 'dikembalikan' THEN 1 ELSE 0 END) as sudah_dikembalikan
    FROM peminjaman WHERE user_id = ?");
$stats_stmt->bind_param("i", $user_id);
$stats_stmt->execute();
$stats_result = $stats_stmt->get_result();
$stats = $stats_result->fetch_assoc();

// Ambil aktivitas terbaru
$activity_stmt = $conn->prepare("SELECT aktivitas, waktu FROM user_activity WHERE user_id = ? ORDER BY waktu DESC LIMIT 5");
$activity_stmt->bind_param("i", $user_id);
$activity_stmt->execute();
$activities = $activity_stmt->get_result();

// Ambil buku yang sedang dipinjam
$pinjam_stmt = $conn->prepare("SELECT p.*, b.judul, b.penulis FROM peminjaman p 
                              JOIN buku b ON p.buku_id = b.id 
                              WHERE p.user_id = ? AND p.status_peminjaman = 'dipinjam' 
                              ORDER BY p.tanggal_pinjam DESC LIMIT 3");
$pinjam_stmt->bind_param("i", $user_id);
$pinjam_stmt->execute();
$buku_dipinjam = $pinjam_stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Perpustakaan Digital MTs IN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        /* DASHBOARD MODERN STYLES */
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* Header */
        .dashboard-header {
            background: linear-gradient(135deg, #1b5e20 0%, #2e7d32 100%);
            color: white;
            padding: 15px 0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        /* Navigation */
        .dashboard-nav {
            background: white;
            padding: 12px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .dashboard-nav a {
            color: #555;
            text-decoration: none;
            padding: 10px 20px;
            margin: 0 5px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .dashboard-nav a:hover, .dashboard-nav a.active {
            background: rgba(46, 125, 50, 0.1);
            color: #2e7d32;
        }
        
        .dashboard-nav a.active {
            background: #2e7d32;
            color: white;
        }
        
        /* Welcome Alert */
        .welcome-alert {
            background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 100%);
            color: white;
            border: none;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 8px 20px rgba(46, 125, 50, 0.2);
        }
        
        /* Stat Cards */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.08);
            transition: all 0.3s;
            height: 100%;
            margin-bottom: 20px;
            border: 1px solid #f0f0f0;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }
        
        .stat-card-1 {
            border-top: 4px solid #2e7d32;
        }
        
        .stat-card-2 {
            border-top: 4px solid #17a2b8;
        }
        
        .stat-card-3 {
            border-top: 4px solid #ffc107;
        }
        
        .stat-card-4 {
            border-top: 4px solid #dc3545;
        }
        
        /* Quick Cards */
        .quick-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s;
            height: 100%;
            margin-bottom: 20px;
            border: 2px solid transparent;
            box-shadow: 0 5px 15px rgba(0,0,0,0.06);
        }
        
        .quick-card:hover {
            border-color: #2e7d32;
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .quick-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 100%);
            color: white;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
        }
        
        /* Main Cards */
        .main-card {
            background: white;
            border-radius: 15px;
            border: none;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .main-card .card-header {
            background: white;
            border-bottom: 2px solid #f0f0f0;
            padding: 20px 25px;
            font-weight: 600;
            font-size: 1.1rem;
            color: #2e7d32;
        }
        
        .main-card .card-body {
            padding: 25px;
        }
        
        /* Tables */
        .table-hover tbody tr {
            transition: all 0.2s;
        }
        
        .table-hover tbody tr:hover {
            background-color: rgba(46, 125, 50, 0.05);
        }
        
        /* Badges */
        .badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 500;
        }
        
        /* Footer */
        .dashboard-footer {
            background: white;
            border-top: 1px solid #eaeaea;
            padding: 25px 0;
            margin-top: 40px;
        }
        
        /* User Avatar */
        .user-avatar {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .dashboard-nav a {
                padding: 8px 12px;
                margin: 0 2px;
                font-size: 0.9rem;
            }
            
            .stat-card, .quick-card {
                padding: 20px;
                margin-bottom: 15px;
            }
            
            .welcome-alert {
                padding: 20px;
            }
            
            .main-card .card-header, 
            .main-card .card-body {
                padding: 15px;
            }
        }
        
        @media (max-width: 576px) {
            .dashboard-nav {
                overflow-x: auto;
                white-space: nowrap;
                padding: 10px 0;
            }
            
            .dashboard-nav a {
                display: inline-block;
            }
            
            .stat-card h3 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <img src="logo_mts.png" height="50" alt="Logo" class="me-3">
                        <div>
                            <h4 class="fw-bold mb-0">Dashboard Siswa</h4>
                            <p class="mb-0 small opacity-90">Perpustakaan Digital MTs IN</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="d-flex align-items-center justify-content-end">
                        <div class="user-avatar me-3">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <div class="text-start">
                            <div class="fw-bold"><?php echo htmlspecialchars($nama_lengkap); ?></div>
                            <div class="small opacity-90">
                                <i class="bi bi-mortarboard me-1"></i><?php echo htmlspecialchars($kelas); ?>
                                <?php if(isset($nis) && !empty($nis)): ?>
                                <span class="ms-3">
                                    <i class="bi bi-card-text me-1"></i>NIS: <?php echo htmlspecialchars($nis); ?>
                                </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <div class="dashboard-nav">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center">
                <a href="user-dashboard.php" class="active">
                    <i class="bi bi-speedometer2 me-1"></i>Dashboard
                </a>
                <a href="semua-buku.php">
                    <i class="bi bi-search me-1"></i>Cari Buku
                </a>
                <a href="user-peminjaman.php">
                    <i class="bi bi-book me-1"></i>Peminjaman
                </a>
                <a href="user-profile.php">
                    <i class="bi bi-person me-1"></i>Profil
                </a>
                <a href="index.php">
                    <i class="bi bi-house me-1"></i>Beranda
                </a>
                <a href="user-logout.php" class="ms-auto text-danger">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-4">
        <!-- Welcome -->
        <div class="welcome-alert">
            <div class="d-flex align-items-center">
                <i class="bi bi-emoji-smile fs-1 me-4"></i>
                <div>
                    <h4 class="fw-bold mb-1">Selamat datang, <?php echo htmlspecialchars($nama_lengkap); ?>!</h4>
                    <p class="mb-0 opacity-90">Gunakan dashboard untuk mengakses koleksi buku digital dan kelola peminjaman Anda.</p>
                </div>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row mb-4">
            <div class="col-md-3 col-6">
                <div class="stat-card stat-card-1">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="fw-bold mb-1"><?php echo $stats['sedang_dipinjam'] ?? 0; ?></h3>
                            <p class="mb-0 text-muted">Buku Dipinjam</p>
                        </div>
                        <i class="bi bi-book fs-2 opacity-75 text-success"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card stat-card-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="fw-bold mb-1"><?php echo $stats['sudah_dikembalikan'] ?? 0; ?></h3>
                            <p class="mb-0 text-muted">Selesai</p>
                        </div>
                        <i class="bi bi-check-circle fs-2 opacity-75 text-info"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card stat-card-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="fw-bold mb-1"><?php echo $stats['total_pinjaman'] ?? 0; ?></h3>
                            <p class="mb-0 text-muted">Total</p>
                        </div>
                        <i class="bi bi-clock-history fs-2 opacity-75 text-warning"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-card stat-card-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="fw-bold mb-1">0</h3>
                            <p class="mb-0 text-muted">Rating</p>
                        </div>
                        <i class="bi bi-star fs-2 opacity-75 text-danger"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Buku yang sedang dipinjam -->
        <?php if($buku_dipinjam->num_rows > 0): ?>
        <div class="main-card">
            <div class="card-header">
                <i class="bi bi-book me-2"></i>Buku Sedang Dipinjam
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Judul Buku</th>
                                <th>Penulis</th>
                                <th>Tanggal Pinjam</th>
                                <th>Batas Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($pinjam = $buku_dipinjam->fetch_assoc()): 
                                $batas_kembali = date('Y-m-d', strtotime($pinjam['tanggal_pinjam'] . ' + 7 days'));
                            ?>
                            <tr>
                                <td class="fw-semibold"><?php echo htmlspecialchars($pinjam['judul']); ?></td>
                                <td><?php echo htmlspecialchars($pinjam['penulis']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($pinjam['tanggal_pinjam'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($batas_kembali)); ?></td>
                                <td><span class="badge bg-warning">Dipinjam</span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12 mb-3">
                <h5 class="fw-bold text-success">
                    <i class="bi bi-lightning-charge me-2"></i>Aksi Cepat
                </h5>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="semua-buku.php" class="text-decoration-none">
                    <div class="quick-card">
                        <div class="quick-icon">
                            <i class="bi bi-search"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Cari Buku</h5>
                        <p class="text-muted small mb-0">Temukan buku baru di koleksi digital</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="user-peminjaman.php" class="text-decoration-none">
                    <div class="quick-card">
                        <div class="quick-icon">
                            <i class="bi bi-book"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Peminjaman</h5>
                        <p class="text-muted small mb-0">Lihat status pinjaman Anda</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="user-profile.php" class="text-decoration-none">
                    <div class="quick-card">
                        <div class="quick-icon">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Profil Saya</h5>
                        <p class="text-muted small mb-0">Kelola akun dan data pribadi</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-3 col-md-6">
                <a href="index.php" class="text-decoration-none">
                    <div class="quick-card">
                        <div class="quick-icon">
                            <i class="bi bi-house"></i>
                        </div>
                        <h5 class="fw-bold mb-2">Beranda</h5>
                        <p class="text-muted small mb-0">Kembali ke halaman utama</p>
                    </div>
                </a>
            </div>
        </div>

        <!-- Activity & Information -->
        <div class="row">
            <div class="col-lg-8">
                <div class="main-card">
                    <div class="card-header">
                        <i class="bi bi-clock-history me-2"></i>Aktivitas Terbaru
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Aktivitas</th>
                                        <th>Waktu</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if($activities->num_rows > 0): ?>
                                        <?php while($activity = $activities->fetch_assoc()): ?>
                                        <tr>
                                            <td>
                                                <i class="bi bi-check-circle text-success me-2"></i>
                                                <?php echo htmlspecialchars($activity['aktivitas']); ?>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">
                                                    <i class="bi bi-clock me-1"></i>
                                                    <?php echo date('d/m/Y H:i', strtotime($activity['waktu'])); ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="2" class="text-center text-muted py-4">
                                                <i class="bi bi-info-circle me-2"></i>Belum ada aktivitas
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="main-card">
                    <div class="card-header">
                        <i class="bi bi-info-circle me-2"></i>Informasi
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <h6 class="fw-semibold text-success mb-3">
                                <i class="bi bi-clock me-2"></i>Jam Perpustakaan
                            </h6>
                            <p class="small mb-1">Sabtu - Kamis: 07.00-13.00 WIB</p>
                            <p class="small text-danger mb-0">Jumat: Tutup</p>
                        </div>
                        
                        <div class="mb-4">
                            <h6 class="fw-semibold text-success mb-3">
                                <i class="bi bi-book me-2"></i>Aturan Peminjaman
                            </h6>
                            <p class="small mb-1">• Maksimal 3 buku</p>
                            <p class="small mb-1">• Durasi: 7 hari</p>
                            <p class="small mb-0">• Denda terlambat: Rp.1000/hari</p>
                        </div>
                        
                        <a href="semua-buku.php" class="btn btn-success w-100 py-3 fw-bold">
                            <i class="bi bi-search me-2"></i>Cari Buku
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="dashboard-footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <img src="logo_mts.png" height="35" alt="Logo" class="me-3">
                        <div>
                            <p class="mb-0 fw-bold text-success">MTs Ishthifaiyah Nahdliyah</p>
                            <p class="small text-muted mb-0">Dashboard Siswa - Perpustakaan Digital</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="small text-muted mb-0">
                        <i class="bi bi-calendar me-1"></i><?php echo date('d F Y'); ?>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Hover effects for cards
        document.querySelectorAll('.stat-card, .quick-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
        
        // Mobile navigation adjustment
        if (window.innerWidth < 768) {
            const navContainer = document.querySelector('.dashboard-nav .container');
            if (navContainer) {
                navContainer.style.overflowX = 'auto';
                navContainer.style.whiteSpace = 'nowrap';
            }
        }
        
        // Auto update date in footer
        function updateDate() {
            const now = new Date();
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            const dateStr = now.toLocaleDateString('id-ID', options);
            
            const dateElement = document.querySelector('.dashboard-footer .text-muted');
            if (dateElement) {
                dateElement.innerHTML = `<i class="bi bi-calendar me-1"></i>${dateStr}`;
            }
        }
        
        // Update date every hour
        setInterval(updateDate, 3600000);
    </script>
</body>
</html>