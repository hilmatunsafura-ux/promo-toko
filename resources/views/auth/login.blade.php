@extends('layouts.auth')
@section('title', 'Masuk')
@section('content')
<div class="lg-card">
    <h2>Masuk ke akun</h2>
    @if(session('success'))<div class="alert alert-success py-2">{{ session('success') }}</div>@endif
    <form method="POST" action="{{ route('login.proses') }}" novalidate>
        @csrf
        <div class="mb-3">
            <label class="form-label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" autofocus required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <div class="input-group">
                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                <button class="btn btn-outline-secondary" type="button" data-eye="password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>
        <button class="btn btn-primary w-100 py-2">Masuk</button>
    </form>
    <div class="demo"><b>Akun contoh</b><br>Email: admin@toko.com<br>Password: admin123</div>
</div>
@endsection
