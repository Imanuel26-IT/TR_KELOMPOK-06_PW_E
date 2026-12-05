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

    @include('partials.navbar', ['active' => 'home', 'jumlah_keranjang' => $jumlah_keranjang])

    <!-- HERO BANNER -->
    <div class="w-100" style="background-color: #000;">
        <img src="{{ asset('assets/GambarLogo/tomorrow_bg.jpg') }}" alt="Tomorrow Parfum" class="w-100" style="height: auto; display: block;" onerror="this.src='https://via.placeholder.com/1200x500/000/fff?text=Tomorrow+Parfum'">
    </div>

    <div class="container mt-5">
        @if(session('error'))
            <div class="alert alert-danger rounded-0">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success rounded-0">{{ session('success') }}</div>
        @endif

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <a href="{{ route('penawaran') }}">
                    <img src="{{ asset('assets/GambarLogo/bannerKiri.jpg') }}" class="w-100 shadow-sm" alt="Promo 1" style="transition: 0.3s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'" onerror="this.src='https://via.placeholder.com/600x400/000/fff?text=Penawaran+1'">
                </a>
            </div>
            <div class="col-md-6">
                <a href="{{ route('penawaran2') }}">
                    <img src="{{ asset('assets/GambarLogo/bannerKanan.jpg') }}" class="w-100 shadow-sm" alt="Promo 2" style="transition: 0.3s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'" onerror="this.src='https://via.placeholder.com/600x400/eee/000?text=Penawaran+2'">
                </a>
            </div>
        </div>

        <div class="row justify-content-center mb-5" id="our-product">
            <div class="col-md-6">
                <form method="GET" action="{{ route('home') }}" class="d-flex border-bottom border-dark pb-2">
                    <input class="form-control border-0 shadow-none text-center rounded-0" type="text" name="cari" value="{{ $search }}" placeholder="SEARCH PRODUCTS...">
                </form>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-5 mb-5">
            @forelse($produk as $row)
                @php
                    $gambar = !empty($row->gambar_url)
                        ? asset('uploads/' . $row->gambar_url)
                        : 'https://via.placeholder.com/400x500/eee/999?text=No+Image';
                @endphp
                <div class="col">
                    <div class="card card-custom h-100 text-center">
                        <a href="{{ route('produk.show', $row->id) }}" class="text-decoration-none text-dark">
                            <img src="{{ $gambar }}" class="product-img mb-3" alt="{{ $row->nama_parfum }}" onerror="this.src='https://via.placeholder.com/400x500/eee/999?text=No+Image'">
                            <p class="mb-1 text-uppercase text-muted" style="font-size: 0.8rem; letter-spacing: 1px;">{{ $row->merk }}</p>
                            <h5 class="mb-2 fw-bold" style="font-size: 1.1rem;">{{ $row->nama_parfum }}</h5>
                            <p class="fw-bold mb-3">Rp {{ number_format($row->harga, 0, ',', '.') }}</p>
                        </a>
                        <div class="mt-auto px-3 pb-3">
                            @if($row->stok > 0)
                                @if(session('member_id'))
                                    <form action="{{ route('keranjang.tambah') }}" method="POST" class="d-flex">
                                        @csrf
                                        <input type="hidden" name="id_produk" value="{{ $row->id }}">
                                        <input type="number" name="qty" class="form-control rounded-0 text-center me-2" value="1" min="1" max="{{ $row->stok }}" style="width: 60px; border: 1px solid #000;">
                                        <button type="submit" class="btn btn-black flex-grow-1">ADD TO CART</button>
                                    </form>
                                @else
                                    <a href="{{ route('member.login') }}" class="btn btn-black w-100">LOGIN UNTUK BELI</a>
                                @endif
                            @else
                                <button disabled class="btn btn-secondary w-100 rounded-0">SOLD OUT</button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">Produk tidak ditemukan.</p>
                </div>
            @endforelse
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

    @include('partials.footer')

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
    </script>
</body>
</html>
