<?php
include 'config/koneksi.php';

// Fitur Pencarian Produk
$search = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : "";
if ($search != "") {
    $produk = mysqli_query($conn, "SELECT * FROM produk WHERE nama_parfum LIKE '%$search%' OR merk LIKE '%$search%'");
} else {
    $produk = mysqli_query($conn, "SELECT * FROM produk");
}

// Menghitung jumlah item dalam keranjang belanja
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
    <title>Home - Tomorrow Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #ffffff; color: #000000; }
        .navbar-custom { background-color: #000000; padding: 15px 0; }
        .nav-link-custom { color: #ffffff; font-size: 0.85rem; margin-right: 15px; text-decoration: none; font-weight: 400; transition: 0.3s; }
        .nav-link-custom:hover { color: #cccccc; }
        .nav-link-active { border-bottom: 2px solid #ffffff; padding-bottom: 5px; }
        .brand-text { color: #ffffff; font-weight: 700; letter-spacing: 1px; font-size: 1rem; text-decoration: none; }
        .section-title { font-weight: 800; font-size: 1.8rem; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 30px; }
        .product-img { height: 350px; object-fit: cover; width: 100%; border: 1px solid #f0f0f0; }
        .card-custom { border: none; border-radius: 0; background: #fff; }
        .btn-black { background-color: #000; color: #fff; border-radius: 0; border: 1px solid #000; }
        .btn-black:hover { background-color: #333; color: #fff; }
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
                <a href="index.php" class="nav-link-custom nav-link-active">Home</a>
                <a href="#our-product" class="nav-link-custom">Our Product</a>
                <a href="pages/syarat_ketentuan.php" class="nav-link-custom">Syarat & Ketentuan</a>
                <a href="pages/kebijakan_privasi.php" class="nav-link-custom">Kebijakan & Privasi</a>
                
                <span class="text-secondary mx-3">|</span>
                <a href="pages/keranjang.php" class="nav-link-custom">Cart (<?php echo $jumlah_keranjang; ?>)</a>
                <a href="admin/login.php" class="nav-link-custom text-warning">Admin</a>
            </div>
            <div>
                <a href="index.php" class="brand-text">TOMORROW PARFUM</a>
            </div>
        </div>
    </nav>

    <!-- HERO BANNER -->
    <div class="w-100" style="background-color: #000;">
        <img src="assets/GambarLogo/tomorrow_bg.jpg" alt="Tomorrow Parfum" class="w-100" style="height: auto; display: block;" onerror="this.src='https://via.placeholder.com/1200x500/000/fff?text=Tomorrow+Parfum'">
    </div>

    <div class="container mt-5">
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <a href="pages/penawaran1.php">
                    <img src="assets/GambarLogo/bannerKiri.jpg" class="w-100 shadow-sm" alt="Promo 1" style="transition: 0.3s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'" onerror="this.src='https://via.placeholder.com/600x400/000/fff?text=Penawaran+1'">
                </a>
            </div>
            <div class="col-md-6">
                <a href="pages/penawaran2.php">
                    <img src="assets/GambarLogo/bannerKanan.jpg" class="w-100 shadow-sm" alt="Promo 2" style="transition: 0.3s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'" onerror="this.src='https://via.placeholder.com/600x400/eee/000?text=Penawaran+2'">
                </a>
            </div>
        </div>
        
        <div class="row justify-content-center mb-5" id="our-product">
            <div class="col-md-6">
                <form method="GET" class="d-flex border-bottom border-dark pb-2">
                    <input class="form-control border-0 shadow-none text-center rounded-0" type="text" name="cari" value="<?php echo htmlspecialchars($search); ?>" placeholder="SEARCH PRODUCTS...">
                </form>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-5 mb-5">
            <?php while($row = mysqli_fetch_assoc($produk)){ 
                $gambar = !empty($row['gambar_url']) ? "uploads/".$row['gambar_url'] : "https://via.placeholder.com/400x500/eee/999?text=No+Image";
            ?>
                <div class="col">
                    <div class="card card-custom h-100 text-center">
                        <a href="pages/lihat_produk.php?id=<?php echo $row['id']; ?>" class="text-decoration-none text-dark">
                            <img src="<?php echo $gambar; ?>" class="product-img mb-3" alt="<?php echo $row['nama_parfum']; ?>" onerror="this.src='https://via.placeholder.com/400x500/eee/999?text=No+Image'">
                            <p class="mb-1 text-uppercase text-muted" style="font-size: 0.8rem; letter-spacing: 1px;"><?php echo $row['merk']; ?></p>
                            <h5 class="mb-2 fw-bold" style="font-size: 1.1rem;"><?php echo $row['nama_parfum']; ?></h5>
                            <p class="fw-bold mb-3">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
                        </a>
                        <div class="mt-auto px-3 pb-3">
                            <?php if($row['stok'] > 0){ ?>
                                <form action="pages/keranjang.php" method="POST" class="d-flex">
                                    <input type="hidden" name="id_produk" value="<?php echo $row['id']; ?>">
                                    <input type="hidden" name="nama" value="<?php echo $row['nama_parfum']; ?>">
                                    <input type="hidden" name="harga" value="<?php echo $row['harga']; ?>">
                                    <input type="hidden" name="gambar" value="../<?php echo $gambar; ?>">
                                    <input type="number" name="qty" class="form-control rounded-0 text-center me-2" value="1" min="1" max="<?php echo $row['stok']; ?>" style="width: 60px; border: 1px solid #000;">
                                    <button type="submit" name="add_to_cart" class="btn btn-black flex-grow-1">ADD TO CART</button>
                                </form>
                            <?php } else { ?>
                                <button disabled class="btn btn-secondary w-100 rounded-0">SOLD OUT</button>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>

        <div class="mt-5 pt-5 mb-5 border-top">
            <h2 class="text-center section-title">ABOUT US</h2>
            <div class="row mt-4">
                <div class="col-md-6 px-4">
                    <p class="text-muted" style="line-height: 1.8;">Tomorrow Parfum adalah toko parfum lokal yang telah berdiri dari tahun 2026. Kita memiliki dua pertanyaan besar saat itu, "Apakah kita bisa dengan mudah membeli parfum lokal dengan harga yang bisa dibeli seluruh rakyat Indonesia?"</p>
                </div>
                <div class="col-md-6 px-4">
                    <p class="text-muted" style="line-height: 1.8;">Sejak saat itu, Tomorrow Parfum terus menjual parfum dengan aroma yang sangat disukai banyak orang dengan harga terjangkau.</p>
                </div>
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
// Efek Animasi Fade-in pada Kartu Produk saat di-scroll
document.addEventListener("DOMContentLoaded", function() {
    const cards = document.querySelectorAll('.card-custom');
    cards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'all 0.6s ease-out';
    });
    
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });
    
    cards.forEach(card => observer.observe(card));
});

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
