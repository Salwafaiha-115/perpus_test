<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin - Atur Status Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Additional styles for admin panel */
        .admin-container {
            padding-top: 20px;
            padding-bottom: 20px;
        }
        
        .update-all-btn {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
            border: none;
            font-weight: 600;
        }
        
        .update-all-btn:hover {
            background: linear-gradient(45deg, #ee5a24, #d64500);
            transform: translateY(-2px);
        }
        
        @media (max-width: 768px) {
            .admin-container {
                padding-top: 10px;
                padding-bottom: 10px;
            }
            
            .admin-card {
                margin: 0 5px;
            }
            
            .form-control, .form-select {
                font-size: 14px;
            }
            
            .table th, .table td {
                padding: 8px 5px;
                font-size: 0.85rem;
            }
        }
        
        @media (max-width: 576px) {
            .admin-card .card-header {
                padding: 15px;
            }
            
            .admin-card .card-header h4 {
                font-size: 1.1rem;
            }
            
            .admin-card .card-header small {
                font-size: 0.7rem;
            }
            
            .btn-sm {
                padding: 3px 8px;
                font-size: 0.75rem;
            }
            
            .table-responsive {
                font-size: 0.8rem;
            }
            
            .status-badge {
                font-size: 0.7rem;
                padding: 3px 6px;
            }
            
            .form-label {
                font-size: 0.9rem;
                margin-bottom: 3px;
            }
        }
    </style>
</head>
<body class="admin-container">
    <?php
    // ===== CEK LOGIN ADMIN =====
    require_once 'auth-check.php';
    checkAdminLogin();
    require_once 'config.php';
    // ===== END CEK LOGIN =====

    // Ambil semua buku untuk dropdown - URUTKAN BERDASARKAN ID
    $query_buku = "SELECT id, judul FROM buku ORDER BY id";
    $result_buku = $conn->query($query_buku);

    $buku_list = [];
    while ($row = $result_buku->fetch_assoc()) {
        $buku_list[] = $row;
    }

    // Ambil statistik buku
    $query_stats = "SELECT 
        COUNT(*) as total_buku,
        SUM(CASE WHEN status = 'tersedia' THEN 1 ELSE 0 END) as tersedia,
        SUM(CASE WHEN status = 'dipinjam' THEN 1 ELSE 0 END) as dipinjam,
        SUM(stok) as total_stok
        FROM buku";
    $result_stats = $conn->query($query_stats);
    $stats = $result_stats->fetch_assoc();

    // Ambil semua buku untuk ditampilkan di tabel - URUTKAN BERDASARKAN ID
    $query_all = "SELECT id, judul, kategori, status, stok FROM buku ORDER BY id";
    $result_all = $conn->query($query_all);

    // Info login
    $loginTime = isset($_SESSION['login_time']) ? date('d/m/Y H:i', $_SESSION['login_time']) : 'N/A';
    ?>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card admin-card mb-4">
                    <div class="card-header bg-success text-white d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                        <div class="mb-2 mb-md-0">
                            <h4 class="mb-1 mb-md-0"><i class="bi bi-gear me-2"></i>Admin Panel - Status Buku</h4>
                            <small class="opacity-75">
                                <i class="bi bi-clock-history me-1"></i>Login: <?php echo $loginTime; ?>
                            </small>
                        </div>
                        <!-- UBAH MENJADI: -->
                        <div class="d-flex flex-wrap gap-2 mt-2 mt-md-0">
                            <!-- TOMBOL LAPORAN KETERLAMBATAN - TAMBAHKAN DI SINI -->
                                <a href="admin-telat.php" class="btn btn-sm btn-danger">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Laporan Telat
                                </a>
    
                            <!-- LOGOUT BUTTON SAJA -->
                                <a href="logout.php" class="btn btn-sm btn-light">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                                </a>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <p class="text-muted mb-4">Atur status peminjaman buku perpustakaan</p>
                        
                        <?php
                        // Tampilkan pesan sukses jika ada
                        if (isset($_GET['success'])) {
                            $message = isset($_GET['message']) && $_GET['message'] == 'all' 
                                ? 'SEMUA buku berhasil diperbarui!' 
                                : 'Status berhasil diperbarui!';
                            
                            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle me-2"></i>' . $message . '
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>';
                        }
                        ?>
                        
                        <!-- STATISTIK BUKU - SIMPLE VERSION -->
                        <div class="row mb-4">
                            <div class="col-md-3 col-6 mb-3">
                                <div class="card border-0 bg-light">
                                    <div class="card-body text-center">
                                        <h3 class="text-success fw-bold"><?php echo $stats['total_buku']; ?></h3>
                                        <p class="text-muted small mb-0">Total Buku</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <div class="card border-0 bg-light">
                                    <div class="card-body text-center">
                                        <h3 class="text-success fw-bold"><?php echo $stats['tersedia']; ?></h3>
                                        <p class="text-muted small mb-0">Tersedia</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <div class="card border-0 bg-light">
                                    <div class="card-body text-center">
                                        <h3 class="text-danger fw-bold"><?php echo $stats['dipinjam']; ?></h3>
                                        <p class="text-muted small mb-0">Dipinjam</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <div class="card border-0 bg-light">
                                    <div class="card-body text-center">
                                        <h3 class="text-primary fw-bold"><?php echo $stats['total_stok']; ?></h3>
                                        <p class="text-muted small mb-0">Total Stok</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- FORM UPDATE SATU BUKU -->
                        <div class="card mb-5 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Update Status Buku (Per Buku)</h5>
                            </div>
                            <div class="card-body">
                                <form method="post" action="update-status.php" class="p-3 bg-white rounded">
                                    <div class="row g-2 g-md-3">
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-semibold">Pilih Buku</label>
                                            <select class="form-select form-select-sm" name="buku_id" id="bukuSelect" required>
                                                <option value="">Pilih buku</option>
                                                <?php foreach ($buku_list as $buku): ?>
                                                <option value="<?php echo $buku['id']; ?>">
                                                    ID <?php echo $buku['id']; ?>: <?php echo htmlspecialchars(mb_substr($buku['judul'], 0, 40) . (strlen($buku['judul']) > 40 ? '...' : '')); ?>
                                                </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-semibold">Status</label>
                                            <select class="form-select form-select-sm" name="status" required>
                                                <option value="tersedia">✅ Tersedia</option>
                                                <option value="dipinjam">⏳ Dipinjam</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-semibold">Jumlah Stok</label>
                                            <input type="number" class="form-control form-control-sm" name="stok" min="0" value="5" required>
                                        </div>
                                        
                                        <div class="col-12 col-md-6 d-flex align-items-end">
                                            <button type="submit" class="btn btn-success w-100 btn-sm">
                                                <i class="bi bi-save me-2"></i>Simpan Perubahan
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <!-- FORM UPDATE SEMUA BUKU SEKALIGUS -->
                        <div class="card mb-5 border-0 shadow-sm">
                            <div class="card-header bg-warning">
                                <h5 class="mb-0"><i class="bi bi-collection me-2"></i>Update Semua Buku Sekaligus</h5>
                            </div>
                            <div class="card-body">
                                <form method="post" action="update-all-books.php" class="p-3 bg-white rounded" onsubmit="return confirm('Yakin ingin mengubah status SEMUA buku?')">
                                    <div class="row g-2 g-md-3">
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-semibold">Update Status Semua Buku Menjadi:</label>
                                            <select class="form-select form-select-sm" name="status_all" required>
                                                <option value="">Pilih status untuk semua buku</option>
                                                <option value="tersedia">✅ Tersedia Semua</option>
                                                <option value="dipinjam">⏳ Dipinjam Semua</option>
                                            </select>
                                        </div>
                                        
                                        <div class="col-12 col-md-6">
                                            <label class="form-label fw-semibold">Stok untuk Semua Buku (jika Tersedia):</label>
                                            <input type="number" class="form-control form-control-sm" name="stok_all" min="0" value="5" required>
                                        </div>
                                        
                                        <div class="col-12">
                                            <div class="alert alert-warning">
                                                <i class="bi bi-exclamation-triangle me-2"></i>
                                                <strong>Peringatan!</strong> Ini akan mengubah status <strong>SEMUA <?php echo $stats['total_buku']; ?> BUKU</strong> sekaligus. Pastikan ini benar yang Anda inginkan.
                                            </div>
                                        </div>
                                        
                                        <div class="col-12 d-flex align-items-end">
                                            <button type="submit" class="btn update-all-btn text-white w-100 btn-sm">
                                                <i class="bi bi-arrow-repeat me-2"></i>Update Semua Buku Sekaligus
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        
                        <!-- DAFTAR STATUS BUKU -->
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Daftar Status Buku</h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-nowrap">ID</th>
                                                <th class="text-nowrap">Kategori</th>
                                                <th>Judul Buku</th>
                                                <th class="text-nowrap">Status</th>
                                                <th class="text-nowrap">Stok</th>
                                                <th class="text-nowrap">Terakhir Update</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($row = $result_all->fetch_assoc()): ?>
                                            <tr>
                                                <td class="fw-bold"><?php echo $row['id']; ?></td>
                                                <td>
                                                    <span class="badge bg-info"><?php echo htmlspecialchars(mb_substr($row['kategori'], 0, 15) . (strlen($row['kategori']) > 15 ? '...' : '')); ?></span>
                                                </td>
                                                <td class="text-truncate" style="max-width: 200px;" title="<?php echo htmlspecialchars($row['judul']); ?>">
                                                    <?php echo htmlspecialchars(mb_substr($row['judul'], 0, 30) . (strlen($row['judul']) > 30 ? '...' : '')); ?>
                                                </td>
                                                <td>
                                                    <?php if($row['status'] == 'tersedia'): ?>
                                                    <span class="badge bg-success status-badge">
                                                        <i class="bi bi-check-circle me-1"></i>Tersedia
                                                    </span>
                                                    <?php else: ?>
                                                    <span class="badge bg-danger status-badge">
                                                        <i class="bi bi-clock-history me-1"></i>Dipinjam
                                                    </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="fw-semibold"><?php echo $row['stok']; ?> eks</td>
                                                <td class="text-muted small">
                                                    <?php echo date('d/m/Y H:i'); ?>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mt-4 text-center">
                            <a href="index.php" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Responsive table adjustment
    document.addEventListener('DOMContentLoaded', function() {
        function adjustTableForMobile() {
            const table = document.querySelector('.table');
            const isMobile = window.innerWidth < 768;
            
            if (table && isMobile) {
                // Add mobile class for smaller text
                table.classList.add('table-sm');
            }
        }
        
        // Adjust on load
        adjustTableForMobile();
        
        // Adjust on resize
        window.addEventListener('resize', adjustTableForMobile);
        
        // Auto-select first option in dropdown
        const bukuSelect = document.getElementById('bukuSelect');
        if (bukuSelect && bukuSelect.options.length > 1) {
            // Optional: uncomment to auto-select first book
            // bukuSelect.selectedIndex = 1;
        }
    });
    </script>
</body>
</html>