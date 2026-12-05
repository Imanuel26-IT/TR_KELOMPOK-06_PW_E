<?php
include '../config/koneksi.php';

// 1. Validasi keranjang
if (empty($_SESSION['keranjang'])) {
    header("Location: ../index.php");
    exit;
}

// 2. Hitung total belanja (1 baris dengan array_sum & arrow function)
$total = array_sum(array_map(fn($i) => $i['harga'] * $i['qty'], $_SESSION['keranjang']));

// 3. Auto-fill data form menggunakan Null Coalescing Operator (??)
$nama_default   = $_SESSION['pelanggan_nama'] ?? '';
$hp_default     = $_SESSION['pelanggan_hp'] ?? '';
$alamat_default = $_SESSION['pelanggan_alamat'] ?? '';

// 4. Proses Transaksi
if (isset($_POST['bayar'])) {
    // Sanitasi input POST sekaligus
    $input = array_map(fn($val) => mysqli_real_escape_string($conn, $val), $_POST);
    $kode_pesanan = "TP-" . strtoupper(substr(uniqid(), 7, 5));

    // Simpan data pelanggan ke sesi
    $_SESSION['pelanggan_nama']   = $input['nama_pelanggan'];
    $_SESSION['pelanggan_hp']     = $input['no_telepon'];
    $_SESSION['pelanggan_alamat'] = $input['alamat_pengiriman'];

    // Simpan Transaksi
    $sql = "INSERT INTO transaksi (kode_pesanan, nama_pelanggan, no_telepon, alamat_pengiriman, total_bayar, metode_pembayaran, status) 
            VALUES ('$kode_pesanan', '{$input['nama_pelanggan']}', '{$input['no_telepon']}', '{$input['alamat_pengiriman']}', '$total', '{$input['metode_pembayaran']}', 'pending')";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['id_transaksi_terakhir'] = mysqli_insert_id($conn);

        // Update stok produk
        foreach ($_SESSION['keranjang'] as $id => $item) {
            $qty = (int)$item['qty'];
            mysqli_query($conn, "UPDATE produk SET stok = stok - $qty WHERE id = '$id'");
        }

        header("Location: struk.php");
        exit;
    }

    echo "Gagal menyimpan transaksi: " . mysqli_error($conn);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Toko Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FAF9F6; }
        h3 { font-family: 'Playfair Display', serif; }
        .card { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-gold { background-color: #000000; color: white; border: none; }
        .btn-gold:hover { background-color: #252525; color: white; }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card p-4 p-md-5">
                    <h3 class="mb-4 text-center" style="color: #1A1A1A;">Data Pemesanan & Pembayaran</h3>
                    
                    <div class="alert text-center mb-4" style="background-color: #f8f5ee; border: 1px dashed #838383; color: #030303;">
                        Total Tagihan Anda<br>
                        <strong class="fs-3 text-dark">Rp <?php echo number_format($total, 0, ',', '.'); ?></strong>
                    </div>

                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">Nama Lengkap Penerima</label>
                            <input type="text" name="nama_pelanggan" class="form-control" placeholder="Contoh: Valen Linggi" value="<?php echo htmlspecialchars($nama_default); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">Nomor HP / WhatsApp</label>
                            <input type="tel" name="no_telepon" class="form-control" placeholder="Contoh: 081234567890" value="<?php echo htmlspecialchars($hp_default); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted fw-semibold">Alamat Lengkap Pengiriman</label>
                            <textarea name="alamat_pengiriman" class="form-control" rows="3" placeholder="Masukkan alamat lengkap pengiriman..." required><?php echo htmlspecialchars($alamat_default); ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-select" required>
                                <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                                <option value="GoPay">GoPay</option>
                                <option value="ShopeePay">ShopeePay</option>
                                <option value="Kartu Kredit">Kartu Kredit</option>
                                <option value="COD">Cash on Delivery (COD)</option>
                            </select>
                        </div>

                        <button type="submit" name="bayar" class="btn btn-gold w-100 rounded-pill py-3 fw-bold fs-5 shadow-sm">Selesaikan Pembayaran</button>
                        <a href="keranjang.php" class="btn btn-link text-muted w-100 text-decoration-none mt-2">Batal dan kembali ke keranjang</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
// Validasi Input Angka dan Konfirmasi Pembayaran
document.addEventListener("DOMContentLoaded", function() {
    const phoneInput = document.querySelector('input[name="no_telepon"]');
    phoneInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, ''); // Mencegah input selain angka
    });

    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        if(!confirm('Apakah data alamat dan pesanan Anda sudah benar? Klik OK untuk memproses pembayaran.')) {
            e.preventDefault(); // Membatalkan pengiriman form jika pengguna memilih 'Cancel'
        }
    });
});
</script>
</body>
</html>
