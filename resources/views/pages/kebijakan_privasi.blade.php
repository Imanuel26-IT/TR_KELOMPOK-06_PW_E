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

    @include('partials.navbar', ['active' => 'kebijakan', 'jumlah_keranjang' => $jumlah_keranjang])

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

    @include('partials.footer')
</body>
</html>
