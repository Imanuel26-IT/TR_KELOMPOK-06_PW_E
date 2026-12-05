<?php
include '../config/koneksi.php';

// Inisialisasi session keranjang jika belum ada (PHP 7.4+)
$_SESSION['keranjang'] ??= [];

// Helper ringkas untuk mengambil stok produk
function get_stok($conn, $id) {
    $res = mysqli_query($conn, "SELECT stok FROM produk WHERE id = '$id'");
    return (int)(mysqli_fetch_assoc($res)['stok'] ?? 0);
}

// 1. TAMBAH KE KERANJANG
if (isset($_POST['add_to_cart'])) {
    $id        = $_POST['id_produk'];
    $input_qty = (int)$_POST['qty'];
    $stok      = get_stok($conn, $id);
    
    // Hitung total qty (qty sekarang + qty baru)
    $qty_sekarang = $_SESSION['keranjang'][$id]['qty'] ?? 0;
    $total_qty    = $qty_sekarang + $input_qty;

    if ($total_qty > $stok) {
        echo "<script>alert('Gagal! Jumlah melebihi sisa stok di toko.'); window.location='keranjang.php';</script>";
        exit;
    }

    // Jika produk baru, buat strukturnya; jika sudah ada, cukup update qty
    if (!isset($_SESSION['keranjang'][$id])) {
        $_SESSION['keranjang'][$id] = [
            'id'     => $id,
            'nama'   => $_POST['nama'],
            'harga'  => $_POST['harga'],
            'gambar' => $_POST['gambar'],
            'qty'    => $total_qty
        ];
    } else {
        $_SESSION['keranjang'][$id]['qty'] = $total_qty;
    }

    header("Location: keranjang.php");
    exit;
}

// 2. UPDATE QTY LANGSUNG DI KERANJANG
if (isset($_POST['update_qty'])) {
    foreach ($_POST['qty_update'] as $id => $new_qty) {
        $new_qty = (int)$new_qty;
        $stok    = get_stok($conn, $id);

        if ($new_qty <= 0) {
            unset($_SESSION['keranjang'][$id]);
        } elseif ($new_qty <= $stok) {
            $_SESSION['keranjang'][$id]['qty'] = $new_qty;
        } else {
            $_SESSION['keranjang'][$id]['qty'] = $stok;
            echo "<script>alert('Beberapa jumlah dikembalikan ke batas maksimal stok.');</script>";
        }
    }
}

// 3. KOSONGKAN KERANJANG
if (isset($_GET['kosongkan'])) {
    unset($_SESSION['keranjang']);
    header("Location: keranjang.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Keranjang - Toko Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FAF9F6; color: #1A1A1A; }
        h2 { font-family: 'Playfair Display', serif; }
        .table { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .table thead { background-color: #1A1A1A; color: #fff; }
        .btn-gold { background-color: #C5A880; color: white; border: none; }
        .btn-gold:hover { background-color: #b09368; color: white; }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <h2 class="mb-4 text-center">Keranjang Belanja</h2>
        <div class="p-2">
            <!-- Form untuk Update Kuantitas -->
            <form method="POST" action="keranjang.php">
                <table class="table align-middle text-center">
                    <thead>
                        <tr>
                            <th width="15%">Produk</th>
                            <th width="35%">Nama Parfum</th>
                            <th width="20%">Harga Satuan</th>
                            <th width="10%">Qty</th>
                            <th width="20%">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total = 0;
                        if (!empty($_SESSION['keranjang'])) {
                            foreach ($_SESSION['keranjang'] as $id => $item) {
                                $subtotal = $item['harga'] * $item['qty'];
                                $total += $subtotal;
                                $cek = mysqli_query($conn, "SELECT stok FROM produk WHERE id='$id'");
                                $cek_stok = mysqli_fetch_assoc($cek);
                                $stok_max = $cek_stok ? $cek_stok['stok'] : 0;
                        ?>
                            <tr>
                                <td><img src="<?php echo $item['gambar']; ?>" class="rounded" style="width: 60px; height: 80px; object-fit: cover;"></td>
                                <td class="fw-bold"><a href="lihat_produk.php?id=<?php echo $item['id']; ?>" class="text-dark text-decoration-none"><?php echo $item['nama']; ?></a></td>
                                <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <input type="number" name="qty_update[<?php echo $id; ?>]" value="<?php echo $item['qty']; ?>" min="0" max="<?php echo $stok_max; ?>" class="form-control text-center mx-auto" style="width: 70px;">
                                </td>
                                <td class="text-success fw-bold">Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                            </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-muted py-4'>Keranjang masih kosong. Mulai temukan aroma favoritmu!</td></tr>";
                        }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-light fs-5">
                            <td colspan="4" class="text-end fw-bold">Total Pembayaran :</td>
                            <td class="text-success fw-bold">Rp <?php echo number_format($total, 0, ',', '.'); ?></td>
                        </tr>
                    </tfoot>
                </table>
                
                <div class="d-flex justify-content-between mt-4 align-items-center">
                    <a href="../index.php" class="btn btn-outline-dark rounded-pill px-4">← Lanjut Belanja</a>
                    <div>
                        <?php if ($total > 0): ?>
                            <button type="submit" name="update_qty" class="btn btn-dark rounded-pill px-4 me-2">Simpan Perubahan</button>
                        <?php endif; ?>
                        <a href="keranjang.php?kosongkan=1" class="btn btn-danger rounded-pill px-4 me-2">Kosongkan</a>
                        <?php if ($total > 0): ?>
                            <a href="checkout.php" class="btn btn-gold rounded-pill px-5 fw-bold">Checkout</a>
                        <?php endif; ?>
                    </div>
                </div>
            </form>
        </div>
    </div>

<script>
// Konfirmasi Kosongkan Keranjang
document.addEventListener("DOMContentLoaded", function() {
    const btnKosongkan = document.querySelector('a.btn-danger');
    if (btnKosongkan) {
        btnKosongkan.addEventListener('click', function(e) {
            if (!confirm('Anda yakin ingin membuang semua barang dari keranjang belanja?')) {
                e.preventDefault();
            }
        });
    }
});
</script>
</body>
</html>
