<?php
// generate-password.php
$password_baru = 'mtsin123jayamantap'; // ← GANTI DENGAN PASSWORD BARU YANG KAMU MAU
echo '<h3>Generate Password Hash</h3>';
echo 'Password baru kamu: <strong>' . $password_baru . '</strong><br><br>';
echo 'Hash untuk auth-check.php: <br>';
echo '<textarea style="width:100%;height:100px;font-family:monospace">' . 
     password_hash($password_baru, PASSWORD_DEFAULT) . 
     '</textarea>';
echo '<br><br><small>Copy teks dalam textarea di atas</small>';
?>