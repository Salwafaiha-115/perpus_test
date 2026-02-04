<?php
// debug.php - save di folder yang sama dengan admin-telat.php
session_start();
require_once 'config.php'; // atau database-init.php

echo "<h2>DEBUG LAPORAN KETERLAMBATAN</h2>";

// 1. Cek session admin
echo "1. Session Admin: ";
if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    echo "✅ LOGIN ADMIN OK<br>";
} else {
    echo "❌ BELUM LOGIN ADMIN<br>";
}

// 2. Cek koneksi database
echo "2. Koneksi Database: ";
if($conn) {
    echo "✅ TERHUBUNG<br>";
} else {
    echo "❌ GAGAL KONEK<br>";
}

// 3. Cek tabel peminjaman
echo "3. Cek Tabel Peminjaman: ";
$check_table = $conn->query("SHOW TABLES LIKE 'peminjaman'");
if($check_table->num_rows > 0) {
    echo "✅ TABEL ADA<br>";
} else {
    echo "❌ TABEL TIDAK ADA<br>";
}

// 4. Cek data terlambat
echo "4. Data Terlambat di Database: ";
$query_telat = "SELECT COUNT(*) as total FROM peminjaman WHERE status_peminjaman = 'terlambat'";
$result = $conn->query($query_telat);
if($result) {
    $data = $result->fetch_assoc();
    echo "<strong>{$data['total']}</strong> data<br>";
    
    // Tampilkan detail jika ada
    if($data['total'] > 0) {
        $detail = $conn->query("SELECT u.nama_lengkap, b.judul, p.tanggal_pinjam FROM peminjaman p 
                               JOIN users u ON p.user_id = u.id 
                               JOIN buku b ON p.buku_id = b.id 
                               WHERE p.status_peminjaman = 'terlambat' LIMIT 5");
        echo "<ul>";
        while($row = $detail->fetch_assoc()) {
            echo "<li>{$row['nama_lengkap']} - {$row['judul']} ({$row['tanggal_pinjam']})</li>";
        }
        echo "</ul>";
    }
} else {
    echo "❌ QUERY GAGAL: " . $conn->error . "<br>";
}

// 5. Cek query utama dari admin-telat.php
echo "<h3>5. Test Query dari admin-telat.php:</h3>";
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

$test_result = $conn->query($sql);
if($test_result) {
    echo "✅ Query berhasil, jumlah baris: <strong>" . $test_result->num_rows . "</strong><br>";
    
    if($test_result->num_rows > 0) {
        echo "<table border='1' cellpadding='5'><tr>
                <th>Nama</th><th>Kelas</th><th>Jumlah Buku</th><th>Hari Telat</th><th>Denda</th>
              </tr>";
        while($row = $test_result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['nama_lengkap']}</td>
                <td>{$row['kelas']}</td>
                <td>{$row['jumlah_buku_telat']}</td>
                <td>{$row['hari_terlambat_terbanyak']}</td>
                <td>Rp " . number_format($row['total_denda'], 0, ',', '.') . "</td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "⚠️ Query berhasil tapi hasil KOSONG<br>";
    }
} else {
    echo "❌ Query GAGAL: " . $conn->error . "<br>";
}

// 6. Buat data test otomatis
echo "<h3>6. Buat Data Test (klik link):</h3>";
echo "<a href='create-test.php' style='background:red;color:white;padding:10px;text-decoration:none'>
    🚨 BUAT DATA TEST TERLAMBAT
</a>";

$conn->close();
?>