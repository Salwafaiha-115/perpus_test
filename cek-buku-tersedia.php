<?php
// cek-buku-tersedia.php
include 'config.php';

echo "<h3>Cek Buku yang TERSEDIA untuk Dipinjam</h3>";

// Query sama seperti di pinjam-buku.php
$query = "SELECT COUNT(*) as total FROM buku WHERE status = 'tersedia' AND stok > 0";
$result = $conn->query($query);
$row = $result->fetch_assoc();

echo "Total buku dengan status='tersedia' AND stok>0: <strong>" . $row['total'] . "</strong> buku<br><br>";

// Tampilkan 5 contoh
$books = $conn->query("SELECT id, judul, stok, status FROM buku WHERE status = 'tersedia' AND stok > 0 LIMIT 5");
if ($books->num_rows > 0) {
    echo "<h4>Contoh 5 buku tersedia:</h4>";
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Judul</th><th>Stok</th><th>Status</th></tr>";
    while($row = $books->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars(mb_substr($row['judul'], 0, 50)) . "...</td>";
        echo "<td>" . $row['stok'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ Tidak ada buku yang memenuhi kriteria!<br>";
    
    // Cek apa masalahnya
    echo "<h4>Analisis Data:</h4>";
    
    $result = $conn->query("SELECT COUNT(*) as total FROM buku WHERE status = 'tersedia'");
    $row = $result->fetch_assoc();
    echo "- Buku dengan status='tersedia': " . $row['total'] . "<br>";
    
    $result = $conn->query("SELECT COUNT(*) as total FROM buku WHERE stok > 0");
    $row = $result->fetch_assoc();
    echo "- Buku dengan stok>0: " . $row['total'] . "<br>";
    
    $result = $conn->query("SELECT COUNT(*) as total FROM buku WHERE status != 'tersedia'");
    $row = $result->fetch_assoc();
    echo "- Buku dengan status BUKAN 'tersedia': " . $row['total'] . "<br>";
    
    $result = $conn->query("SELECT COUNT(*) as total FROM buku WHERE stok = 0");
    $row = $result->fetch_assoc();
    echo "- Buku dengan stok=0: " . $row['total'] . "<br>";
}

echo "<hr>";

// Link test
echo "<h3>Test:</h3>";
echo "<a href='pinjam-buku.php' target='_blank'>🔗 Buka pinjam-buku.php</a><br>";
echo "<a href='fix-status-buku.php'>🔄 Fix Status Buku (klik jika perlu)</a>";
?>