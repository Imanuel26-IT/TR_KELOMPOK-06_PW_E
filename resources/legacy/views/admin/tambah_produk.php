<?php
include '../config/koneksi.php';

// Proteksi Halaman Admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_parfum']);
    $merk      = mysqli_real_escape_string($conn, $_POST['merk']);
    $harga     = $_POST['harga'];
    $stok      = $_POST['stok'];
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    // Proses Upload Gambar
    $nama_gambar = $_FILES['gambar']['name'];
    $tmp_file    = $_FILES['gambar']['tmp_name'];
    $target_dir  = "../uploads/" . basename($nama_gambar);

    // Upload file gambar ke folder uploads
    if (move_uploaded_file($tmp_file, $target_dir)) {
        $query = "INSERT INTO produk (nama_parfum, merk, harga, stok, kategori, deskripsi, gambar_url) 
                  VALUES ('$nama', '$merk', '$harga', '$stok', '$kategori', '$deskripsi', '$nama_gambar')";
        
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Produk berhasil ditambahkan!'); window.location='index.php';</script>";
            exit;
        } else {
            echo "Gagal query: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Gagal mengupload gambar!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk Baru - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Tambah Produk Baru</h4>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Foto Produk</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Merk</label>
                                <input type="text" name="merk" class="form-control" placeholder="Contoh: Heaven Scent" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Parfum</label>
                                <input type="text" name="nama_parfum" class="form-control" placeholder="Contoh: God Of Love" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Harga (Rp)</label>
                                    <input type="number" name="harga" class="form-control" placeholder="185000" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Stok Awal</label>
                                    <input type="number" name="stok" class="form-control" placeholder="10" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option value="Reguler">Reguler</option>
                                    <option value="Best Seller">Best Seller</option>
                                    <option value="New Release">New Release</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi Aroma</label>
                                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan aroma dan wangi parfum ini..." required></textarea>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary">Batal</a>
                                <button type="submit" name="simpan" class="btn btn-primary">Simpan Produk</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
    // menambah gambar saat input gambar
document.addEventListener("DOMContentLoaded", function() {
    const inputGambar = document.querySelector('input[name="gambar"]');
    
    if (inputGambar) {
        
        const previewImg = document.createElement('img');
        previewImg.style.cssText = 'max-width: 150px; display: none; margin-top: 10px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); object-fit: cover;';
        inputGambar.parentNode.appendChild(previewImg);

        
        inputGambar.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    previewImg.style.display = 'block'; 
                }
                reader.readAsDataURL(file);
            } else {
                previewImg.style.display = 'none';
            }
        });
    }
});
</script>
</body>
</html>
