<?php
session_start();
include 'config.php';

// Cek jika user login
$user_logged_in = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
$user_id = $_SESSION['user_id'] ?? 0;

// Cek jika ada pencarian
$search_keyword = isset($_GET['cari']) ? trim($_GET['cari']) : '';
$search_active = !empty($search_keyword);

// Proses peminjaman jika ada POST
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['pinjam_buku'])) {
    if (!$user_logged_in) {
        $error_pinjam = "Silakan login terlebih dahulu untuk meminjam buku.";
    } else {
        $buku_id = intval($_POST['buku_id']);
        $buku_judul = $_POST['buku_judul'];
        
        // Cek apakah user sudah meminjam buku ini
        $cek_pinjam = $conn->prepare("SELECT id FROM peminjaman WHERE user_id = ? AND buku_id = ? AND status_peminjaman = 'dipinjam'");
        $cek_pinjam->bind_param("ii", $user_id, $buku_id);
        $cek_pinjam->execute();
        $cek_result = $cek_pinjam->get_result();
        
        if ($cek_result->num_rows > 0) {
            $error_pinjam = "Anda sudah meminjam buku ini sebelumnya.";
        } else {
            // Cek stok buku
            $stmt = $conn->prepare("SELECT stok, status FROM buku WHERE id = ?");
            $stmt->bind_param("i", $buku_id);
            $stmt->execute();
            $buku = $stmt->get_result()->fetch_assoc();
            
            if ($buku && $buku['stok'] > 0 && $buku['status'] == 'tersedia') {
                // Kurangi stok
                $update_stmt = $conn->prepare("UPDATE buku SET stok = stok - 1 WHERE id = ?");
                $update_stmt->bind_param("i", $buku_id);
                $update_stmt->execute();
                
                // Jika stok habis, ubah status
                if ($buku['stok'] - 1 == 0) {
                    $conn->query("UPDATE buku SET status = 'dipinjam' WHERE id = $buku_id");
                }
                
                // Tambah peminjaman
                $insert_stmt = $conn->prepare("INSERT INTO peminjaman (user_id, buku_id, tanggal_pinjam) VALUES (?, ?, CURDATE())");
                $insert_stmt->bind_param("ii", $user_id, $buku_id);
                $insert_stmt->execute();
                
                // Log activity
                $log_stmt = $conn->prepare("INSERT INTO user_activity (user_id, aktivitas) VALUES (?, ?)");
                $aktivitas = "Meminjam buku: " . $buku_judul;
                $log_stmt->bind_param("is", $user_id, $aktivitas);
                $log_stmt->execute();
                
                $success_pinjam = "Buku '{$buku_judul}' berhasil dipinjam!";
            } else {
                $error_pinjam = "Buku tidak tersedia untuk dipinjam.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Koleksi - MTs Ishthifaiyah Nahdliyah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .pinjam-btn {
            transition: all 0.3s ease;
            font-size: 0.85rem;
            padding: 6px 15px;
        }
        .pinjam-btn:hover {
            transform: scale(1.05);
        }
        .book-card-hover {
            transition: all 0.3s ease;
        }
        .book-card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(46, 125, 50, 0.15) !important;
            border-color: #2e7d32 !important;
        }
        .login-to-pinjam {
            background: linear-gradient(135deg, #ffd700 0%, #ffa500 100%);
            color: #333;
            font-weight: 600;
        }
        .login-to-pinjam:hover {
            background: linear-gradient(135deg, #ffa500 0%, #ff8c00 100%);
            color: #333;
        }
        .stok-tersedia {
            color: #2e7d32;
            font-weight: 600;
        }
        .stok-habis {
            color: #dc3545;
            font-weight: 600;
        }
        .modal-pinjam .modal-header {
            background: linear-gradient(135deg, #2e7d32 0%, #1b5e20 100%);
            color: white;
        }
        .alert-fixed {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 1050;
            max-width: 400px;
            animation: slideIn 0.5s ease;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="logo_mts.png" height="50" alt="Logo_mts">
                <span class="ms-2 fw-bold text-success" style="font-size: 1.1rem;">MTs Ishthifaiyah Nahdliyah</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link active text-success border-bottom border-success border-2" href="#">Semua Buku</a></li>
                    
                    <!-- USER LOGIN/DASHBOARD LINK -->
                    <?php if($user_logged_in): ?>
                        <li class="nav-item">
                            <a class="nav-link text-primary fw-bold" href="user-dashboard.php">
                                <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? 'User'); ?>
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link text-primary fw-bold" href="user-login.php">
                                <i class="bi bi-person me-1"></i>Login Siswa
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- ADMIN LINK -->
                    <li class="nav-item">
                        <a class="nav-link text-success fw-bold" href="admin-status.php">
                            <i class="bi bi-gear me-1"></i>Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Notifikasi Peminjaman -->
    <?php if(isset($success_pinjam)): ?>
    <div class="alert alert-success alert-dismissible fade show alert-fixed" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?php echo $success_pinjam; ?>
        <a href="user-dashboard.php" class="alert-link">Lihat di Dashboard</a>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <?php if(isset($error_pinjam)): ?>
    <div class="alert alert-danger alert-dismissible fade show alert-fixed" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <?php echo $error_pinjam; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <header class="bg-white py-5 border-bottom">
        <div class="container text-center">
            <h2 class="section-title fw-bold">Koleksi Lengkap Perpustakaan</h2>
            <?php if($search_active): ?>
                <p class="text-muted">Hasil pencarian untuk: <strong>"<?php echo htmlspecialchars($search_keyword); ?>"</strong></p>
                <a href="semua-buku.php" class="btn btn-sm btn-outline-success mt-2">
                    <i class="bi bi-x-circle me-1"></i>Hapus Pencarian
                </a>
            <?php else: ?>
                <p class="text-muted">Jelajahi berbagai materi pelajaran berdasarkan kategori</p>
                
                <!-- Search Bar -->
                <div class="row justify-content-center mt-4">
                    <div class="col-md-8 col-lg-6">
                        <form method="GET" action="semua-buku.php" class="mb-3">
                            <div class="input-group position-relative">
                                <input type="text" name="cari" class="form-control search-bar shadow" 
                                       value="<?php echo htmlspecialchars($search_keyword); ?>"
                                       placeholder="Cari judul buku, penulis, atau penerbit...">
                                <button type="submit" class="btn btn-success search-button shadow">
                                    <i class="bi bi-search"></i> Cari
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if(!$user_logged_in): ?>
                <div class="alert alert-warning mt-3" style="max-width: 600px; margin: 0 auto;">
                    <i class="bi bi-info-circle me-2"></i>
                    <strong>Info:</strong> Login untuk meminjam buku. 
                    <a href="user-login.php" class="alert-link">Klik di sini untuk login</a>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <section class="py-5">
        <div class="container">
            <?php
            // Query untuk kategori (dengan filter search jika ada)
            if ($search_active) {
                $sql = "SELECT DISTINCT kategori FROM buku 
                        WHERE (judul LIKE ? OR penulis LIKE ? OR penerbit LIKE ?) 
                        AND kategori IS NOT NULL AND kategori != '' 
                        ORDER BY kategori";
                $stmt = $conn->prepare($sql);
                $search_term = "%$search_keyword%";
                $stmt->bind_param("sss", $search_term, $search_term, $search_term);
                $stmt->execute();
                $result_kategori = $stmt->get_result();
            } else {
                $query_kategori = "SELECT DISTINCT kategori FROM buku WHERE kategori IS NOT NULL AND kategori != '' ORDER BY kategori";
                $result_kategori = $conn->query($query_kategori);
            }

            $kategori_list = [];
            while ($row = $result_kategori->fetch_assoc()) {
                $kategori_list[] = $row['kategori'];
            }

            // Mapping kategori untuk ikon
            $categories_mapping = [
                'Ilmu agama' => ['Nama' => 'Ilmu Agama', 'Ikon' => 'bi-moon-stars'],
                'IPS' => ['Nama' => 'IPS', 'Ikon' => 'bi-people'],
                'Bahasa' => ['Nama' => 'Bahasa', 'Ikon' => 'bi-translate'],
                'Kesenian dan olahraga' => ['Nama' => 'Seni & Olahraga', 'Ikon' => 'bi-trophy'],
                'Geografi, biografi dan sejarah' => ['Nama' => 'Sejarah & Biografi', 'Ikon' => 'bi-compass'],
                'Psikologi dan filsafat' => ['Nama' => 'Psikologi & Filsafat', 'Ikon' => 'bi-puzzle'],
                'Kesusasteraan' => ['Nama' => 'Kesusasteraan', 'Ikon' => 'bi-book-half']
            ];
            
            if (empty($kategori_list)): ?>
                <div class="alert alert-info text-center">
                    <i class="bi bi-info-circle me-2"></i>
                    <?php if($search_active): ?>
                        Tidak ditemukan buku dengan kata kunci "<?php echo htmlspecialchars($search_keyword); ?>"
                    <?php else: ?>
                        Tidak ada kategori buku yang tersedia
                    <?php endif; ?>
                </div>
            <?php else: ?>
            
            <ul class="nav nav-pills mb-5 justify-content-center gap-2" id="pills-tab" role="tablist">
                <?php 
                $first = true;
                foreach($kategori_list as $kategori): 
                    if(isset($categories_mapping[$kategori])) {
                        $data = $categories_mapping[$kategori];
                    } else {
                        $data = ['Nama' => $kategori, 'Ikon' => 'bi-book'];
                    }
                ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?php echo $first ? 'active' : ''; ?>" 
                            id="pills-<?php echo strtolower(str_replace(' ', '', $kategori)); ?>-tab" 
                            data-bs-toggle="pill" 
                            data-bs-target="#pills-<?php echo strtolower(str_replace(' ', '', $kategori)); ?>" 
                            type="button" role="tab">
                        <i class="bi <?php echo $data['Ikon']; ?> me-2"></i><?php echo $data['Nama']; ?>
                    </button>
                </li>
                <?php 
                $first = false;
                endforeach; 
                ?>
            </ul>

            <div class="tab-content" id="pills-tabContent">
                <?php 
                $first = true;
                foreach($kategori_list as $kategori): 
                    $kategori_id = strtolower(str_replace(' ', '', $kategori));
                ?>
                <div class="tab-pane fade <?php echo $first ? 'show active' : ''; ?>" id="pills-<?php echo $kategori_id; ?>" role="tabpanel">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold mb-0 text-success">
                            <i class="bi bi-collection me-2"></i><?php echo $kategori; ?>
                        </h4>
                        <?php 
                        // Hitung jumlah buku dalam kategori ini (dengan search jika ada)
                        if ($search_active) {
                            $count_sql = "SELECT COUNT(*) as total FROM buku WHERE kategori = ? 
                                         AND (judul LIKE ? OR penulis LIKE ? OR penerbit LIKE ?)";
                            $count_stmt = $conn->prepare($count_sql);
                            $search_term = "%$search_keyword%";
                            $count_stmt->bind_param("ssss", $kategori, $search_term, $search_term, $search_term);
                            $count_stmt->execute();
                            $count_result = $count_stmt->get_result();
                        } else {
                            $count_sql = "SELECT COUNT(*) as total FROM buku WHERE kategori = ?";
                            $count_stmt = $conn->prepare($count_sql);
                            $count_stmt->bind_param("s", $kategori);
                            $count_stmt->execute();
                            $count_result = $count_stmt->get_result();
                        }
                        $count_row = $count_result->fetch_assoc();
                        ?>
                        <span class="text-muted small"><?php echo $count_row['total']; ?> buku</span>
                    </div>

                    <div class="row row-cols-1 g-3">
                        <?php 
                        // Ambil buku berdasarkan kategori (dengan filter search jika ada)
                        if ($search_active) {
                            $query_buku = "SELECT * FROM buku WHERE kategori = ? 
                                           AND (judul LIKE ? OR penulis LIKE ? OR penerbit LIKE ?) 
                                           ORDER BY judul";
                            $stmt = $conn->prepare($query_buku);
                            $search_term = "%$search_keyword%";
                            $stmt->bind_param("ssss", $kategori, $search_term, $search_term, $search_term);
                        } else {
                            $query_buku = "SELECT * FROM buku WHERE kategori = ? ORDER BY judul";
                            $stmt = $conn->prepare($query_buku);
                            $stmt->bind_param("s", $kategori);
                        }
                        $stmt->execute();
                        $result_buku = $stmt->get_result();
                        
                        if ($result_buku->num_rows > 0):
                            while($buku = $result_buku->fetch_assoc()):
                                // Cek apakah user sudah meminjam buku ini
                                $sudah_dipinjam = false;
                                if ($user_logged_in) {
                                    $cek = $conn->prepare("SELECT id FROM peminjaman WHERE user_id = ? AND buku_id = ? AND status_peminjaman = 'dipinjam'");
                                    $cek->bind_param("ii", $user_id, $buku['id']);
                                    $cek->execute();
                                    $cek_result = $cek->get_result();
                                    $sudah_dipinjam = $cek_result->num_rows > 0;
                                }
                        ?>
                        <div class="col">
                            <div class="card card-book-list border-0 shadow-sm book-card-hover"
                                style="cursor: pointer;"
                                onclick="showBookDetail(
                                    <?php echo $buku['id']; ?>,
                                    '<?php echo addslashes($buku['judul']); ?>',
                                    '<?php echo addslashes($buku['penulis']); ?>',
                                    '<?php echo addslashes($buku['penerbit']); ?>',
                                    '<?php echo $buku['ISBN']; ?>',
                                    <?php echo $buku['stok']; ?>,
                                    '<?php echo $buku['status']; ?>',
                                    <?php echo $sudah_dipinjam ? 'true' : 'false'; ?>
                                )">
                                <div class="card-body d-flex align-items-center p-3">
                                    <div class="icon-box me-3 bg-white text-secondary shadow-sm">
                                        <i class="bi bi-journal-bookmark fs-4"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="book-title-list mb-1" style="font-size: 0.95rem;">
                                            <?php echo htmlspecialchars($buku['judul']); ?>
                                        </h6>
                                        <p class="small text-success mb-0">Penulis: <?php echo htmlspecialchars($buku['penulis']); ?></p>
                                        
                                        <!-- STATUS & TOMBOL PINJAM -->
                                        <div class="d-flex justify-content-between align-items-center mt-2">
                                            <div>
                                                <?php if($buku['status'] == 'tersedia' && $buku['stok'] > 0): ?>
                                                <span class="badge bg-success bg-opacity-10 text-success py-1 px-2 rounded" style="font-size: 0.75rem;">
                                                    <i class="bi bi-check-circle me-1"></i>Tersedia (<?php echo $buku['stok']; ?>)
                                                </span>
                                                <?php else: ?>
                                                <span class="badge bg-danger bg-opacity-10 text-danger py-1 px-2 rounded" style="font-size: 0.75rem;">
                                                    <i class="bi bi-clock-history me-1"></i>Dipinjam
                                                </span>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div>
                                                <?php if($buku['status'] == 'tersedia' && $buku['stok'] > 0): ?>
                                                    <?php if($user_logged_in): ?>
                                                        <?php if($sudah_dipinjam): ?>
                                                            <button class="btn btn-secondary btn-sm pinjam-btn" disabled>
                                                                <i class="bi bi-check-circle me-1"></i>Sudah Dipinjam
                                                            </button>
                                                        <?php else: ?>
                                                            <button class="btn btn-success btn-sm pinjam-btn" 
                                                                    onclick="event.stopPropagation(); preparePinjam(<?php echo $buku['id']; ?>, '<?php echo addslashes($buku['judul']); ?>')">
                                                                <i class="bi bi-book-plus me-1"></i>Pinjam
                                                            </button>
                                                        <?php endif; ?>
                                                    <?php else: ?>
                                                        <button class="btn login-to-pinjam btn-sm pinjam-btn" 
                                                                onclick="event.stopPropagation(); showLoginAlert()">
                                                            <i class="bi bi-person-plus me-1"></i>Login untuk Pinjam
                                                        </button>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <button class="btn btn-outline-secondary btn-sm pinjam-btn" disabled>
                                                        <i class="bi bi-clock-history me-1"></i>Tidak Tersedia
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; else: ?>
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                Tidak ada buku dalam kategori ini
                                <?php if($search_active): ?>
                                    dengan kata kunci "<?php echo htmlspecialchars($search_keyword); ?>"
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>

                </div>
                <?php 
                $first = false;
                endforeach; 
                ?>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 text-center mt-5">
        <div class="container">
            <p class="mb-0 small">© 2026 MTs Ishtifaiyah Nahdliyah Pekalongan. Terakreditasi A.</p>
            <?php if($user_logged_in): ?>
                <p class="mt-2 small">
                    <a href="user-dashboard.php" class="text-white-50">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard Siswa
                    </a> | 
                    <a href="index.php" class="text-white-50">
                        <i class="bi bi-house me-1"></i>Beranda
                    </a>
                </p>
            <?php endif; ?>
        </div>
    </footer>

    <!-- Modal Detail Buku -->
    <div class="modal fade" id="modalDetailBuku" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold"><i class="bi bi-book me-2"></i>Detail Informasi Buku</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3 border-bottom pb-2">
                        <label class="text-muted small d-block">Judul Buku</label>
                        <h5 id="md-judul" class="fw-bold text-dark">-</h5>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="text-muted small d-block">Penulis</label>
                            <span id="md-penulis" class="fw-semibold">-</span>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="text-muted small d-block">Penerbit</label>
                            <span id="md-penerbit" class="fw-semibold">-</span>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="text-muted small d-block">ISBN</label>
                            <span id="md-isbn" class="text-secondary">-</span>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="text-muted small d-block">Status</label>
                            <span id="md-stok" class="badge bg-soft-green text-success fs-6">-</span>
                        </div>
                    </div>
                    
                    <!-- Info tambahan untuk peminjaman -->
                    <div id="md-info-tambahan" class="mt-3"></div>
                    
                    <!-- Tombol Aksi -->
                    <div class="mt-4" id="md-tombol-aksi">
                        <!-- Tombol akan diisi oleh JavaScript -->
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Pinjam -->
    <div class="modal fade modal-pinjam" id="modalPinjam" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form method="POST" action="">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold text-white"><i class="bi bi-book-plus me-2"></i>Konfirmasi Peminjaman</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="pinjam_buku" value="1">
                        <input type="hidden" id="pinjam_buku_id" name="buku_id" value="">
                        <input type="hidden" id="pinjam_buku_judul" name="buku_judul" value="">
                        
                        <div class="text-center mb-4">
                            <i class="bi bi-question-circle fs-1 text-warning mb-3"></i>
                            <h5 id="pinjam_judul_buku" class="fw-bold">-</h5>
                            <p class="text-muted">Apakah Anda yakin ingin meminjam buku ini?</p>
                        </div>
                        
                        <div class="alert alert-info">
                            <h6><i class="bi bi-info-circle me-2"></i>Ketentuan Peminjaman:</h6>
                            <ul class="small mb-0">
                                <li>Durasi peminjaman: <strong>7 hari</strong></li>
                                <li>Batas maksimal peminjaman: <strong>3 buku</strong></li>
                                <li>Denda keterlambatan: <strong>Rp 1.000/hari</strong></li>
                                <li>Wajib mengembalikan dalam kondisi baik</li>
                            </ul>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-2"></i>Ya, Pinjam Buku Ini
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // Fungsi untuk menampilkan detail buku
    function showBookDetail(id, judul, penulis, penerbit, isbn, stok, status, sudahDipinjam = false) {
        document.getElementById('md-judul').innerText = judul;
        document.getElementById('md-penulis').innerText = penulis;
        document.getElementById('md-penerbit').innerText = penerbit;
        document.getElementById('md-isbn').innerText = isbn;
        
        // Tampilkan status
        const stokElement = document.getElementById('md-stok');
        if (status === 'dipinjam' || stok == 0) {
            stokElement.innerHTML = '<span class="badge bg-danger">Tidak Tersedia</span>';
            stokElement.className = 'badge bg-danger fs-6';
        } else {
            stokElement.innerHTML = '<span class="badge bg-success">Tersedia (' + stok + ' eksemplar)</span>';
            stokElement.className = 'badge bg-success fs-6';
        }
        
        // Info tambahan
        const infoTambahan = document.getElementById('md-info-tambahan');
        const tombolAksi = document.getElementById('md-tombol-aksi');
        
        infoTambahan.innerHTML = '';
        tombolAksi.innerHTML = '';
        
        <?php if($user_logged_in): ?>
            if (sudahDipinjam) {
                infoTambahan.innerHTML = `
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Anda sudah meminjam buku ini. 
                        <a href="user-dashboard.php" class="alert-link">Lihat di Dashboard</a>
                    </div>
                `;
            } else if (status === 'tersedia' && stok > 0) {
                tombolAksi.innerHTML = `
                    <button type="button" class="btn btn-success w-100" onclick="preparePinjam(${id}, '${judul.replace(/'/g, "\\'")}')">
                        <i class="bi bi-book-plus me-2"></i>Pinjam Buku Ini
                    </button>
                `;
            } else {
                tombolAksi.innerHTML = `
                    <button type="button" class="btn btn-secondary w-100" disabled>
                        <i class="bi bi-clock-history me-2"></i>Buku Tidak Tersedia
                    </button>
                `;
            }
        <?php else: ?>
            if (status === 'tersedia' && stok > 0) {
                tombolAksi.innerHTML = `
                    <div class="alert alert-warning">
                        <i class="bi bi-info-circle me-2"></i>
                        Login terlebih dahulu untuk meminjam buku.
                    </div>
                    <a href="user-login.php?redirect=semua-buku.php" class="btn btn-warning w-100">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login Sekarang
                    </a>
                `;
            } else {
                tombolAksi.innerHTML = `
                    <button type="button" class="btn btn-secondary w-100" disabled>
                        <i class="bi bi-clock-history me-2"></i>Buku Tidak Tersedia
                    </button>
                `;
            }
        <?php endif; ?>
        
        // Tampilkan modal
        const modal = new bootstrap.Modal(document.getElementById('modalDetailBuku'));
        modal.show();
    }
    
    // Fungsi untuk mempersiapkan peminjaman
    function preparePinjam(bukuId, bukuJudul) {
        document.getElementById('pinjam_buku_id').value = bukuId;
        document.getElementById('pinjam_buku_judul').value = bukuJudul;
        document.getElementById('pinjam_judul_buku').textContent = bukuJudul;
        
        // Tutup modal detail
        const modalDetail = bootstrap.Modal.getInstance(document.getElementById('modalDetailBuku'));
        if (modalDetail) modalDetail.hide();
        
        // Tampilkan modal konfirmasi
        const modalPinjam = new bootstrap.Modal(document.getElementById('modalPinjam'));
        modalPinjam.show();
    }
    
    // Fungsi untuk alert login
    function showLoginAlert() {
        const modal = new bootstrap.Modal(document.getElementById('modalDetailBuku'));
        modal.hide();
        
        alert('Silakan login terlebih dahulu untuk meminjam buku.');
        window.location.href = 'user-login.php?redirect=semua-buku.php';
    }
    
    // Auto close alerts setelah 5 detik
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert-fixed');
        alerts.forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });
    </script>
</body>
</html>