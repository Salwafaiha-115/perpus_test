<?php
// create-test.php
require_once 'config.php';

// Ambil user dan buku
$user = $conn->query("SELECT id FROM users LIMIT 1")->fetch_assoc();
$buku = $conn->query("SELECT id FROM buku WHERE status = 'tersedia' LIMIT 1")->fetch_assoc();

if($user && $buku) {
    // Insert data telat
    $conn->query("INSERT INTO peminjaman (user_id, buku_id, tanggal_pinjam, status_peminjaman) 
                  VALUES ({$user['id']}, {$buku['id']}, DATE_SUB(NOW(), INTERVAL 10 DAY), 'dipinjam')");
    
    // Update buku
    $conn->query("UPDATE buku SET status = 'dipinjam' WHERE id = {$buku['id']}");
    
    // Update otomatis jadi terlambat
    $conn->query("UPDATE peminjaman SET status_peminjaman = 'terlambat' 
                  WHERE status_peminjaman = 'dipinjam' 
                  AND DATE_ADD(tanggal_pinjam, INTERVAL 7 DAY) < NOW()");
    
    echo "✅ Data test berhasil dibuat!<br>";
    echo "<a href='admin-telat.php'>👉 KLIK DI SINI UNTUK LIHAT LAPORAN</a>";
} else {
    echo "❌ Tidak ada user atau buku untuk test";
}
?>