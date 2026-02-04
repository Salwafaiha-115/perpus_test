<?php
// update-status.php
require_once 'auth-check.php';
checkAdminLogin();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

// Validasi input
$buku_id = intval($_POST['buku_id'] ?? 0);
$status = $_POST['status'] ?? '';
$stok = intval($_POST['stok'] ?? 0);

if ($buku_id <= 0 || empty($status)) {
    http_response_code(400);
    echo json_encode(['error' => 'Data tidak lengkap']);
    exit;
}

// Update ke database
$sql = "UPDATE buku SET status = ?, stok = ? WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sii", $status, $stok, $buku_id);

if ($stmt->execute()) {
    header('Location: admin-status.php?success=1');
    exit;
} else {
    echo "Error: " . $conn->error;
    exit;
}
?>