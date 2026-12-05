<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Member - Tomorrow Parfum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .card, .form-control, .btn { border-radius: 0; }
        .btn-black { background: #000; color: #fff; }
        .btn-black:hover { background: #333; color: #fff; }
    </style>
</head>
<body>
    <main class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h4 fw-bold mb-0">PROFIL SAYA</h1>
            <a href="{{ route('home') }}" class="text-secondary">Kembali ke toko</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            <div class="col-lg-5">

                <section class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h2 class="h6 fw-bold mb-3">Edit Biodata</h2>
                        <form method="POST" action="{{ route('member.profil.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                <input id="nama_lengkap" name="nama_lengkap" type="text" class="form-control" value="{{ old('nama_lengkap', $member->nama_lengkap) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $member->email) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="no_telepon" class="form-label">No. Telepon</label>
                                <input id="no_telepon" name="no_telepon" type="tel" class="form-control" value="{{ old('no_telepon', $member->no_telepon) }}" required>
                            </div>
                            <div class="mb-4">
                                <label for="alamat" class="form-label">Alamat Lengkap</label>
                                <textarea id="alamat" name="alamat" class="form-control" rows="3" required>{{ old('alamat', $member->alamat) }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-black w-100 py-2 fw-semibold">SIMPAN BIODATA</button>
                        </form>
                    </div>
                </section>

                <section class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h6 fw-bold mb-3">Ganti Password</h2>
                        <form method="POST" action="{{ route('member.password.update') }}">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label for="password_lama" class="form-label">Password Lama</label>
                                <input id="password_lama" name="password_lama" type="password" class="form-control" required autocomplete="current-password">
                            </div>
                            <div class="mb-3">
                                <label for="password_baru" class="form-label">Password Baru</label>
                                <input id="password_baru" name="password_baru" type="password" class="form-control" minlength="6" required autocomplete="new-password">
                            </div>
                            <div class="mb-4">
                                <label for="konfirmasi_baru" class="form-label">Konfirmasi Password Baru</label>
                                <input id="konfirmasi_baru" name="konfirmasi_baru" type="password" class="form-control" minlength="6" required autocomplete="new-password">
                            </div>
                            <button type="submit" class="btn btn-outline-dark w-100 py-2 fw-semibold">GANTI PASSWORD</button>
                        </form>
                    </div>
                </section>
            </div>

            <div class="col-lg-7">
                <section class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h6 fw-bold mb-3">Pesanan Saya</h2>

                        @forelse($pesanan as $trx)
                            @php
                                [$statusText, $badgeClass] = match($trx->status) {
                                    'diproses' => ['Paket Sedang Diantar', 'bg-info text-dark'],
                                    'selesai'  => ['Paket Sudah Sampai', 'bg-success'],
                                    'batal'    => ['Pesanan Dibatalkan', 'bg-danger'],
                                    default    => ['Menunggu Konfirmasi', 'bg-warning text-dark'],
                                };
                                $items = $detailPesanan->get($trx->id, collect());
                            @endphp
                            <div class="border p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                    <div>
                                        <strong>{{ $trx->kode_pesanan ?? '#00'.$trx->id }}</strong>
                                        @if(!empty($trx->notif_user))
                                            <span class="badge bg-danger ms-1">Baru diperbarui</span>
                                        @endif
                                        <div class="text-muted small">
                                            {{ $trx->tanggal ? \Carbon\Carbon::parse($trx->tanggal)->format('d M Y, H:i') : '-' }} • {{ $trx->metode_pembayaran }}
                                        </div>
                                    </div>
                                    <span class="badge {{ $badgeClass }}">{{ $statusText }}</span>
                                </div>

                                @if($items->isNotEmpty())
                                    <ul class="list-unstyled small text-muted mb-2">
                                        @foreach($items as $item)
                                            <li>• {{ $item->nama_parfum }} ({{ $item->qty }}x) — Rp {{ number_format($item->subtotal, 0, ',', '.') }}</li>
                                        @endforeach
                                    </ul>
                                @endif

                                <div class="small fw-semibold">
                                    Total: Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                                </div>
                            </div>
                        @empty
                            <p class="text-muted small mb-0">Belum ada pesanan. Yuk mulai belanja parfum favoritmu!</p>
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </main>
</body>
</html>
