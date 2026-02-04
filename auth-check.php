<?php
// auth-check.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Password yang di-hash (password default: admin123)
$HASHED_PASSWORD = '$2y$10$X6JWzWLXeeDufqz2HTS5IueEDOnSZe.uv0VnjR6dNMfO7zlCm99iq'; // MtsPerpus@2024

function checkAdminLogin() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        header('Location: login.php');
        exit;
    }
}

function verifyPassword($inputPassword) {
    global $HASHED_PASSWORD;
    return password_verify($inputPassword, $HASHED_PASSWORD);
}
?>