<?php
// database-init.php - Inisialisasi database dan helper functions
include 'config.php';

// Fungsi untuk cek tabel
function cekTabel($nama_tabel) {
    global $conn;
    $result = $conn->query("SHOW TABLES LIKE '$nama_tabel'");
    return $result->num_rows > 0;
}

// Fungsi untuk buat tabel jika belum ada
function buatTabelJikaBelumAda() {
    global $conn;
    
    // 1. Tabel users
    if (!cekTabel('users')) {
        $sql = "CREATE TABLE users (
            id INT PRIMARY KEY AUTO_INCREMENT,
            username VARCHAR(50) UNIQUE NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            nama_lengkap VARCHAR(100),
            kelas VARCHAR(20),
            nis VARCHAR(20),
            email VARCHAR(100),
            tanggal_daftar DATETIME DEFAULT CURRENT_TIMESTAMP,
            terakhir_login DATETIME,
            status ENUM('aktif', 'nonaktif') DEFAULT 'aktif'
        )";
        $conn->query($sql);
    }
    
    // 2. Tabel peminjaman
    if (!cekTabel('peminjaman')) {
        $sql = "CREATE TABLE peminjaman (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            buku_id INT NOT NULL,
            tanggal_pinjam DATE NOT NULL,
            tanggal_kembali DATE,
            status_peminjaman ENUM('dipinjam', 'dikembalikan', 'terlambat') DEFAULT 'dipinjam',
            denda INT DEFAULT 0,
            FOREIGN KEY (user_id) REFERENCES users(id),
            FOREIGN KEY (buku_id) REFERENCES buku(id)
        )";
        $conn->query($sql);
    }
    
    // 3. Tabel user_activity
    if (!cekTabel('user_activity')) {
        $sql = "CREATE TABLE user_activity (
            id INT PRIMARY KEY AUTO_INCREMENT,
            user_id INT NOT NULL,
            aktivitas VARCHAR(255),
            waktu DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id)
        )";
        $conn->query($sql);
    }
}

// Panggil fungsi untuk buat tabel
buatTabelJikaBelumAda();

// Fungsi untuk ambil data user
function getUserData($user_id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Fungsi untuk log aktivitas
function logActivity($user_id, $aktivitas) {
    global $conn;
    $stmt = $conn->prepare("INSERT INTO user_activity (user_id, aktivitas) VALUES (?, ?)");
    $stmt->bind_param("is", $user_id, $aktivitas);
    return $stmt->execute();
}

// Fungsi untuk update last login
function updateLastLogin($user_id) {
    global $conn;
    $stmt = $conn->prepare("UPDATE users SET terakhir_login = NOW() WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    return $stmt->execute();
}
?>