<?php
include '../config/koneksi.php';

// Proteksi Halaman Admin: Jika belum login, wajib login dulu
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil semua data produk dari database
$result = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Toko Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navbar Admin Sederhana -->
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">Admin Panel - Toko Parfum</span>
            <div class="d-flex align-items-center text-white">
                <span class="me-3 small">Halo, <strong><?php echo $_SESSION['admin_nama']; ?></strong></span>
                <a href="../index.php" target="_blank" class="btn btn-sm btn-outline-light me-2">Lihat Toko</a>
                <a href="logout.php" class="btn btn-sm btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Manajemen Produk & Stok Parfum</h5>
                    <a href="tambah_produk.php" class="btn btn-success">+ Tambah Produk Baru</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th width="50">ID</th>
                                <th width="80">Foto</th>
                                <th>Merk</th>
                                <th>Nama Parfum</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Kategori</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td>
                                    <?php if (!empty($row['gambar_url'])): ?>
                                        <img src="../uploads/<?php echo $row['gambar_url']; ?>" alt="Foto" width="50" height="50" style="object-fit:cover; border-radius:5px;">
                                    <?php else: ?>
                                        <span class="text-muted small">No Foto</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $row['merk']; ?></td>
                                <td class="fw-semibold"><?php echo $row['nama_parfum']; ?></td>
                                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge <?php echo ($row['stok'] > 5) ? 'bg-primary' : 'bg-danger'; ?> fs-6">
                                        <?php echo $row['stok']; ?> pcs
                                    </span>
                                </td>
                                <td><span class="badge bg-secondary"><?php echo $row['kategori']; ?></span></td>
                                <td>
                                    <a href="edit_produk.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit / Stok</a>
                                    <a href="hapus_produk.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus produk ini?');">Hapus</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Membuat kolom input pencarian secara dinamis di sebelah tombol "Tambah Produk"
    const headerContainer = document.querySelector('.card-body .d-flex');
    const searchBox = document.createElement('input');
    searchBox.type = 'text';
    searchBox.placeholder = '🔍 Cari nama/merk parfum...';
    searchBox.className = 'form-control w-auto ms-auto me-3 shadow-sm';
    
    headerContainer.insertBefore(searchBox, headerContainer.lastElementChild);

    // Fitur filter
    const barisTabel = document.querySelectorAll('tbody tr');
    searchBox.addEventListener('keyup', function(e) {
        const kataKunci = e.target.value.toLowerCase();
        
        barisTabel.forEach(baris => {
            const teksBaris = baris.textContent.toLowerCase();
            // Tampilkan baris jika cocok, sembunyikan jika tidak cocok
            baris.style.display = teksBaris.includes(kataKunci) ? '' : 'none';
        });
    });
});
</script>
</body>
</html>
