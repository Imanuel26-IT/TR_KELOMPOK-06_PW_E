<?php
// Koneksi ke Database MySQL (Laragon)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_toko_parfum";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

// Mulai session agar keranjang & status login admin bisa tersimpan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
