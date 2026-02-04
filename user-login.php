<?php
// user-login.php - UPDATE
session_start();

// Jika sudah login sebagai user, redirect ke dashboard
if (isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true) {
    header('Location: user-dashboard.php');
    exit;
}

include 'database-init.php'; // GANTI INI

$error = '';
$success = isset($_GET['success']) ? 'Pendaftaran berhasil! Silakan login.' : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi';
    } else {
        // Cari user di database
        $stmt = $conn->prepare("SELECT id, username, password_hash, nama_lengkap, kelas, status FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['password_hash'])) {
                if ($user['status'] === 'nonaktif') {
                    $error = 'Akun dinonaktifkan. Hubungi admin.';
                } else {
                    // Set session
                    $_SESSION['user_logged_in'] = true;
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                    $_SESSION['kelas'] = $user['kelas'];
                    $_SESSION['nis'] = $user['nis'];
                    $_SESSION['login_time'] = time();
                    
                    // Update last login
                    updateLastLogin($user['id']);
                    
                    // Log aktivitas
                    logActivity($user['id'], 'Login ke sistem');
                    
                    header('Location: user-dashboard.php');
                    exit;
                }
            } else {
                $error = 'Username atau password salah';
            }
        } else {
            $error = 'Username atau password salah';
        }
    }
}
?>
<!-- HTML tetap sama -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa - Perpustakaan Digital MTs IN</title>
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
        
        /* Responsive adjustments */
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
            .form-control {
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
                        <h3 class="fw-bold mb-0">Login Siswa</h3>
                        <p class="mb-0 opacity-75">Perpustakaan Digital MTs IN</p>
                    </div>
                    
                    <div class="login-body">
                        <?php if($success): ?>
                        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                            <i class="bi bi-check-circle me-2"></i><?php echo $success; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <?php if($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" id="loginForm">
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-person me-2"></i>Username
                                </label>
                                <input type="text" name="username" class="form-control py-3" 
                                       placeholder="Masukkan username" required autofocus>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-key me-2"></i>Password
                                </label>
                                <div class="password-input">
                                    <input type="password" name="password" id="passwordInput" 
                                           class="form-control py-3" 
                                           placeholder="Masukkan password" required>
                                    <span class="toggle-password" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </span>
                                </div>
                                <div class="text-end mt-2">
                                    <a href="#" class="text-decoration-none text-muted small">
                                        Lupa password?
                                    </a>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 py-3 fw-bold">
                                <i class="bi bi-box-arrow-in-right me-2"></i>MASUK
                            </button>
                        </form>
                        
                        <div class="text-center mt-4 pt-3 border-top">
                            <p class="mb-2">Belum punya akun?</p>
                            <a href="user-register.php" class="btn btn-outline-success w-100 mb-2">
                                <i class="bi bi-person-plus me-1"></i>Daftar Akun Baru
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
                        <i class="bi bi-shield-lock me-1"></i>
                        Login aman untuk siswa MTs IN
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <script>
    // Toggle show/hide password
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('passwordInput');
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
    
    // Auto focus on username input
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelector('input[name="username"]').focus();
    });
    
    // Prevent form resubmission on refresh
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
    
    // Mobile adjustments
    function adjustForMobile() {
        const isMobile = window.innerWidth < 576;
        const buttons = document.querySelectorAll('.btn');
        const inputs = document.querySelectorAll('.form-control');
        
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
    }
    
    window.addEventListener('load', adjustForMobile);
    window.addEventListener('resize', adjustForMobile);
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>