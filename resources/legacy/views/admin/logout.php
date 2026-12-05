<?php
include '../config/koneksi.php';

// Hapus session admin
unset($_SESSION['admin']);
unset($_SESSION['admin_nama']);

// Arahkan kembali ke halaman login
header("Location: login.php");
exit;
?>
