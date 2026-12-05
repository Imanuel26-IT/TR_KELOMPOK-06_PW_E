<?php
include '../config/koneksi.php';

$jumlah_keranjang = 0;
if (isset($_SESSION['keranjang'])) {
    foreach ($_SESSION['keranjang'] as $item) {
        $jumlah_keranjang += $item['qty'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat & Ketentuan - Tomorrow Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #ffffff; color: #000000; }
        .navbar-custom { background-color: #000000; padding: 15px 0; }
        .nav-link-custom { color: #ffffff; font-size: 0.85rem; margin-right: 15px; text-decoration: none; font-weight: 400; transition: 0.3s; }
        .nav-link-custom:hover { color: #cccccc; }
        .brand-text { color: #ffffff; font-weight: 700; letter-spacing: 1px; font-size: 1rem; text-decoration: none; }
        .section-title { font-weight: 800; font-size: 1.8rem; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 30px; }
        
        .content-box { line-height: 1.8; color: #333; font-size: 0.95rem; }
        .content-box h5 { font-weight: 700; margin-top: 25px; font-size: 1.1rem; }
        
        footer { background-color: #000000; color: #ffffff; padding: 60px 0 30px; font-size: 0.85rem; }
        .footer-heading { font-weight: 600; margin-bottom: 20px; letter-spacing: 1px; }
        footer ul { padding: 0; list-style: none; }
        footer ul li { margin-bottom: 10px; color: #cccccc; }
        .footer-logo { font-size: 2.5rem; font-weight: bold; line-height: 1; }
    </style>
</head>
<body>

    <nav class="navbar-custom d-none d-lg-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <a href="../index.php" class="nav-link-custom">Home</a>
                <a href="../index.php#our-product" class="nav-link-custom">Our Product</a>
                <a href="syarat_ketentuan.php" class="nav-link-custom border-bottom">Syarat & Ketentuan</a>
                <a href="kebijakan_privasi.php" class="nav-link-custom">Kebijakan & Privasi</a>
                
                <span class="text-secondary mx-3">|</span>
                <a href="keranjang.php" class="nav-link-custom">Cart (<?php echo $jumlah_keranjang; ?>)</a>
                <a href="../admin/login.php" class="nav-link-custom text-warning">Admin</a>
            </div>
            <div>
                <a href="../index.php" class="brand-text">TOMORROW PARFUM</a>
            </div>
        </div>
    </nav>

    <div class="container my-5 py-4">
        <h1 class="section-title text-center">SYARAT & KETENTUAN</h1>
        <div class="row justify-content-center">
            <div class="col-lg-9 content-box">
                <p>Selamat datang di platform resmi <strong>Tomorrow Parfum</strong>. Dengan mengakses, menjelajahi, dan melakukan transaksi di situs web kami, Anda dianggap telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan yang berlaku di bawah ini.</p>
                
                <h5>1. Ketentuan Umum Pemesanan</h5>
                <p>Seluruh produk parfum yang tertera di website kami tersedia sesuai dengan batas kuantitas stok sistem saat pemesanan berlangsung. Kami berhak membatalkan pesanan secara sepihak apabila terjadi kesalahan teknis pada sistem penulisan harga maupun ketersediaan stok fisik.</p>
                
                <h5>2. Kebijakan Pembayaran</h5>
                <p>Pelanggan diwajibkan menyelesaikan pembayaran sesuai dengan nominal total pesanan yang tertera pada invoice keranjang belanja melalui metode pembayaran yang disediakan.</p>
                
                <h5>3. Pengiriman & Retur Barang</h5>
                <p>Pesanan akan diproses maksimal 1x24 jam pada hari kerja setelah status pembayaran diverifikasi. Pengembalian barang hanya dapat diajukan jika kemasan botol parfum pecah atau varian pesanan tidak sesuai, dengan menyertakan bukti video <em>unboxing</em> lengkap tanpa potongan (cut).</p>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-3 mb-4 text-center text-md-start">
                    <div class="footer-logo">TP</div>
                    <div style="font-weight: 600; letter-spacing: 1px;">TOMORROW PARFUM</div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="footer-heading">CUSTOMER CARE</div>
                    <ul>
                        <li><span class="me-2">📞</span> 087805889380</li>
                        <li><span class="me-2">✉️</span> tomorrowparfum@gmail.com</li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="footer-heading">SOCIAL MEDIA</div>
                    <ul>
                        <li>@tomorrow.Indonesia</li>
                        <li>@tomorrow.Parfum</li>
                        <li>@tomorrow.Salatiga</li>
                    </ul>
                </div>
            </div>
        </div>

<script>
// Indikator Progress Membaca
document.addEventListener("DOMContentLoaded", function() {
    const progressBar = document.createElement('div');
    progressBar.style.cssText = 'position:fixed; top:0; left:0; height:4px; background:#000; z-index:9999; transition: width 0.2s;';
    document.body.appendChild(progressBar);

    window.addEventListener('scroll', () => {
        const scrollTop = document.documentElement.scrollTop;
        const scrollHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrollPercent = (scrollTop / scrollHeight) * 100;
        progressBar.style.width = scrollPercent + '%';
    });
});
</script>

    </footer>

</body>
</html>
