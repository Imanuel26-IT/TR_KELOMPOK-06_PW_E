<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - Toko Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand fw-bold">Admin Panel - Toko Parfum</span>
            <div class="d-flex align-items-center text-white">
                <span class="me-3 small">Halo, <strong>{{ session('admin_nama', 'Admin') }}</strong></span>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-outline-light me-2">Lihat Toko</a>
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin logout dari panel admin?');">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h5 class="fw-bold mb-0">Manajemen Produk & Stok Parfum</h5>
                    <a href="{{ route('admin.produk.create') }}" class="btn btn-success">+ Tambah Produk Baru</a>
                </div>

                <div class="table-responsive">
                    <table id="tabel-produk" class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th width="50">ID</th>
                                <th width="80">Foto</th>
                                <th>Merk</th>
                                <th>Nama Parfum</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Kategori</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produk as $row)
                            <tr>
                                <td>{{ $row->id }}</td>
                                <td>
                                    @if(!empty($row->gambar_url))
                                        <img src="{{ asset('uploads/' . $row->gambar_url) }}" alt="Foto" width="50" height="50" style="object-fit:cover; border-radius:5px;">
                                    @else
                                        <span class="text-muted small">No Foto</span>
                                    @endif
                                </td>
                                <td>{{ $row->merk }}</td>
                                <td class="fw-semibold">{{ $row->nama_parfum }}</td>
                                <td>Rp {{ number_format($row->harga, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $row->stok > 5 ? 'bg-primary' : 'bg-danger' }} fs-6">
                                        {{ $row->stok }} pcs
                                    </span>
                                </td>
                                <td><span class="badge bg-secondary">{{ $row->kategori }}</span></td>
                                <td>
                                    <a href="{{ route('admin.produk.edit', $row->id) }}" class="btn btn-sm btn-warning">Edit / Stok</a>
                                    <form action="{{ route('admin.produk.destroy', $row->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">Belum ada data produk.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm border-0 mb-5">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Daftar Transaksi Masuk (Pesanan User)</h5>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Kode</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Produk Dibeli</th>
                                <th>Total & Pembayaran</th>
                                <th>Status</th>
                                <th width="200">Ubah Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksi ?? [] as $trx)
                            @php
                                $badgeClass = match($trx->status) {
                                    'diproses' => 'bg-info text-dark',
                                    'selesai'  => 'bg-success',
                                    'batal'    => 'bg-danger',
                                    default    => 'bg-warning text-dark',
                                };
                                $items = ($detailTransaksi ?? collect())->get($trx->id, collect());
                            @endphp
                            <tr>
                                <td class="fw-bold">{{ $trx->kode_pesanan ?? '#00'.$trx->id }}</td>
                                <td class="small">{{ $trx->tanggal ? \Carbon\Carbon::parse($trx->tanggal)->format('d M Y, H:i') : '-' }}</td>
                                <td class="small">
                                    <strong>{{ $trx->nama_pelanggan }}</strong><br>
                                    {{ $trx->no_telepon }}<br>
                                    <span class="text-muted">{{ $trx->alamat_pengiriman }}</span>
                                </td>
                                <td class="small">
                                    @forelse($items as $item)
                                        <div>• {{ $item->nama_parfum }} ({{ $item->qty }}x)</div>
                                    @empty
                                        <span class="text-muted">-</span>
                                    @endforelse
                                </td>
                                <td class="small">
                                    <strong>Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</strong><br>
                                    <span class="text-muted">{{ $trx->metode_pembayaran }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $badgeClass }}">{{ ucfirst($trx->status) }}</span>
                                </td>
                                <td>
                                    <form action="{{ route('admin.transaksi.status', $trx->id) }}" method="POST" class="d-flex gap-1">
                                        @csrf
                                        @method('PUT')
                                        <select name="status" class="form-select form-select-sm">
                                            <option value="pending" {{ $trx->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="diproses" {{ $trx->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                                            <option value="selesai" {{ $trx->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                            <option value="batal" {{ $trx->status === 'batal' ? 'selected' : '' }}>Batal</option>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada transaksi masuk.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const headerContainer = document.querySelector('.card-body .d-flex');
        const searchBox = document.createElement('input');
        searchBox.type = 'text';
        searchBox.placeholder = '🔍 Cari nama/merk parfum...';
        searchBox.className = 'form-control w-auto ms-auto me-3 shadow-sm';

        headerContainer.insertBefore(searchBox, headerContainer.lastElementChild);

        const barisTabel = document.querySelectorAll('#tabel-produk tbody tr');
        searchBox.addEventListener('keyup', function(e) {
            const kataKunci = e.target.value.toLowerCase();

            barisTabel.forEach(baris => {
                const teksBaris = baris.textContent.toLowerCase();
                baris.style.display = teksBaris.includes(kataKunci) ? '' : 'none';
            });
        });
    });
    </script>
</body>
</html>
