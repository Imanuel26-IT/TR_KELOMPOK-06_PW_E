<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Member - Tomorrow Parfum</title>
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
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h1 class="h4 text-center fw-bold">DAFTAR MEMBER</h1>
                        <p class="text-muted small text-center mb-4">Buat akun untuk berbelanja di Tomorrow Parfum.</p>

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('member.register.post') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                <input id="nama_lengkap" name="nama_lengkap" type="text" class="form-control" value="{{ old('nama_lengkap') }}" required autocomplete="name">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" name="email" type="email" class="form-control" value="{{ old('email') }}" required autocomplete="email">
                            </div>
                            <div class="mb-3">
                                <label for="no_telepon" class="form-label">No. Telepon</label>
                                <input id="no_telepon" name="no_telepon" type="tel" class="form-control" value="{{ old('no_telepon') }}" required autocomplete="tel">
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat Lengkap</label>
                                <textarea id="alamat" name="alamat" class="form-control" rows="3" required autocomplete="street-address">{{ old('alamat') }}</textarea>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <input id="password" name="password" type="password" class="form-control" minlength="6" required autocomplete="new-password">
                            </div>
                            <div class="mb-4">
                                <label for="konfirmasi_password" class="form-label">Konfirmasi Password</label>
                                <input id="konfirmasi_password" name="konfirmasi_password" type="password" class="form-control" minlength="6" required autocomplete="new-password">
                            </div>
                            <button type="submit" class="btn btn-black w-100 py-2 fw-semibold">DAFTAR</button>
                        </form>

                        <p class="text-center small mt-4 mb-0">Sudah punya akun? <a href="{{ route('member.login') }}">Login</a></p>
                        <p class="text-center small mt-3 mb-0"><a href="{{ route('home') }}" class="text-secondary">Kembali ke toko</a></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
