<?php
include '../config/koneksi.php';

// 1. Proteksi Halaman Admin
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// 2. Ambil data produk
$id   = $_GET['id'] ?? '';
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM produk WHERE id = '$id'"));

if (!$data) {
    echo "<script>alert('Produk tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// 3. Proses Update
if (isset($_POST['update'])) {
    // Sanitasi semua input POST sekaligus
    $in = array_map(fn($v) => mysqli_real_escape_string($conn, $v), $_POST);

    // Cek apakah ada upload foto baru
    $sql_gambar = "";
    if (!empty($_FILES['gambar']['name'])) {
        $nama_gambar = basename($_FILES['gambar']['name']);
        move_uploaded_file($_FILES['gambar']['tmp_name'], "../uploads/" . $nama_gambar);
        $sql_gambar = ", gambar_url = '$nama_gambar'";
    }

    // Satu query UPDATE dinamis (tidak perlu 2 query berbeda)
    $sql = "UPDATE produk SET 
            nama_parfum = '{$in['nama_parfum']}', 
            merk        = '{$in['merk']}', 
            harga       = '{$in['harga']}', 
            stok        = '{$in['stok']}', 
            kategori    = '{$in['kategori']}', 
            deskripsi   = '{$in['deskripsi']}'
            $sql_gambar 
            WHERE id = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data dan stok berhasil diperbarui!'); window.location='index.php';</script>";
        exit;
    }

    echo "Gagal query: " . mysqli_error($conn);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk & Stok - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Edit Data & Tambah Stok</h4>
                        
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Merk</label>
                                <input type="text" name="merk" class="form-control" value="<?php echo $data['merk']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Parfum</label>
                                <input type="text" name="nama_parfum" class="form-control" value="<?php echo $data['nama_parfum']; ?>" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Harga (Rp)</label>
                                    <input type="number" name="harga" class="form-control" value="<?php echo (int)$data['harga']; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-success fw-bold">Update Stok (pcs)</label>
                                    <input type="number" name="stok" class="form-control border-success" value="<?php echo $data['stok']; ?>" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select">
                                    <option value="Reguler" <?php if($data['kategori'] == 'Reguler') echo 'selected'; ?>>Reguler</option>
                                    <option value="Best Seller" <?php if($data['kategori'] == 'Best Seller') echo 'selected'; ?>>Best Seller</option>
                                    <option value="New Release" <?php if($data['kategori'] == 'New Release') echo 'selected'; ?>>New Release</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi Aroma</label>
                                <textarea name="deskripsi" class="form-control" rows="3" required><?php echo $data['deskripsi']; ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Foto Produk (Biarkan kosong jika tidak diganti)</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*">
                                <small class="text-muted">Foto saat ini: <?php echo $data['gambar_url']; ?></small>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="index.php" class="btn btn-secondary">Batal</a>
                                <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const inputGambar = document.querySelector('input[name="gambar"]');
    
    if (inputGambar) {
        const previewImg = document.createElement('img');
        previewImg.style.cssText = 'max-width: 150px; display: none; margin-top: 10px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); object-fit: cover;';
        inputGambar.parentNode.appendChild(previewImg);

        // Mendeteksi ketika admin memilih file gambar baru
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
