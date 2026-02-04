<?php
// user-sidebar.php
if (!isset($_SESSION['user_logged_in'])) {
    header('Location: user-login.php');
    exit;
}
?>
<!-- Sidebar untuk user dashboard -->
<div class="user-sidebar">
    <!-- Sidebar content seperti di user-dashboard.php -->
</div>