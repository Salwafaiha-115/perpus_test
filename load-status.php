<?php
// load-status.php
include 'config.php';

function loadBukuStatus() {
    global $conn;
    $data = [
        'populer' => [],
        'materi' => []
    ];
    
    // 1. Buku Populer (4 buku acak) - TAMBAH ISBN
    $result = $conn->query("SELECT id, judul, penulis, penerbit, ISBN, status, stok FROM buku ORDER BY RAND() LIMIT 4");
    $counter = 1;
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            if ($counter > 4) break;
            $data['populer'][$counter] = [
                'judul' => $row['judul'],
                'penulis' => $row['penulis'],
                'penerbit' => $row['penerbit'],
                'ISBN' => $row['ISBN'],
                'status' => $row['status'],
                'stok' => $row['stok']
            ];
            $counter++;
        }
    }
    
    // 2. Materi Ajar (6 buku) - TAMBAH ISBN
    $result = $conn->query("SELECT id, judul, penulis, penerbit, ISBN, status, stok FROM buku WHERE kategori IN ('Bahasa', 'IPS', 'Ilmu agama') LIMIT 6");
    $counter = 1;
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            if ($counter > 6) break;
            $data['materi'][$counter] = [
                'judul' => $row['judul'],
                'penulis' => $row['penulis'],
                'penerbit' => $row['penerbit'],
                'ISBN' => $row['ISBN'],
                'status' => $row['status'],
                'stok' => $row['stok']
            ];
            $counter++;
        }
    }
    
    return $data;
}
?>