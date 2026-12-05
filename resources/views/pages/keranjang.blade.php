<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - Toko Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Poppins:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FAF9F6; color: #1A1A1A; }
        h2 { font-family: 'Playfair Display', serif; }
        .table { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .table thead { background-color: #1A1A1A; color: #fff; }
        .btn-gold { background-color: #C5A880; color: white; border: none; }
        .btn-gold:hover { background-color: #b09368; color: white; }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <h2 class="mb-4 text-center">Keranjang Belanja</h2>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('warning'))
            <div class="alert alert-warning">{{ session('warning') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="p-2">
            <form method="POST" action="{{ route('keranjang.update') }}">
                @csrf
                <table class="table align-middle text-center">
                    <thead>
                        <tr>
                            <th width="15%">Produk</th>
                            <th width="35%">Nama Parfum</th>
                            <th width="20%">Harga Satuan</th>
                            <th width="10%">Qty</th>
                            <th width="20%">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $id => $item)
                            <tr>
                                <td>
                                    <img src="{{ $item['gambar'] }}" class="rounded" style="width: 60px; height: 80px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/60x80/eee/999?text=No+Image'">
                                </td>
                                <td class="fw-bold">
                                    <a href="{{ route('produk.show', $item['id']) }}" class="text-dark text-decoration-none">{{ $item['nama'] }}</a>
                                </td>
                                <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                <td>
                                    <input type="number" name="qty_update[{{ $id }}]" value="{{ $item['qty'] }}" min="0" max="{{ $item['stok_max'] }}" class="form-control text-center mx-auto" style="width: 70px;">
                                </td>
                                <td class="text-success fw-bold">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted py-4">Keranjang masih kosong. Mulai temukan aroma favoritmu!</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="table-light fs-5">
                            <td colspan="4" class="text-end fw-bold">Total Pembayaran :</td>
                            <td class="text-success fw-bold">Rp {{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>

                <div class="d-flex justify-content-between mt-4 align-items-center">
                    <a href="{{ route('home') }}" class="btn btn-outline-dark rounded-pill px-4">← Lanjut Belanja</a>
                    <div>
                        @if ($total > 0)
                            <button type="submit" class="btn btn-dark rounded-pill px-4 me-2">Simpan Perubahan</button>
                            <button type="submit" formaction="{{ route('keranjang.kosongkan') }}" formmethod="POST" class="btn btn-danger rounded-pill px-4 me-2 btn-kosongkan">Kosongkan</button>
                            <a href="{{ route('checkout.index') }}" class="btn btn-gold rounded-pill px-5 fw-bold">Checkout</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
    // Konfirmasi Kosongkan Keranjang
    document.addEventListener("DOMContentLoaded", function() {
        const btnKosongkan = document.querySelector('.btn-kosongkan');
        if (btnKosongkan) {
            btnKosongkan.addEventListener('click', function(e) {
                if (!confirm('Anda yakin ingin membuang semua barang dari keranjang belanja?')) {
                    e.preventDefault();
                }
            });
        }
    });
    </script>
</body>
</html>
