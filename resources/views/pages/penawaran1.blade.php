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

    @include('partials.navbar', ['jumlah_keranjang' => $jumlah_keranjang])

    <!-- CONTENT PENAWARAN 1 -->
    <div class="container my-5 py-4">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4 mb-md-0">
                <img src="{{ asset('assets/GambarLogo/bannerKiri.jpg') }}" class="w-100 shadow" alt="Promo 1" onerror="this.src='https://via.placeholder.com/600x600/000/fff?text=Gambar+Penawaran+1'">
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
                <a href="{{ route('home') }}#our-product" class="btn-black">BELANJA SEKARANG</a>
            </div>
        </div>
    </div>

    @include('partials.footer')

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const bannerImg = document.querySelector('.col-md-6 img');
        if (bannerImg) {
            bannerImg.style.opacity = '0';
            bannerImg.style.transform = 'scale(0.95)';
            bannerImg.style.transition = 'all 1.2s ease-out';

            setTimeout(() => {
                bannerImg.style.opacity = '1';
                bannerImg.style.transform = 'scale(1)';
            }, 200);
        }
    });
    </script>
</body>
</html>
