<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Promo') | Promo Toko</title>
    @include('partials.style')
</head>
<body>
<header class="pub-top">
    <div class="container d-flex align-items-center gap-3" style="max-width:1200px">
        <a class="brand-pub" href="{{ route('toko') }}"><span class="logo"><i class="bi bi-tags-fill"></i></span>Promo<b>Toko</b></a>
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-outline-primary btn-sm ms-auto">Ke Beranda</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm ms-auto"><i class="bi bi-person-lock"></i> Masuk Petugas</a>
        @endauth
    </div>
</header>
<main class="container pub-main">@yield('content')</main>
<footer class="pub-foot">Promo Toko &middot; Harga dan stok dapat berubah sewaktu-waktu.</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
