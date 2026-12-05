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
    <title>Kebijakan & Privasi - Tomorrow Parfum</title>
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

    <!-- NAVBAR -->
    <nav class="navbar-custom d-none d-lg-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <a href="../index.php" class="nav-link-custom">Home</a>
                <a href="../index.php#our-product" class="nav-link-custom">Our Product</a>
                <a href="syarat_ketentuan.php" class="nav-link-custom">Syarat & Ketentuan</a>
                <a href="kebijakan_privasi.php" class="nav-link-custom border-bottom">Kebijakan & Privasi</a>
                
                <span class="text-secondary mx-3">|</span>
                <a href="keranjang.php" class="nav-link-custom">Cart (<?php echo $jumlah_keranjang; ?>)</a>
                <a href="../admin/login.php" class="nav-link-custom text-warning">Admin</a>
            </div>
            <div>
                <a href="../index.php" class="brand-text">TOMORROW PARFUM</a>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container my-5 py-4">
        <h1 class="section-title text-center">KEBIJAKAN & PRIVASI</h1>
        <div class="row justify-content-center">
            <div class="col-lg-9 content-box">
                <p>Di <strong>Tomorrow Parfum</strong>, kami menghargai privasi Anda dan berkomitmen untuk melindungi data pribadi yang Anda percayakan kepada kami saat melakukan pemesanan parfum.</p>
                
                <h5>1. Pengumpulan Informasi Pelanggan</h5>
                <p>Kami hanya mengumpulkan data dasar pembeli yang dimasukkan saat proses <em>checkout</em> pesanan, yaitu: Nama Lengkap, Nomor Kontak / WhatsApp, dan Alamat Lengkap Pengiriman tujuan.</p>
                
                <h5>2. Penggunaan Informasi</h5>
                <p>Informasi yang Anda berikan semata-mata digunakan untuk kepentingan pemrosesan transaksi pesanan, pengiriman barang oleh pihak ekspedisi, serta pembuatan tanda bukti struk belanja Anda.</p>
                
                <h5>3. Keamanan Data Pelanggan</h5>
                <p>Kami tidak akan memperjualbelikan atau mendistribusikan data pembeli kepada pihak luar tanpa persetujuan Anda, kecuali diperlukan untuk memenuhi proses pengiriman produk.</p>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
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
