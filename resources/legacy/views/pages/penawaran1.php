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
    <title>Penawaran Spesial 1 - Tomorrow Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #ffffff; color: #000000; }
        .navbar-custom { background-color: #000000; padding: 15px 0; }
        .nav-link-custom { color: #ffffff; font-size: 0.85rem; margin-right: 15px; text-decoration: none; font-weight: 400; transition: 0.3s; }
        .nav-link-custom:hover { color: #cccccc; }
        .brand-text { color: #ffffff; font-weight: 700; letter-spacing: 1px; font-size: 1rem; text-decoration: none; }
        .section-title { font-weight: 800; font-size: 2rem; letter-spacing: 1px; text-transform: uppercase; }
        
        .btn-black { background-color: #000; color: #fff; border-radius: 0; border: 1px solid #000; padding: 12px 30px; font-weight: 600; text-decoration: none; transition: 0.3s;}
        .btn-black:hover { background-color: #333; color: #fff; }
        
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

    <!-- CONTENT PENAWARAN 1 -->
    <div class="container my-5 py-4">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="../assets/GambarLogo/bannerKiri.jpg" class="w-100 shadow" alt="Promo 1" onerror="this.src='https://via.placeholder.com/600x600/000/fff?text=Gambar+Penawaran+1'">
            </div>
            <div class="col-md-6 ps-md-5">
                <p class="text-muted text-uppercase" style="letter-spacing: 2px;">Exclusive Offer</p>
                <h1 class="section-title mb-4">Goddess of Heaven Ultimate</h1>
                <p class="text-muted mb-4" style="line-height: 1.8;">
                    Temukan pesona sejati Anda dengan koleksi terbatas kami. Diformulasikan khusus dengan bahan-bahan premium untuk menciptakan aroma yang berkelas dan tahan lama. Penawaran spesial ini hadir untuk memberikan pengalaman keharuman mewah yang tidak terlupakan setiap harinya.
                </p>
                <ul class="text-muted mb-5" style="line-height: 1.8;">
                    <li>✔ Promo berlaku selama persediaan masih ada.</li>
                    <li>✔ Ketahanan ekstra hingga 12 jam.</li>
                    <li>✔ Gratis ongkos kirim ke seluruh pulau Jawa.</li>
                </ul>
                <a href="../index.php#our-product" class="btn-black">BELANJA SEKARANG</a>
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
   
// Efek Transisi
document.addEventListener("DOMContentLoaded", function() {
    const bannerImg = document.querySelector('.col-md-6 img');
    bannerImg.style.opacity = '0';
    bannerImg.style.transform = 'scale(0.95)';
    bannerImg.style.transition = 'all 1.2s ease-out';
    
    setTimeout(() => {
        bannerImg.style.opacity = '1';
        bannerImg.style.transform = 'scale(1)';
    }, 200);
});
</script>
    </footer>

</body>
</html>
