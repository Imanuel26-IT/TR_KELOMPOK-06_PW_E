<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center flex-wrap">
            <a href="{{ route('home') }}" class="nav-link-custom {{ ($active ?? '') === 'home' ? 'nav-link-active' : '' }}">Home</a>
            <a href="{{ route('home') }}#our-product" class="nav-link-custom">Our Product</a>
            <a href="{{ route('syarat') }}" class="nav-link-custom {{ ($active ?? '') === 'syarat' ? 'nav-link-active' : '' }}">Syarat & Ketentuan</a>
            <a href="{{ route('kebijakan') }}" class="nav-link-custom {{ ($active ?? '') === 'kebijakan' ? 'nav-link-active' : '' }}">Kebijakan & Privasi</a>

            <span class="text-secondary mx-3 d-none d-sm-inline">|</span>
            <a href="{{ route('keranjang.index') }}" class="nav-link-custom">Cart ({{ $jumlah_keranjang ?? 0 }})</a>
            @if(session('member_id'))
                <a href="{{ route('member.profil') }}" class="nav-link-custom position-relative d-inline-block">
                    {{ session('member_nama') }}
                    @if(!empty($adaNotifPesanan))
                        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger rounded-circle" title="Ada pembaruan status pesanan"></span>
                    @endif
                </a>
                <form action="{{ route('member.logout') }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin logout?');">
                    @csrf
                    <button type="submit" class="nav-link-custom btn btn-link p-0 border-0">Logout</button>
                </form>
            @else
                <a href="{{ route('member.login') }}" class="nav-link-custom">Login</a>
                <a href="{{ route('member.register') }}" class="nav-link-custom">Daftar</a>
            @endif
            <a href="{{ route('admin.login') }}" class="nav-link-custom text-warning">Admin</a>
        </div>
        <div>
            <a href="{{ route('home') }}" class="brand-text">TOMORROW PARFUM</a>
        </div>
    </div>
</nav>
