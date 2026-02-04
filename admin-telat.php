<?php
// admin-telat.php
session_start();
include 'database-init.php';

// Cek admin login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: admin-login.php');
    exit;
}

// Update status terlambat otomatis
$update_sql = "UPDATE peminjaman SET status_peminjaman = 'terlambat' 
               WHERE status_peminjaman = 'dipinjam' 
               AND DATE_ADD(tanggal_pinjam, INTERVAL 7 DAY) < CURDATE()";
$conn->query($update_sql);

// Ambil data siswa yang telat
$sql = "SELECT 
        u.id as user_id,
        u.nama_lengkap,
        u.kelas,
        COUNT(p.id) as jumlah_buku_telat,
        MAX(DATEDIFF(CURDATE(), DATE_ADD(p.tanggal_pinjam, INTERVAL 7 DAY))) as hari_terlambat_terbanyak,
        SUM(DATEDIFF(CURDATE(), DATE_ADD(p.tanggal_pinjam, INTERVAL 7 DAY)) * 1000) as total_denda,
        GROUP_CONCAT(b.judul SEPARATOR ', ') as buku_telat
        FROM peminjaman p
        JOIN users u ON p.user_id = u.id
        JOIN buku b ON p.buku_id = b.id
        WHERE p.status_peminjaman = 'terlambat'
        GROUP BY u.id, u.nama_lengkap, u.kelas
        ORDER BY hari_terlambat_terbanyak DESC";
$result = $conn->query($sql);
$siswa_telat = $result->fetch_all(MYSQLI_ASSOC);

// Ambil detail per buku yang telat
$detail_sql = "SELECT 
               u.nama_lengkap, u.kelas,
               b.judul, b.penulis,
               p.tanggal_pinjam,
               DATE_ADD(p.tanggal_pinjam, INTERVAL 7 DAY) as batas_kembali,
               DATEDIFF(CURDATE(), DATE_ADD(p.tanggal_pinjam, INTERVAL 7 DAY)) as hari_telat,
               (DATEDIFF(CURDATE(), DATE_ADD(p.tanggal_pinjam, INTERVAL 7 DAY)) * 1000) as denda_hitung
               FROM peminjaman p
               JOIN users u ON p.user_id = u.id
               JOIN buku b ON p.buku_id = b.id
               WHERE p.status_peminjaman = 'terlambat'
               ORDER BY hari_telat DESC";
$detail_result = $conn->query($detail_sql);
$detail_telat = $detail_result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keterlambatan - Admin Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .header-telat {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 25px 0;
            margin-bottom: 30px;
        }
        .card-telat {
            border-radius: 10px;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            border-left: 5px solid #dc3545;
        }
        .badge-telat {
            background: #dc3545;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
        .hari-telat {
            font-size: 2rem;
            font-weight: bold;
            color: #dc3545;
        }
        .table-telat tbody tr:hover {
            background-color: rgba(220, 53, 69, 0.05);
        }
        .btn-cetak {
            background: #28a745;
            color: white;
            border: none;
        }
        .btn-cetak:hover {
            background: #218838;
        }
        .alert-summary {
            border-left: 5px solid #ffc107;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header-telat">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <img src="logo_mts.png" height="50" alt="Logo" class="me-3">
                        <div>
                            <h3 class="fw-bold mb-1">
                                <i class="bi bi-exclamation-triangle me-2"></i>Laporan Keterlambatan
                            </h3>
                            <p class="mb-0 opacity-90">Perpustakaan Digital MTs IN</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="admin-status.php" class="btn btn-light me-2">
                        <i class="bi bi-arrow-left me-1"></i>Dashboard
                    </a>
                    <button onclick="window.print()" class="btn btn-cetak">
                        <i class="bi bi-printer me-1"></i>Cetak Laporan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Summary Card -->
        <div class="card card-telat">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 mb-3">
                        <div class="p-3">
                            <div class="hari-telat"><?php echo count($siswa_telat); ?></div>
                            <div class="text-muted">Siswa Telat</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="p-3">
                            <div class="hari-telat"><?php echo count($detail_telat); ?></div>
                            <div class="text-muted">Total Buku Telat</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="p-3">
                            <?php
                            $total_denda = array_sum(array_column($detail_telat, 'denda_hitung'));
                            ?>
                            <div class="hari-telat">Rp <?php echo number_format($total_denda, 0, ',', '.'); ?></div>
                            <div class="text-muted">Total Denda</div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="p-3">
                            <div class="hari-telat">
                                <?php 
                                $max_telat = empty($detail_telat) ? 0 : max(array_column($detail_telat, 'hari_telat'));
                                echo $max_telat;
                                ?>
                            </div>
                            <div class="text-muted">Hari Telat Terbanyak</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Siswa yang Telat -->
        <div class="card card-telat mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-people me-2 text-danger"></i>Daftar Siswa Keterlambatan
                    <span class="badge-telat ms-2"><?php echo count($siswa_telat); ?> siswa</span>
                </h5>
            </div>
            <div class="card-body">
                <?php if(count($siswa_telat) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover table-telat">
                        <thead>
                            <tr class="table-danger">
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Jumlah Buku Telat</th>
                                <th>Hari Telat Terbanyak</th>
                                <th>Total Denda</th>
                                <th>Buku yang Telat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($siswa_telat as $siswa): ?>
                            <tr>
                                <td class="fw-bold"><?php echo htmlspecialchars($siswa['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($siswa['kelas']); ?></td>
                                <td>
                                    <span class="badge bg-danger rounded-pill px-3">
                                        <?php echo $siswa['jumlah_buku_telat']; ?> buku
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-bold text-danger">
                                        <?php echo $siswa['hari_terlambat_terbanyak']; ?> hari
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-bold text-danger">
                                        Rp <?php echo number_format($siswa['total_denda'], 0, ',', '.'); ?>
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted"><?php echo htmlspecialchars($siswa['buku_telat']); ?></small>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                            onclick="alert('Hubungi siswa ini untuk mengingatkan pengembalian buku')">
                                        <i class="bi bi-telephone me-1"></i>Hubungi
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div class="text-center py-5">
                    <i class="bi bi-check-circle text-success" style="font-size: 4rem;"></i>
                    <h5 class="mt-3 text-success">Tidak ada siswa yang telat</h5>
                    <p class="text-muted">Semua siswa tepat waktu mengembalikan buku</p>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Detail Per Buku yang Telat -->
        <div class="card card-telat">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-book me-2 text-danger"></i>Detail Buku Keterlambatan
                    <span class="badge-telat ms-2"><?php echo count($detail_telat); ?> buku</span>
                </h5>
            </div>
            <div class="card-body">
                <?php if(count($detail_telat) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr class="table-danger">
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Judul Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Batas Kembali</th>
                                <th>Telat</th>
                                <th>Denda</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($detail_telat as $buku): 
                                $warna_telat = '';
                                if ($buku['hari_telat'] >= 10) $warna_telat = 'danger';
                                elseif ($buku['hari_telat'] >= 5) $warna_telat = 'warning';
                                else $warna_telat = 'info';
                            ?>
                            <tr>
                                <td class="fw-semibold"><?php echo htmlspecialchars($buku['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($buku['kelas']); ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($buku['judul']); ?></strong><br>
                                    <small class="text-muted"><?php echo htmlspecialchars($buku['penulis']); ?></small>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($buku['tanggal_pinjam'])); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($buku['batas_kembali'])); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $warna_telat; ?>">
                                        <?php echo $buku['hari_telat']; ?> hari
                                    </span>
                                </td>
                                <td>
                                    <span class="fw-bold text-danger">
                                        Rp <?php echo number_format($buku['denda_hitung'], 0, ',', '.'); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-danger">TERLAMBAT</span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Catatan untuk Admin -->
                <div class="alert alert-warning alert-summary mt-4">
                    <h6><i class="bi bi-info-circle me-2"></i>Catatan untuk Admin:</h6>
                    <ul class="mb-0">
                        <li>Denda dihitung Rp 1,000 per hari keterlambatan</li>
                        <li>Status 'TERLAMBAT' akan otomatis berubah saat buku dikembalikan</li>
                        <li>Hubungi wali kelas jika siswa telat lebih dari 7 hari</li>
                        <li>Cetak laporan untuk arsip perpustakaan</li>
                    </ul>
                </div>
                
                <?php else: ?>
                <div class="text-center py-4">
                    <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                    <p class="mt-3 text-muted">Tidak ada buku yang terlambat</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Footer Info -->
        <div class="text-center mt-4 mb-5">
            <p class="text-muted small">
                <i class="bi bi-clock-history me-1"></i>
                Laporan diperbarui otomatis setiap hari
                | Tanggal: <?php echo date('d F Y'); ?>
                | Jam: <?php echo date('H:i'); ?>
            </p>
            <a href="admin-status.php" class="btn btn-outline-secondary">
                <i class="bi bi-house me-1"></i>Kembali ke Dashboard Admin
            </a>
        </div>
    </div>

    <!-- Modal Cetak Laporan -->
    <div class="modal fade" id="modalCetak" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="bi bi-printer me-2"></i>Cetak Laporan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Pilih format laporan yang akan dicetak:</p>
                    <div class="d-grid gap-2">
                        <a href="cetak-telat.php?format=pdf" target="_blank" class="btn btn-danger">
                            <i class="bi bi-file-pdf me-2"></i>PDF Format
                        </a>
                        <a href="cetak-telat.php?format=excel" class="btn btn-success">
                            <i class="bi bi-file-excel me-2"></i>Excel Format
                        </a>
                        <button onclick="window.print()" class="btn btn-primary">
                            <i class="bi bi-printer me-2"></i>Print Langsung
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Auto refresh setiap 5 menit
    setTimeout(function() {
        window.location.reload();
    }, 300000); // 5 menit
    
    // Highlight baris telat parah
    document.querySelectorAll('tbody tr').forEach(row => {
        const hariTelat = row.querySelector('.badge.bg-danger');
        if (hariTelat && parseInt(hariTelat.textContent) >= 10) {
            row.classList.add('table-danger');
            row.style.fontWeight = 'bold';
        }
    });
    
    // Sound alert untuk telat parah
    function checkSevereLate() {
        const severeRows = document.querySelectorAll('.badge.bg-danger');
        severeRows.forEach(badge => {
            if (parseInt(badge.textContent) >= 7) {
                // Play beep sound
                const audio = new Audio('data:audio/wav;base64,UklGRigAAABXQVZFZm10IBIAAAABAAEARKwAAIhYAQACABAAZGF0YQQAAAAAAA==');
                audio.volume = 0.3;
                audio.play();
            }
        });
    }
    
    // Jalankan setelah page load
    window.addEventListener('load', checkSevereLate);
    
    // Print styling
    const originalTitle = document.title;
    window.addEventListener('beforeprint', function() {
        document.title = 'Laporan Keterlambatan - ' + new Date().toLocaleDateString('id-ID');
    });
    window.addEventListener('afterprint', function() {
        document.title = originalTitle;
    });
    </script>
</body>
</html>