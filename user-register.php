<?php
// user-register.php - UPDATE
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header('Location: user-dashboard.php');
    exit;
}

include 'database-init.php'; // GANTI INI (dari config.php ke database-init.php)

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $nama_lengkap = trim($_POST['nama_lengkap']);
    $kelas = trim($_POST['kelas']);
    
    // Validasi
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = 'Username dan password harus diisi';
    } elseif ($password !== $confirm_password) {
        $error = 'Password tidak sama';
    } elseif (strlen($password) < 6) {
        $error = 'Password minimal 6 karakter';
    } else {
        // Cek username sudah ada
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $error = 'Username sudah digunakan';
        } else {
            // Hash password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user baru
            $stmt = $conn->prepare("INSERT INTO users (username, password_hash, nama_lengkap, kelas) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $username, $password_hash, $nama_lengkap, $kelas);
            
            if ($stmt->execute()) {
                $user_id = $stmt->insert_id; // Dapatkan ID user baru
                
                // Log aktivitas
                logActivity($user_id, 'Pendaftaran akun baru');
                
                $success = 'Pendaftaran berhasil! Silakan login.';
                
                // Reset form
                $_POST = array();
            } else {
                $error = 'Terjadi kesalahan: ' . $conn->error;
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
    <title>Daftar Akun Siswa - Perpustakaan Digital MTs IN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .login-page {
            background: linear-gradient(135deg, #FFFFFF 0%, #FFFFFF 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 20px;
        }
        .login-card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            overflow: hidden;
            max-width: 500px;
            margin: 0 auto;
        }
        .login-header {
            background: #1b5e20;
            color: white;
            padding: 25px;
            text-align: center;
        }
        .login-body {
            padding: 30px;
            background: white;
        }
        .password-input {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }
        .toggle-password:hover {
            color: #2e7d32;
        }
        .password-strength {
            height: 5px;
            margin-top: 5px;
            border-radius: 3px;
        }
        .strength-weak { background-color: #dc3545; width: 25%; }
        .strength-medium { background-color: #ffc107; width: 50%; }
        .strength-strong { background-color: #28a745; width: 100%; }
        
        /* Form styling konsisten */
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        .form-control, .form-select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #2e7d32;
            box-shadow: 0 0 0 0.25rem rgba(46, 125, 50, 0.25);
        }
        .form-text {
            font-size: 0.85rem;
            color: #666;
        }
        .btn-register {
            background: #2e7d32;
            color: white;
            border: none;
            font-weight: 600;
            transition: all 0.3s;
            padding: 12px;
        }
        .btn-register:hover {
            background: #1b5e20;
            transform: translateY(-2px);
        }
        .btn-outline-register {
            border: 2px solid #2e7d32;
            color: #2e7d32;
            font-weight: 600;
            padding: 12px;
        }
        .btn-outline-register:hover {
            background: #2e7d32;
            color: white;
        }
        
        /* Responsive untuk mobile */
        @media (max-width: 576px) {
            .login-page {
                padding: 15px;
            }
            .login-header {
                padding: 20px 15px;
            }
            .login-body {
                padding: 25px 20px;
            }
            .login-header h3 {
                font-size: 1.3rem;
            }
            .login-header p {
                font-size: 0.9rem;
            }
            .login-header img {
                height: 50px;
            }
            .btn {
                padding: 12px;
                font-size: 0.9rem;
            }
            .form-control, .form-select {
                padding: 12px;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 400px) {
            .login-header h3 {
                font-size: 1.1rem;
            }
            .btn {
                padding: 10px;
                font-size: 0.85rem;
            }
            .form-control, .form-select {
                padding: 10px;
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body class="login-page">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card login-card">
                    <div class="login-header">
                        <img src="logo_mts.png" height="60" alt="Logo" class="mb-3">
                        <h3 class="fw-bold mb-0">Daftar Akun Siswa</h3>
                        <p class="mb-0 opacity-75">Perpustakaan Digital MTs IN</p>
                    </div>
                    
                    <div class="login-body">
                        <?php if($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($success): ?>
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                            <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" id="registerForm">
                            <div class="mb-3">
                                <label class="form-label">Username *</label>
                                <input type="text" name="username" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" 
                                       required
                                       placeholder="ketik disini">
                                <div class="form-text">Minimal 3 karakter</div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Password *</label>
                                <div class="password-input">
                                    <input type="password" name="password" id="password" 
                                           class="form-control" required
                                           placeholder="Masukkan password">
                                    <span class="toggle-password" id="togglePassword1">
                                        <i class="bi bi-eye"></i>
                                    </span>
                                </div>
                                <div class="password-strength" id="passwordStrength"></div>
                                <div class="form-text">Minimal 6 karakter</div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Konfirmasi Password *</label>
                                <div class="password-input">
                                    <input type="password" name="confirm_password" id="confirmPassword" 
                                           class="form-control" required
                                           placeholder="Ulangi password">
                                    <span class="toggle-password" id="togglePassword2">
                                        <i class="bi bi-eye"></i>
                                    </span>
                                </div>
                                <div class="form-text" id="passwordMatch"></div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['nama_lengkap'] ?? ''); ?>"
                                       placeholder="Nama lengkap sesuai ijazah">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Kelas</label>
                                <select name="kelas" class="form-select">
                                    <option value="">Pilih Kelas</option>
                                    <option value="VII A" <?php echo ($_POST['kelas'] ?? '') == 'VII A' ? 'selected' : ''; ?>>VII A</option>
                                    <option value="VII B" <?php echo ($_POST['kelas'] ?? '') == 'VII B' ? 'selected' : ''; ?>>VII B</option>
                                    <option value="VII C" <?php echo ($_POST['kelas'] ?? '') == 'VII C' ? 'selected' : ''; ?>>VII C</option>
                                    <option value="VII D" <?php echo ($_POST['kelas'] ?? '') == 'VII D' ? 'selected' : ''; ?>>VII D</option>
                                    <option value="VII E" <?php echo ($_POST['kelas'] ?? '') == 'VII E' ? 'selected' : ''; ?>>VII E</option>
                                    <option value="VII F" <?php echo ($_POST['kelas'] ?? '') == 'VII F' ? 'selected' : ''; ?>>VII F</option>
                                    <option value="VIII A" <?php echo ($_POST['kelas'] ?? '') == 'VIII A' ? 'selected' : ''; ?>>VIII A</option>
                                    <option value="VIII B" <?php echo ($_POST['kelas'] ?? '') == 'VIII B' ? 'selected' : ''; ?>>VIII B</option>
                                    <option value="VIII C" <?php echo ($_POST['kelas'] ?? '') == 'VIII C' ? 'selected' : ''; ?>>VIII C</option>
                                    <option value="VIII D" <?php echo ($_POST['kelas'] ?? '') == 'VIII D' ? 'selected' : ''; ?>>VIII D</option>
                                    <option value="VIII E" <?php echo ($_POST['kelas'] ?? '') == 'VIII E' ? 'selected' : ''; ?>>VIII E</option>
                                    <option value="VIII F" <?php echo ($_POST['kelas'] ?? '') == 'VIII F' ? 'selected' : ''; ?>>VIII F</option>
                                    <option value="IX A" <?php echo ($_POST['kelas'] ?? '') == 'IX A' ? 'selected' : ''; ?>>IX A</option>
                                    <option value="IX B" <?php echo ($_POST['kelas'] ?? '') == 'IX B' ? 'selected' : ''; ?>>IX B</option>
                                    <option value="IX C" <?php echo ($_POST['kelas'] ?? '') == 'IX C' ? 'selected' : ''; ?>>IX C</option>
                                    <option value="IX D" <?php echo ($_POST['kelas'] ?? '') == 'IX D' ? 'selected' : ''; ?>>IX D</option>
                                    <option value="IX E" <?php echo ($_POST['kelas'] ?? '') == 'IX E' ? 'selected' : ''; ?>>IX E</option>
                                    <option value="IX F" <?php echo ($_POST['kelas'] ?? '') == 'IX F' ? 'selected' : ''; ?>>IX F</option>
                                </select>
                            </div>
                            
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                                <label class="form-check-label small" for="agreeTerms">
                                    Saya setuju dengan <a href="#" data-bs-toggle="modal" data-bs-target="#termsModal">syarat dan ketentuan</a>
                                </label>
                            </div>
                            
                            <button type="submit" class="btn btn-register w-100 fw-bold">
                                <i class="bi bi-person-plus me-2"></i>DAFTAR AKUN
                            </button>
                        </form>
                        
                        <div class="text-center mt-4 pt-3 border-top">
                            <p class="mb-2">Sudah punya akun?</p>
                            <a href="user-login.php" class="btn btn-outline-register w-100 mb-2">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Login di sini
                            </a>
                            <div class="mt-3">
                                <a href="index.php" class="text-decoration-none text-muted">
                                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4 text-white-50">
                    <small>
                        <i class="bi bi-shield-check me-1"></i>
                        Data Anda aman dan terenkripsi
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Terms Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Syarat & Ketentuan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6 class="text-success">Ketentuan Penggunaan Akun:</h6>
                    <ol class="small">
                        <li>Akun hanya untuk siswa MTs Ishthifaiyah Nahdliyah</li>
                        <li>Dilarang meminjamkan akun kepada orang lain</li>
                        <li>Bertanggung jawab atas semua aktivitas yang dilakukan dengan akun Anda</li>
                        <li>Wajib melaporkan jika terjadi penyalahgunaan akun</li>
                        <li>Mematuhi aturan peminjaman buku perpustakaan</li>
                        <li>Password harus dijaga kerahasiaannya</li>
                        <li>Akun yang tidak aktif lebih dari 6 bulan akan dinonaktifkan</li>
                    </ol>
                    <div class="alert alert-info small mt-3">
                        <i class="bi bi-info-circle me-2"></i>
                        Dengan mendaftar, Anda menyetujui semua ketentuan di atas.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">Saya Mengerti</button>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    // Toggle show/hide password
    function setupPasswordToggle(inputId, toggleId) {
        const toggleBtn = document.getElementById(toggleId);
        const passwordInput = document.getElementById(inputId);
        
        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function() {
                const icon = this.querySelector('i');
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
            });
        }
    }
    
    // Setup password toggles
    setupPasswordToggle('password', 'togglePassword1');
    setupPasswordToggle('confirmPassword', 'togglePassword2');
    
    // Password strength indicator
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        const strengthBar = document.getElementById('passwordStrength');
        
        let strength = 0;
        if (password.length >= 6) strength++;
        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        
        strengthBar.className = 'password-strength';
        if (strength <= 2) {
            strengthBar.classList.add('strength-weak');
        } else if (strength <= 4) {
            strengthBar.classList.add('strength-medium');
        } else {
            strengthBar.classList.add('strength-strong');
        }
    });
    
    // Password confirmation check
    document.getElementById('confirmPassword').addEventListener('input', function() {
        const password = document.getElementById('password').value;
        const confirm = this.value;
        const matchText = document.getElementById('passwordMatch');
        
        if (confirm === '') {
            matchText.textContent = '';
            matchText.className = 'form-text';
        } else if (password === confirm) {
            matchText.textContent = '✓ Password cocok';
            matchText.className = 'form-text text-success';
        } else {
            matchText.textContent = '✗ Password tidak cocok';
            matchText.className = 'form-text text-danger';
        }
    });
    
    // Auto focus on first input
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelector('input[name="username"]').focus();
        
        // Mobile adjustments
        const isMobile = window.innerWidth < 576;
        const buttons = document.querySelectorAll('.btn');
        const inputs = document.querySelectorAll('.form-control, .form-select');
        
        if (isMobile) {
            buttons.forEach(btn => {
                btn.style.padding = '12px';
                btn.style.fontSize = '0.9rem';
            });
            inputs.forEach(input => {
                input.style.padding = '12px';
                input.style.fontSize = '0.9rem';
            });
        }
    });
    
    window.addEventListener('resize', function() {
        const isMobile = window.innerWidth < 576;
        const buttons = document.querySelectorAll('.btn');
        const inputs = document.querySelectorAll('.form-control, .form-select');
        
        if (isMobile) {
            buttons.forEach(btn => {
                btn.style.padding = '12px';
                btn.style.fontSize = '0.9rem';
            });
            inputs.forEach(input => {
                input.style.padding = '12px';
                input.style.fontSize = '0.9rem';
            });
        } else {
            buttons.forEach(btn => {
                btn.style.padding = '';
                btn.style.fontSize = '';
            });
            inputs.forEach(input => {
                input.style.padding = '';
                input.style.fontSize = '';
            });
        }
    });
    
    // Prevent form resubmission on refresh
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>