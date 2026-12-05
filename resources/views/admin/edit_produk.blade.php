<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk & Stok - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-4 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Edit Data & Tambah Stok</h4>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('admin.produk.update', $produk->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">Merk</label>
                                <input type="text" name="merk" class="form-control" value="{{ old('merk', $produk->merk) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Parfum</label>
                                <input type="text" name="nama_parfum" class="form-control" value="{{ old('nama_parfum', $produk->nama_parfum) }}" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Harga (Rp)</label>
                                    <input type="number" name="harga" class="form-control" value="{{ old('harga', (int)$produk->harga) }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label text-success fw-bold">Update Stok (pcs)</label>
                                    <input type="number" name="stok" class="form-control border-success" value="{{ old('stok', $produk->stok) }}" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kategori</label>
                                <select name="kategori" class="form-select">
                                    @php $kat = old('kategori', $produk->kategori); @endphp
                                    <option value="Reguler" {{ $kat === 'Reguler' ? 'selected' : '' }}>Reguler</option>
                                    <option value="Best Seller" {{ $kat === 'Best Seller' ? 'selected' : '' }}>Best Seller</option>
                                    <option value="New Release" {{ $kat === 'New Release' ? 'selected' : '' }}>New Release</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Deskripsi Aroma</label>
                                <textarea name="deskripsi" class="form-control" rows="3" required>{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Foto Produk (Biarkan kosong jika tidak diganti)</label>
                                <input type="file" name="gambar" class="form-control" accept="image/*">
                                <small class="text-muted">Foto saat ini: {{ $produk->gambar_url }}</small>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const inputGambar = document.querySelector('input[name="gambar"]');
        if (inputGambar) {
            const previewImg = document.createElement('img');
            previewImg.style.cssText = 'max-width: 150px; display: none; margin-top: 10px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); object-fit: cover;';
            inputGambar.parentNode.appendChild(previewImg);

            inputGambar.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImg.src = e.target.result;
                        previewImg.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewImg.style.display = 'none';
                }
            });
        }
    });
    </script>
</body>
</html>
