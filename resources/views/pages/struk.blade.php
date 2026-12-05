<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembelian - Toko Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FAF9F6; }
        .struk-card {
            border: 2px solid #383838;
            border-radius: 10px;
            background: #fff;
        }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5 d-flex justify-content-center">
        <div class="struk-card shadow-sm p-4 p-md-5 text-center" style="max-width: 480px; width: 100%;">
            <h2 style="font-family: 'Playfair Display', serif; color: #1A1A1A;">Tomorrow Parfum</h2>
            <p class="text-muted small mb-3">FTI • Salatiga<br>Jl. Bukit Soka No. 123</p>
            <hr class="border-secondary mb-3" style="border-top: 1px dashed;">

            <div class="text-start mb-3 small">
                <p class="mb-1"><strong>Kode Pesanan:</strong> {{ !empty($transaksi->kode_pesanan) ? $transaksi->kode_pesanan : '#00' . $transaksi->id }}</p>
                <p class="mb-1"><strong>Tanggal:</strong> {{ $transaksi->tanggal ? \Carbon\Carbon::parse($transaksi->tanggal)->format('d M Y, H:i') : now()->format('d M Y, H:i') }}</p>
                <p class="mb-1"><strong>Nama Pelanggan:</strong> {{ $transaksi->nama_pelanggan }}</p>
                <p class="mb-1"><strong>No. Telepon:</strong> {{ $transaksi->no_telepon }}</p>
                <p class="mb-1"><strong>Alamat Kirim:</strong> {!! nl2br(e($transaksi->alamat_pengiriman)) !!}</p>
                <p class="mb-1"><strong>Pembayaran:</strong> {{ $transaksi->metode_pembayaran }}</p>
            </div>

            <div class="text-start mb-4 small">
                <p class="fw-bold mb-2">Rincian Pesanan</p>
                @foreach($items as $item)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <span>{{ $item->nama_parfum }} × {{ $item->qty }}</span>
                        <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="alert mb-4" style="background-color: #1A1A1A; color: white;">
                <span class="d-block small text-white-50">TOTAL DIBAYAR</span>
                <h4 class="mb-0 fw-bold">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</h4>
            </div>

            <span class="badge bg-success py-2 px-4 rounded-pill mb-4 fs-6">Transaksi Berhasil</span>
            <p class="small text-muted mb-4">Terima kasih atas pesanan Anda. Aroma eksklusif ini akan segera dikirimkan ke alamat Anda.</p>

            <button onclick="window.print()" class="btn btn-outline-dark w-100 rounded-pill mb-2">Cetak Resi</button>
            <a href="{{ route('home') }}" class="btn btn-dark w-100 rounded-pill" style="background-color: #202020; border: none;">Kembali ke Beranda</a>
        </div>
    </div>

    <script>
    // Animasi Struk Keluar
    document.addEventListener("DOMContentLoaded", function() {
        const strukCard = document.querySelector('.struk-card');

        strukCard.style.opacity = '0';
        strukCard.style.transform = 'translateY(-30px)';
        strukCard.style.transition = 'all 0.7s ease-out';

        setTimeout(() => {
            strukCard.style.opacity = '1';
            strukCard.style.transform = 'translateY(0)';
        }, 150);
    });
    </script>
</body>
</html>
