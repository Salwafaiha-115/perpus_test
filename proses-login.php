<?php
// proses-login.php - SIMPAN LOGIN DI SINI
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    // Contoh login sederhana (ganti dengan query database)
    if ($username == 'siswa123' && $password == 'password123') {
        $_SESSION['user_logged_in'] = true;
        $_SESSION['user_id'] = 1;
        $_SESSION['username'] = $username;
        $_SESSION['nama_lengkap'] = 'Andi Santoso';
        $_SESSION['kelas'] = 'VII A';
        $_SESSION['nis'] = '2024001';
        
        header('Location: user-dashboard.php');
        exit;
    } else {
        // Jika query database
        $stmt = $conn->prepare("SELECT id, username, password_hash, nama_lengkap, kelas, nis FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password_hash'])) {
                $_SESSION['user_logged_in'] = true;
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['kelas'] = $user['kelas'];
                $_SESSION['nis'] = $user['nis'];
                
                header('Location: user-dashboard.php');
                exit;
            }
        }
        
        // Jika gagal
        echo "<script>
            alert('Login gagal! Username atau password salah.');
            window.location.href = 'user-login.php';
        </script>";
    }
}
?>