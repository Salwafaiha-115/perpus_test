<?php
// update-all-books.php
require_once 'auth-check.php';
checkAdminLogin();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Validasi input
$status_all = $_POST['status_all'] ?? '';
$stok_all = intval($_POST['stok_all'] ?? 0);

if (empty($status_all)) {
    http_response_code(400);
    echo json_encode(['error' => 'Data tidak lengkap']);
    exit;
}

// Update SEMUA buku di database
$sql = "UPDATE buku SET status = ?, stok = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status_all, $stok_all);

if ($stmt->execute()) {
    // Log aktivitas
    $log_message = date('Y-m-d H:i:s') . " - Admin mengubah SEMUA buku menjadi status: $status_all, stok: $stok_all\n";
    @file_put_contents('admin_logs.txt', $log_message, FILE_APPEND);
    
    header('Location: admin-status.php?success=1&message=all');
    exit;
} else {
    echo "Error: " . $conn->error;
    exit;
}
?>