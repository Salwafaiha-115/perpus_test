<?php
// Load helper untuk status buku
include 'load-status.php';
$statusData = loadBukuStatus();

// Cek apakah user sudah login
include 'session-init.php';
$user_logged_in = isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital MTs Ishthifaiyah Nahdliyah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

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
                    <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#populer">Buku Populer</a></li>
                    <li class="nav-item"><a class="nav-link" href="#semuabuku">Semua Buku</a></li>
                    <li class="nav-item"><a class="nav-link" href="#profil">Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="#informasi">Informasi</a></li>
                    
                    <!-- USER LOGIN/DASHBOARD LINK -->
                    <li class="nav-item">
                        <?php if($user_logged_in): ?>
                            <a class="nav-link text-primary fw-bold" href="user-dashboard.php">
                                <i class="bi bi-person-circle me-1"></i><?php echo htmlspecialchars($_SESSION['nama_lengkap'] ?? 'User'); ?>
                            </a>
                        <?php else: ?>
                            <a class="nav-link text-primary fw-bold" href="user-login.php">
                                <i class="bi bi-person me-1"></i>Login Siswa
                            </a>
                        <?php endif; ?>
                    </li>
                    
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

    <section id="beranda" class="hero-section">
        <div class="container text-center text-white">
            <h1 class="display-3 fw-bold mb-3">Jendela Ilmu Digital</h1>
            <p class="lead mb-5">MTs Ishthifaiyah Nahdliyah Pekalongan</p>
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <!-- FORM SEARCH -->
                    <form method="GET" action="semua-buku.php" class="mb-3">
                        <div class="input-group position-relative">
                            <input type="text" id="searchInput" name="cari" class="form-control search-bar shadow" 
                                   placeholder="Cari judul buku atau penulis...">
                            <button type="button" id="clearSearch" class="btn btn-link text-muted clear-search-btn" style="display: none;">
                                <i class="bi bi-x-lg"></i>
                            </button>
                            <button type="submit" class="btn btn-success search-button shadow">
                                <i class="bi bi-search"></i> Cari
                            </button>
                        </div>
                    </form>
                    <p class="text-white-50 small">Tekan Enter atau klik tombol Cari untuk mencari buku</p>
                </div>
            </div>
        </div>
    </section>

    <section id="populer" class="bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-5">Buku Populer</h2>
            <div class="row row-cols-1 row-cols-md-2 g-4">
                <?php 
                if (!empty($statusData['populer'])): 
                    $i = 1;
                    foreach($statusData['populer'] as $buku): 
                ?>
                <div class="col">
                    <div class="card card-book-list shadow-sm border-0 p-2" 
                         style="cursor: pointer;"
                         data-bs-toggle="modal" 
                         data-bs-target="#modalDetailBuku"
                         onclick="isiDetail(
                             '<?php echo addslashes($buku['judul']); ?>', 
                             '<?php echo addslashes($buku['penulis']); ?>', 
                             '<?php echo addslashes($buku['penerbit']); ?>', 
                             '<?php echo addslashes($buku['ISBN']); ?>', 
                             '<?php echo $buku['stok']; ?>', 
                             '<?php echo $buku['status']; ?>'
                         )">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-box me-3 bg-soft-green text-success">
                                <i class="bi bi-star-fill fs-4"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="book-title-list mb-1"><?php echo htmlspecialchars($buku['judul']); ?></h6>
                                <p class="book-author small text-muted mb-0">Penulis: <?php echo htmlspecialchars($buku['penulis']); ?></p>
                                
                                <!-- STATUS BUKU -->
                                <div class="mt-1">
                                    <?php if($buku['status'] == 'tersedia'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success py-1 px-2 rounded">
                                        <i class="bi bi-check-circle me-1"></i>Tersedia (<?php echo $buku['stok']; ?>)
                                    </span>
                                    <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger py-1 px-2 rounded">
                                        <i class="bi bi-clock-history me-1"></i>Dipinjam
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-success rounded-pill px-3">Detail</a>
                        </div>
                    </div>
                </div>
                <?php 
                    $i++;
                    endforeach; 
                else:
                    for($i=1; $i<=4; $i++): 
                ?>
                <div class="col">
                    <div class="card card-book-list shadow-sm border-0 p-2" 
                         style="cursor: pointer;"
                         data-bs-toggle="modal" 
                         data-bs-target="#modalDetailBuku"
                         onclick="isiDetail('Judul Populer Utama <?php echo $i; ?>', 'Tim Literasi Madrasah', 'Penerbit Madrasah', '978-602-1234-0<?php echo $i; ?>', '5', 'tersedia')">
                        <div class="card-body d-flex align-items-center">
                            <div class="icon-box me-3 bg-soft-green text-success">
                                <i class="bi bi-star-fill fs-4"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="book-title-list mb-1">Judul Populer Utama <?php echo $i; ?></h6>
                                <p class="book-author small text-muted mb-0">Penulis: Tim Literasi Madrasah</p>
                                <div class="mt-1">
                                    <span class="badge bg-success bg-opacity-10 text-success py-1 px-2 rounded">
                                        <i class="bi bi-check-circle me-1"></i>Tersedia (5)
                                    </span>
                                </div>
                            </div>
                            <a href="#" class="btn btn-sm btn-outline-success rounded-pill px-3">Detail</a>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section id="semuabuku" class="py-5 bg-white border-top border-bottom">
        <div class="container text-center">
            <h2 class="section-title mb-5">Koleksi Materi Ajar</h2>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 text-start">
                <?php 
                if (!empty($statusData['materi'])): 
                    $i = 1;
                    foreach($statusData['materi'] as $materi): 
                ?>
                <div class="col">
                    <div class="card card-book-list border-0 shadow-sm bg-light"
                        style="cursor: pointer;"
                        data-bs-toggle="modal"
                        data-bs-target="#modalDetailBuku"
                        onclick="isiDetail(
                            '<?php echo addslashes($materi['judul']); ?>', 
                            '<?php echo addslashes($materi['penulis']); ?>', 
                            '<?php echo addslashes($materi['penerbit']); ?>', 
                            '<?php echo addslashes($materi['ISBN']); ?>', 
                            '<?php echo $materi['stok']; ?>', 
                            '<?php echo $materi['status']; ?>'
                        )">
                        <div class="card-body d-flex align-items-center p-3">
                            <div class="icon-box me-3 bg-white text-secondary shadow-sm">
                                <i class="bi bi-journal-bookmark fs-4"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="book-title-list mb-1" style="font-size: 0.95rem;">
                                    <?php echo htmlspecialchars($materi['judul']); ?>
                                </h6>
                                <p class="small text-success mb-0">
                                    Penulis: <?php echo htmlspecialchars($materi['penulis']); ?>
                                </p>
                                
                                <!-- STATUS MATERI -->
                                <div class="mt-1">
                                    <?php if($materi['status'] == 'tersedia'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success py-1 px-2 rounded" style="font-size: 0.75rem;">
                                        <i class="bi bi-check-circle me-1"></i>Tersedia (<?php echo $materi['stok']; ?>)
                                    </span>
                                    <?php else: ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger py-1 px-2 rounded" style="font-size: 0.75rem;">
                                        <i class="bi bi-clock-history me-1"></i>Dipinjam
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                    $i++;
                    endforeach; 
                else:
                    for($i=1; $i<=6; $i++): 
                ?>
                <div class="col">
                    <div class="card card-book-list border-0 shadow-sm bg-light"
                        style="cursor: pointer;"
                        data-bs-toggle="modal"
                        data-bs-target="#modalDetailBuku"
                        onclick="isiDetail('Materi Kelas <?php echo $i; ?>', 'Tim Kurikulum', 'MTs IN Press', 'MAT-0<?php echo $i; ?>', '12', 'tersedia')">
                        <div class="card-body d-flex align-items-center p-3">
                            <div class="icon-box me-3 bg-white text-secondary shadow-sm">
                                <i class="bi bi-journal-bookmark fs-4"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="book-title-list mb-1" style="font-size: 0.95rem;">Materi Kelas <?php echo $i; ?></h6>
                                <p class="small text-success mb-0">Kode: MAT-0<?php echo $i; ?></p>
                                <div class="mt-1">
                                    <span class="badge bg-success bg-opacity-10 text-success py-1 px-2 rounded" style="font-size: 0.75rem;">
                                        <i class="bi bi-check-circle me-1"></i>Tersedia (12)
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endfor; ?>
                <?php endif; ?>
            </div>
            <div class="mt-5">
                <a href="semua-buku.php" class="btn btn-primary-custom">
                    Lihat Koleksi Lengkap <i class="bi bi-arrow-right-short"></i>
                </a>
            </div>
        </div>
    </section>

    <section id="profil" class="bg-light">
        <div class="container">
            <h2 class="section-title text-center mb-5">Profil Madrasah</h2>
            <div class="mb-5 p-4 bg-white rounded-4 shadow-sm text-start">
                <h4 class="fw-bold text-success border-bottom pb-2">Sejarah</h4>
                <p>Madrasah Tsanawiyah Ishthifaiyah Nahdliyah yang lebih dikenal dengan MTs IN berdiri pada tahun 1993. Terletak di Kelurahan Banyurip Ageng Kecamatan Pekalongan Selatan Kota Pekalongan. Didirikan oleh tokoh-tokoh masyarakat dengan harapan menjadi lembaga pendidikan pilihan masyarakat.</p>
            </div>
            <div class="row g-4 text-start">
                <div class="col-lg-5">
                    <div class="card card-visi h-100 p-4 border-0">
                        <h3 class="fw-bold mb-4">VISI</h3>
                        <ul class="small mb-0" style="padding-left: 1.2rem;">
                            <li>Unggul dalam keimanan dan ketaqwaan kepada Tuhan YME</li>
                            <li>Unggul dalam pengembangan kurikulum yang mengacu Standar Nasional Pendidikan</li>
                            <li>Unggul dalam pelaksanaan pembelajaran Aktif, Inovatif, Kreatif, Efektif, dan Menyenangkan dengan pendekatan Abad 21</li>
                            <li>Unggul dalam prestasi akademik dan non akademik</li>
                            <li>Unggul dalam kejujuran, disiplin, peduli, santun, percaya diri, dalam berinteraksi dengan lingkungan sosial dan alam.</li>
                            <li>Unggul dalam pembelajaran dan pengembangan diri yang terintegrasi dengan Pendidikan Lingkungan Hidup dan P4GN (Pencegahan, Pemberantasan, Penyalahgunaan dan Peredaran Gelap Narkoba)</li>
                            <li>Unggul dalam menciptakan lingkungan madrasah yang bersih, asri dan nyaman untuk mencegah pencemaran dan kerusakan lingkungan</li>
                            <li>Unggul dalam mengembangkan nilai-nilai budaya dan karakter bangsa</li>
                            <li>Unggul dalam menanamkan nilai-nilai Tawazun, Tawassuth, Tasamuh, I'tidal dan Amar Ma'ruf Nahi Munkar yang berlandaskan pada ajaran Ahlusunnah Wal Jama'ah An Nahdliyah</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card card-misi h-100 p-4 border-0">
                        <h3 class="fw-bold mb-4">MISI</h3>
                        <ul class="small">
                            <li>Membentuk warga madrasah yang beriman, bertaqwa, berakhlak mulia dan berbudi pekerti luhur dengan mengembangkan sikap religius.</li>
                            <li>Membangun budaya madrasah yang membelajarkan dan mendorong semangat keunggulan.</li>
                            <li>Mewujudkan madrasah yang memenuhi standar nasional pendidikan.</li>
                            <li>Mewujudkan pelaksanaan pembelajaran Aktif, Inovatif, Kreatif, Efektif, dan Menyenangkan dengan pendekatan Abad 21.</li>
                            <li>Menyelenggarakan Pendidikan yang menghasilkan lulusan berkualitas akademik dan  non akademik serta berakhakul karimah.</li>
                            <li>Meningkatkan sikap kejujuran, disiplin, peduli, santun, percaya diri, dalam  berinteraksi dengan lingkungan sosial dan alam.</li>
                            <li>Mewujudkan pembelajaran dan pengembangan diri yang terintegrasi dengan  Pendidikan Lingkungan Hidup dan P4GN (Pencegahan, Pemberantasan, Penyalahgunaan dan Peredaran Gelap Narkoba).</li>
                            <li>Mewujudkan warga madrasah yang memiliki nilai budaya dan karakter bangsa  Indonesia dengan membekali keterampilan IT dan kearifan lokal.</li>
                            <li>Mengembangkan budaya gemar membaca (literasi dan numerasi), rasa ingin tahu,  bertoleransi, bekerja sama, saling menghargai, displin, jujur, kerja keras, kreatif dan inovatif.</li>
                            <li>Menciptakan dan memelihara lingkungan belajar yang sehat, kondusif, komunikatif  dan harmonis  agar memberikan hasil yang terbaik bagi perkembangan peserta didik.</li>
                            <li>Menanamkan kepedulian sosial, cinta damai, cinta tanah air, semangat kebangsaan,  dan hidup demokratis.</li>
                            <li>Menciptakan dan memelihara lingkungan madrasah yang bersih, asri dan nyaman  untuk mencegah pencemaran dan kerusakan lingkungan.</li>
                            <li>Menanamkan nilai-nilai Tawazun, Tawassuth, Tasamuh, I’tidal dan Amar Ma’ruf  Nahi Munkar yang berlandaskan pada ajaran Ahlusunnah Wal Jama’ah An Nahdliyah.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="informasi">
        <div class="container">
            <h2 class="section-title text-center mb-5">Informasi & Kontak</h2>
            <div class="row g-5 text-start">
                <div class="col-lg-5">
                    <div class="mb-4">
                        <h6 class="fw-bold text-success"><i class="bi bi-clock"></i> Jam Kunjungan</h6>
                        <p class="small">Sabtu - Kamis: 07.00 - 13.00 WIB<br><span class="text-danger">*Jumat Tutup</span></p>
                    </div>
                    <div class="mb-4">
                        <h6 class="fw-bold text-success"><i class="bi bi-geo-alt"></i> Alamat</h6>
                        <p class="small">Jl. Banyurip Ageng, Pekalongan Selatan, Kota Pekalongan, Jawa Tengah 51131.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="https://www.instagram.com/mtsin.pekalongan" target="_blank" class="btn btn-outline-danger shadow-sm">
                            <i class="bi bi-instagram"></i> Instagram
                        </a>
                        <a href="https://youtube.com/@mtsin1992" target="_blank" class="btn btn-outline-danger shadow-sm">
                            <i class="bi bi-youtube"></i> YouTube
                        </a>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.764746068001!2d109.64962727410663!3d-6.918703967715351!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7026afd112dcd1%3A0x6f55e2ea511c5d19!2sMTS%20Ishthifaiyah%20Nahdliyah!5e0!3m2!1sid!2sid!4v1769310935248!5m2!1sid!2sid" 
                            width="100%" 
                            height="300" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 text-center">
        <div class="container">
            <p class="mb-0 small">© 2026 MTs Ishtifaiyah Nahdliyah Pekalongan. Terakreditasi A.</p>
            <p class="mt-2 small">
                <?php if($user_logged_in): ?>
                    <a href="user-dashboard.php" class="text-white-50">
                        <i class="bi bi-person-circle me-1"></i>Dashboard Siswa
                    </a> | 
                <?php endif; ?>
                <a href="admin-status.php" class="text-white-50">
                    <i class="bi bi-shield-lock me-1"></i>Admin Panel
                </a>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
    // ===== FUNGSI SEARCH BAR =====
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const clearBtn = document.getElementById('clearSearch');
        const searchForm = document.querySelector('form[action="semua-buku.php"]');
        
        if (searchInput && clearBtn && searchForm) {
            // Tampilkan X jika ada teks
            if (searchInput.value.trim() !== '') {
                clearBtn.style.display = 'block';
            }
            
            // Tampilkan/sembunyikan X saat input
            searchInput.addEventListener('input', function() {
                if (this.value.trim() !== '') {
                    clearBtn.style.display = 'block';
                } else {
                    clearBtn.style.display = 'none';
                }
            });
            
            // Fungsi clear search
            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                searchInput.focus();
                clearBtn.style.display = 'none';
            });
            
            // Submit form dengan Enter
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    if (this.value.trim() !== '') {
                        searchForm.submit();
                    }
                }
            });
            
            // Clear dengan ESC
            searchInput.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    this.value = '';
                    clearBtn.style.display = 'none';
                }
            });
        }
    });
    // ===== END FUNGSI SEARCH BAR =====
    </script>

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
                            <label class="text-muted small d-block">Jumlah Buku</label>
                            <span id="md-stok" class="badge bg-soft-green text-success fs-6">-</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    // ===== FUNGSI ISI DETAIL UNTUK INDEX.PHP =====
    function isiDetail(judul, penulis, penerbit, isbn, stok, status = 'tersedia') {
        document.getElementById('md-judul').innerText = judul;
        document.getElementById('md-penulis').innerText = penulis;
        document.getElementById('md-penerbit').innerText = penerbit;
        document.getElementById('md-isbn').innerText = isbn;
        
        // Tampilkan stok atau status dipinjam
        if (status === 'dipinjam' || stok == 0) {
            document.getElementById('md-stok').innerHTML = '<span class="badge bg-danger">Dipinjam</span>';
        } else {
            document.getElementById('md-stok').innerHTML = '<span class="badge bg-success">' + stok + ' Eksemplar Tersedia</span>';
        }
    }
    // ===== END FUNGSI =====
    </script>
</body>
</html>