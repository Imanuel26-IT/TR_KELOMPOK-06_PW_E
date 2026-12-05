<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penawaran Spesial 2 - Tomorrow Parfum</title>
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

    <div class="container my-5 py-4">
        <div class="row flex-column-reverse flex-md-row align-items-center">
            <div class="col-md-6 pe-md-5 mt-4 mt-md-0">
                <p class="text-muted text-uppercase" style="letter-spacing: 2px;">Offline Store Experience</p>
                <h1 class="section-title mb-4">Kunjungi Toko Kami</h1>
                <p class="text-muted mb-4" style="line-height: 1.8;">
                    Rasakan sensasi langsung mencoba seluruh varian Tomorrow Parfum di offline store kami. Dapatkan konsultasi langsung untuk menemukan signature scent yang paling cocok dengan kepribadian Anda. Tersedia penawaran khusus bundling dan tester eksklusif hanya bagi pengunjung toko offline.
                </p>
                <div class="p-4 border mb-5" style="background-color: #f9f9f9;">
                    <h5 class="fw-bold mb-2">Lokasi Tomorrow Parfum</h5>
                    <p class="text-muted mb-0">Jl. Bukit Soka No. 123, FTI Salatiga, Jawa Tengah.<br>Buka Setiap Hari: 09.00 - 21.00 WIB</p>
                </div>
                <a href="{{ route('home') }}#our-product" class="btn-black">LIHAT KATALOG ONLINE</a>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('assets/GambarLogo/bannerKanan.jpg') }}" class="w-100 shadow" alt="Promo 2" onerror="this.src='https://via.placeholder.com/600x600/eee/000?text=Gambar+Penawaran+2'">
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
