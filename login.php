<?php
session_start();

// Jika sudah login admin, redirect ke admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: admin-status.php');
    exit;
}

// Include auth helper
include 'auth-check.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $password = $_POST['password'] ?? '';
    
    if (verifyPassword($password)) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['login_time'] = time();
        header('Location: admin-status.php');
        exit;
    } else {
        $error = 'Password salah!';
        
        // Log percobaan gagal (opsional)
        @file_put_contents('login_attempts.log', 
            date('Y-m-d H:i:s') . " - Failed attempt from " . $_SERVER['REMOTE_ADDR'] . "\n", 
            FILE_APPEND
        );
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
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
            z-index: 10;
        }
        .toggle-password:hover {
            color: #2e7d32;
        }
        
        /* Responsive */
        @media (max-width: 576px) {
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
                        <h3 class="fw-bold mb-0">Login Admin</h3>
                        <p class="mb-0 opacity-75">Perpustakaan Digital MTs IN</p>
                    </div>
                    
                    <div class="login-body">
                        <?php if($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>
                        
                        <form method="POST" id="loginForm">
                            <div class="mb-4">
                                <label class="form-label fw-semibold text-dark mb-2">
                                    <i class="bi bi-key me-2"></i>Password Admin
                                </label>
                                <div class="password-input">
                                    <input type="password" name="password" id="passwordInput" 
                                           class="form-control py-3" 
                                           placeholder="Masukkan password administrator"
                                           required
                                           autocomplete="current-password">
                                    <span class="toggle-password" id="togglePassword">
                                        <i class="bi bi-eye"></i>
                                    </span>
                                </div>
                                <div class="form-text text-muted mt-2">
                                    <i class="bi bi-info-circle me-1"></i>
                                    Hanya untuk staf perpustakaan
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 py-3 fw-bold">
                                <i class="bi bi-lock me-2"></i>MASUK KE PANEL ADMIN
                            </button>
                        </form>
                        
                        <div class="text-center mt-4 pt-3 border-top">
                            <a href="index.php" class="text-decoration-none text-success">
                                <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
                
                <div class="text-center mt-4 text-white-50">
                    <small>
                        <i class="bi bi-shield-lock me-1"></i>
                        Sistem Keamanan Perpustakaan Digital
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
    
    // Auto focus on password input
    document.addEventListener('DOMContentLoaded', function() {
        document.getElementById('passwordInput').focus();
    });
    
    // Prevent form resubmission on refresh
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
    
    // Responsive adjustments
    function adjustForMobile() {
        const isMobile = window.innerWidth < 576;
        const loginCard = document.querySelector('.login-card');
        const loginBody = document.querySelector('.login-body');
        
        if (isMobile && loginCard && loginBody) {
            // Adjust padding for mobile
            loginBody.style.padding = '20px 15px';
            
            // Adjust button text size
            const submitBtn = document.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.style.fontSize = '0.9rem';
                submitBtn.style.padding = '12px';
            }
        }
    }
    
    // Adjust on load and resize
    window.addEventListener('load', adjustForMobile);
    window.addEventListener('resize', adjustForMobile);
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>