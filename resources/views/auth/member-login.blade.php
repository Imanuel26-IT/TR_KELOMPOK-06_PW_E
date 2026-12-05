<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Member - Tomorrow Parfum</title>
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
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h1 class="h4 text-center fw-bold">LOGIN MEMBER</h1>
                        <p class="text-muted small text-center mb-4">Masuk untuk mulai berbelanja.</p>

                        @if(session('warning'))
                            <div class="alert alert-warning">{{ session('warning') }}</div>
                        @endif
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        @if($errors->any())
                            <div class="alert alert-danger">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('member.login.post') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus autocomplete="email">
                            </div>
                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <input id="password" name="password" type="password" class="form-control" required autocomplete="current-password">
                            </div>
                            <button type="submit" class="btn btn-black w-100 py-2 fw-semibold">MASUK</button>
                        </form>

                        <p class="text-center small mt-4 mb-0">Belum punya akun? <a href="{{ route('member.register') }}">Daftar</a></p>
                        <p class="text-center small mt-3 mb-0"><a href="{{ route('home') }}" class="text-secondary">Kembali ke toko</a></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
