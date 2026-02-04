<?php
// user-peminjaman.php - VERSI FINAL TANPA DENDA DATABASE
session_start();

// Cek login
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: user-login.php');
    exit;
}

include 'config.php'; // PASTIKAN INI config.php BUKAN database-init.php

$user_id = $_SESSION['user_id'];
$nama_lengkap = $_SESSION['nama_lengkap'];

// Ambil semua peminjaman user - TANPA DENDA
$stmt = $conn->prepare("SELECT p.*, b.judul, b.penulis, b.penerbit 
                       FROM peminjaman p 
                       JOIN buku b ON p.buku_id = b.id 
                       WHERE p.user_id = ? 
                       ORDER BY p.tanggal_pinjam DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$peminjaman = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku - Perpustakaan Digital MTs IN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .header-peminjaman {
            background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 100%);
            color: white;
            padding: 25px 0;
            box-shadow: 0 4px 12px rgba(30, 100, 30, 0.15);
        }
        .card-peminjaman {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            overflow: hidden;
        }
        .badge-status {
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .badge-dipinjam {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .badge-dikembalikan {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .badge-terlambat {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .info-denda {
            background: #fff8e1;
            border-left: 4px solid #ffc107;
            padding: 10px 15px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }
        .table thead th {
            background-color: #f8f9fa;
            border-bottom: 2px solid #2e7d32;
            color: #2e7d32;
            font-weight: 600;
            padding: 12px 15px;
        }
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        .table td {
            padding: 12px 15px;
            vertical-align: middle;
        }
        .btn-pinjam {
            background: #2e7d32;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-pinjam:hover {
            background: #1b5e20;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.2);
        }
        .btn-outline-pinjam {
            border: 2px solid #2e7d32;
            color: #2e7d32;
            background: transparent;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-outline-pinjam:hover {
            background: #2e7d32;
            color: white;
        }
        .empty-state {
            padding: 50px 20px;
            text-align: center;
        }
        .empty-icon {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 20px;
        }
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
        .info-waktu {
            font-size: 0.9rem;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-peminjaman">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12">
                    <div class="logo-container">
                        <img src="logo_mts.png" height="60" alt="Logo MTs IN" class="rounded">
                        <div class="logo-text">
                            <h4 class="fw-bold mb-1">Riwayat Peminjaman Buku</h4>
                            <p class="mb-0">Perpustakaan Digital MTs IN</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-4">
        <!-- Informasi Aturan (TANPA DENDA DATABASE) -->
        <div class="info-denda">
            <div class="d-flex align-items-center">
                <i class="bi bi-info-circle-fill text-warning me-3 fs-5"></i>
                <div>
                    <strong>Informasi Aturan Peminjaman:</strong> 
                    • Durasi: <span class="fw-bold">7 hari</span> | 
                    • Maksimal: <span class="fw-bold">3 buku</span> |
                    • Denda keterlambatan: <span class="fw-bold text-danger">Rp 1.000/hari</span>
                    <br><small class="text-muted">*Denda hanya sebagai informasi, tidak dicatat dalam sistem database.</small>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm card-peminjaman">
            <div class="card-header bg-white border-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-success">
                        <i class="bi bi-clock-history me-2"></i>Riwayat Peminjaman Anda
                    </h5>
                    <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                        <i class="bi bi-book me-1"></i> <?php echo $peminjaman->num_rows; ?> Peminjaman
                    </span>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if($peminjaman->num_rows > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 30%">Judul Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Batas Kembali</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                                <th>Info Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $peminjaman->fetch_assoc()): 
                                // Hitung tanggal
                                $tanggal_pinjam = new DateTime($row['tanggal_pinjam']);
                                $batas_kembali = clone $tanggal_pinjam;
                                $batas_kembali->modify('+7 days');
                                $hari_ini = new DateTime();
                                
                                // Tentukan info waktu berdasarkan status
                                $info_waktu = '';
                                $info_class = '';
                                
                                if ($row['status_peminjaman'] == 'dipinjam') {
                                    if ($hari_ini > $batas_kembali) {
                                        $terlambat_hari = $hari_ini->diff($batas_kembali)->days;
                                        $info_waktu = '⚠️ Terlambat ' . $terlambat_hari . ' hari';
                                        $info_class = 'text-danger';
                                    } elseif ($batas_kembali->diff($hari_ini)->days <= 2) {
                                        $sisa_hari = $batas_kembali->diff($hari_ini)->days;
                                        $info_waktu = '⏰ ' . $sisa_hari . ' hari lagi';
                                        $info_class = 'text-warning';
                                    } else {
                                        $sisa_hari = $batas_kembali->diff($hari_ini)->days;
                                        $info_waktu = '✅ ' . $sisa_hari . ' hari tersisa';
                                        $info_class = 'text-success';
                                    }
                                } elseif ($row['status_peminjaman'] == 'terlambat') {
                                    $info_waktu = '⛔ Terlambat (Selesai)';
                                    $info_class = 'text-danger';
                                } elseif ($row['status_peminjaman'] == 'dikembalikan') {
                                    $tanggal_kembali = new DateTime($row['tanggal_kembali']);
                                    if ($tanggal_kembali > $batas_kembali) {
                                        $info_waktu = '⛔ Terlambat dikembalikan';
                                        $info_class = 'text-danger';
                                    } else {
                                        $info_waktu = '✅ Tepat waktu';
                                        $info_class = 'text-success';
                                    }
                                }
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-start">
                                        <div class="me-3">
                                            <i class="bi bi-book text-success fs-5"></i>
                                        </div>
                                        <div>
                                            <strong class="d-block mb-1"><?php echo htmlspecialchars($row['judul']); ?></strong>
                                            <small class="text-muted d-block">
                                                <i class="bi bi-person me-1"></i><?php echo htmlspecialchars($row['penulis']); ?>
                                            </small>
                                            <?php if(!empty($row['penerbit'])): ?>
                                            <small class="text-muted d-block">
                                                <i class="bi bi-building me-1"></i><?php echo htmlspecialchars($row['penerbit']); ?>
                                            </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php echo date('d/m/Y', strtotime($row['tanggal_pinjam'])); ?>
                                </td>
                                <td>
                                    <?php echo $batas_kembali->format('d/m/Y'); ?>
                                </td>
                                <td>
                                    <?php if($row['tanggal_kembali']): ?>
                                        <span class="text-success">
                                            <?php echo date('d/m/Y', strtotime($row['tanggal_kembali'])); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">Belum dikembalikan</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php 
                                    $badge_class = '';
                                    $icon = '';
                                    switch($row['status_peminjaman']) {
                                        case 'dipinjam': 
                                            $badge_class = 'badge-dipinjam';
                                            $icon = 'bi-hourglass-split';
                                            break;
                                        case 'dikembalikan': 
                                            $badge_class = 'badge-dikembalikan';
                                            $icon = 'bi-check-circle';
                                            break;
                                        case 'terlambat': 
                                            $badge_class = 'badge-terlambat';
                                            $icon = 'bi-exclamation-triangle';
                                            break;
                                    }
                                    ?>
                                    <span class="badge badge-status <?php echo $badge_class; ?>">
                                        <i class="bi <?php echo $icon; ?> me-1"></i>
                                        <?php echo ucfirst($row['status_peminjaman']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="info-waktu fw-semibold <?php echo $info_class; ?>">
                                        <?php echo $info_waktu; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-book"></i>
                    </div>
                    <h5 class="text-muted mb-3">Belum ada riwayat peminjaman</h5>
                    <p class="text-muted mb-4">Mulai jelajahi koleksi buku kami dan pinjam buku pertama Anda</p>
                    <a href="semua-buku.php" class="btn btn-pinjam">
                        <i class="bi bi-search me-2"></i>Cari Buku untuk Dipinjam
                    </a>
                </div>
                <?php endif; ?>
            </div>
            
            <?php if($peminjaman->num_rows > 0): ?>
            <div class="card-footer bg-white border-0 pt-3">
                <div class="alert alert-success mb-0">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-lightbulb me-3 fs-4"></i>
                        <div>
                            <strong>Tips Pengembalian Buku:</strong> 
                            • Kembalikan buku sebelum <span class="fw-bold">7 hari</span> dari tanggal pinjam<br>
                            • Cek selalu <span class="fw-bold">"Info Waktu"</span> untuk mengetahui sisa waktu<br>
                            • Status akan otomatis berubah jika terlambat mengembalikan
                        </div>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="semua-buku.php" class="btn btn-pinjam me-2">
                <i class="bi bi-plus-circle me-2"></i>Pinjam Buku Baru
            </a>
            <a href="user-dashboard.php" class="btn btn-outline-pinjam">
                <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach((row, index) => {
                setTimeout(() => {
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-20px)';
                    row.style.transition = 'all 0.5s ease';
                    
                    setTimeout(() => {
                        row.style.opacity = '1';
                        row.style.transform = 'translateX(0)';
                    }, 100);
                }, index * 100);
            });
        });
    </script>
</body>
</html>