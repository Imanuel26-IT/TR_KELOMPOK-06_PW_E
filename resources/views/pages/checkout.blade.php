<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Toko Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FAF9F6; }
        h3 { font-family: 'Playfair Display', serif; }
        .card { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .btn-gold { background-color: #000000; color: white; border: none; }
        .btn-gold:hover { background-color: #252525; color: white; }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card p-4 p-md-5">
                    <h3 class="mb-4 text-center" style="color: #1A1A1A;">Data Pemesanan & Pembayaran</h3>

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <div class="alert text-center mb-4" style="background-color: #f8f5ee; border: 1px dashed #838383; color: #030303;">
                        Total Tagihan Anda<br>
                        <strong class="fs-3 text-dark">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>

                    <div class="p-3 mb-4 bg-light border">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-semibold">Data Pemesan</span>
                            <a href="{{ route('member.profil') }}" class="small text-dark">Ubah biodata</a>
                        </div>
                        <p class="mb-1"><span class="text-muted">Nama:</span> <strong>{{ $member->nama_lengkap }}</strong></p>
                        <p class="mb-1"><span class="text-muted">No. HP:</span> <strong>{{ $member->no_telepon }}</strong></p>
                        <p class="mb-0"><span class="text-muted">Alamat:</span> <strong>{{ $member->alamat }}</strong></p>
                    </div>

                    <form method="POST" action="{{ route('checkout.proses') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label text-muted fw-semibold">Metode Pembayaran</label>
                            <select name="metode_pembayaran" class="form-select" required>
                                <option value="Transfer Bank BCA" @selected(old('metode_pembayaran') === 'Transfer Bank BCA')>Transfer Bank BCA</option>
                                <option value="GoPay" @selected(old('metode_pembayaran') === 'GoPay')>GoPay</option>
                                <option value="ShopeePay" @selected(old('metode_pembayaran') === 'ShopeePay')>ShopeePay</option>
                                <option value="Kartu Kredit" @selected(old('metode_pembayaran') === 'Kartu Kredit')>Kartu Kredit</option>
                                <option value="COD" @selected(old('metode_pembayaran') === 'COD')>Cash on Delivery (COD)</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-gold w-100 rounded-pill py-3 fw-bold fs-5 shadow-sm">Selesaikan Pembayaran</button>
                        <a href="{{ route('keranjang.index') }}" class="btn btn-link text-muted w-100 text-decoration-none mt-2">Batal dan kembali ke keranjang</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Validasi Input Angka dan Konfirmasi Pembayaran
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            if (!confirm('Apakah data alamat dan pesanan Anda sudah benar? Klik OK untuk memproses pembayaran.')) {
                e.preventDefault();
            }
        });
    });
    </script>
</body>
</html>
