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
        .nav-link-active { border-bottom: 2px solid #ffffff; padding-bottom: 5px; }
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

    @include('partials.navbar', ['active' => 'syarat', 'jumlah_keranjang' => $jumlah_keranjang])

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

    @include('partials.footer')
</body>
</html>
