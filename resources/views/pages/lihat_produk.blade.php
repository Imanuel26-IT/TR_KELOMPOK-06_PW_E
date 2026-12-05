<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $produk->nama_parfum }} - Tomorrow Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root { --bg-color: #FAF9F6; --primary: #1A1A1A; --gold: #060505; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-color); color: var(--primary); }
        h1, h2, h3, .navbar-brand { font-family: 'Playfair Display', serif; font-weight: 700; }
        .navbar { background-color: var(--primary) !important; padding: 15px 0; }
        .btn-gold { background-color: var(--gold); color: white; border: none; }
        .btn-gold:hover { background-color: #313131; color: white; }
        .img-detail { width: 100%; height: 500px; object-fit: cover; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
    </style>
</head>
<body>
    @php
        $gambar = !empty($produk->gambar_url)
            ? asset('uploads/' . $produk->gambar_url)
            : 'https://via.placeholder.com/500x600/eee/999?text=No+Image';
    @endphp

    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-5">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand text-decoration-none fs-4">TOMORROW PARFUM</a>
            <div class="ms-auto d-flex align-items-center">
                <a href="{{ route('keranjang.index') }}" class="btn btn-outline-light rounded-pill px-4">🛒 Keranjang ({{ $jumlah_keranjang }})</a>
            </div>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="row align-items-center">
            <div class="col-md-5 mb-4 mb-md-0">
                <img src="{{ $gambar }}" class="img-detail" alt="{{ $produk->nama_parfum }}" onerror="this.src='https://via.placeholder.com/500x600/eee/999?text=No+Image'">
            </div>
            <div class="col-md-7 ps-md-5">
                <a href="{{ route('home') }}" class="text-decoration-none text-muted mb-3 d-inline-block">← Kembali ke Katalog</a>
                <p class="text-uppercase mb-2 mt-2" style="color: var(--gold); letter-spacing: 2px; font-weight: 500;">{{ $produk->merk }}</p>
                <h1 class="display-5 mb-3 text-dark">{{ $produk->nama_parfum }}</h1>
                <h3 class="fw-bold mb-4" style="color: var(--primary);">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h3>

                <hr style="border-color: #ddd;">

                <h5 class="mt-4 mb-3" style="font-family: 'Poppins', sans-serif; font-weight: 500;">Deskripsi Aroma</h5>
                <p class="text-muted mb-4" style="line-height: 1.8; font-size: 1.05rem;">
                    {!! nl2br(e($produk->deskripsi)) !!}
                </p>

                <div class="p-4 rounded" style="background-color: #fff; border: 1px solid #eee;">
                    @if ($produk->stok > 0)
                        <p class="text-muted mb-3">Stok Tersedia: <strong class="text-dark">{{ $produk->stok }} botol</strong></p>
                        @if(session('member_id'))
                            <form action="{{ route('keranjang.tambah') }}" method="POST" class="d-flex align-items-center">
                                @csrf
                                <input type="hidden" name="id_produk" value="{{ $produk->id }}">
                                <div class="me-3">
                                    <input type="number" name="qty" class="form-control text-center rounded-pill" value="1" min="1" max="{{ $produk->stok }}" style="width: 90px; height: 50px; font-size: 1.1rem; border: 2px solid var(--gold);">
                                </div>
                                <button type="submit" class="btn btn-gold flex-grow-1 rounded-pill py-3 fw-bold fs-5 shadow-sm">Tambahkan ke Keranjang</button>
                            </form>
                        @else
                            <a href="{{ route('member.login') }}" class="btn btn-gold w-100 rounded-pill py-3 fw-bold">Login member untuk membeli</a>
                            <p class="text-center small mt-3 mb-0">Belum punya akun? <a href="{{ route('member.register') }}">Daftar member</a></p>
                        @endif
                    @else
                        <div class="alert alert-danger mb-0 text-center fw-bold">Mohon maaf, produk ini sedang habis (Sold Out).</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
    // Efek Zoom pada Gambar Produk
    document.addEventListener("DOMContentLoaded", function() {
        const img = document.querySelector('.img-detail');
        if (img) {
            img.style.transition = 'transform 0.4s ease';
            img.addEventListener('mouseover', () => img.style.transform = 'scale(1.03)');
            img.addEventListener('mouseout', () => img.style.transform = 'scale(1)');
        }
    });
    </script>
</body>
</html>
