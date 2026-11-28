<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Promo Toko') | Promo Toko</title>
    @include('partials.style')
</head>
<body>
<header class="tb">
    <div class="tb-in">
        <a class="wm" href="{{ route('promo.index') }}">Promo<em>Toko</em></a>
        <nav class="tl">
            <a href="{{ route('produk.index') }}" class="{{ request()->routeIs('produk.*') ? 'on' : '' }}">Produk</a>
            <a href="{{ route('promo.index') }}" class="{{ request()->routeIs('promo.*') ? 'on' : '' }}">Diskon &amp; Promo</a>
            <a href="{{ route('kasir') }}" class="{{ request()->routeIs('kasir*') ? 'on' : '' }}">Kasir</a>
            <a href="{{ route('laporan') }}" class="{{ request()->routeIs('laporan') ? 'on' : '' }}">Laporan</a>
        </nav>
        <div class="tu">
            <span>{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-out">Keluar</button></form>
        </div>
    </div>
</header>

<div class="ph"><div class="ph-in">
    <div class="kick">@yield('kicker')</div>
    <h1>@yield('title')</h1>
    <p>@yield('sub')</p>
</div></div>

<main class="wrap">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle me-1"></i>Ada yang perlu diperbaiki:
            <ul class="mb-0 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
</main>
<div class="foot">Web Manajemen Diskon &amp; Promosi Toko</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
