<?php
include '../config/koneksi.php';

// Proteksi Halaman Admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Hapus data produk berdasarkan ID
    $query = mysqli_query($conn, "DELETE FROM produk WHERE id='$id'");
    
    if ($query) {
        echo "<script>alert('Produk berhasil dihapus!'); window.location='index.php';</script>";
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
} else {
    header("Location: index.php");
    exit;
}
?>
