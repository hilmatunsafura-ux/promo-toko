<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Promo Toko</title>
    @include('partials.style')
</head>
<body>
<div class="lg-wrap">
    <div class="lg">
        <div class="lg-brand"><span class="wm">Promo<em>Toko</em></span><p>Manajemen diskon dan promosi toko</p></div>
        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('[data-eye]').forEach(b => b.onclick = () => {
        const i = document.getElementById(b.dataset.eye);
        i.type = i.type === 'password' ? 'text' : 'password';
        b.querySelector('i').className = i.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
</script>
</body>
</html>
