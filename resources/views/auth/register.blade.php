@extends('layouts.auth')
@section('title', 'Daftar')
@section('content')
<h3 class="mb-1">Buat akun</h3>
<p class="text-muted mb-4">Daftar untuk mulai mengelola promo.</p>

<form method="POST" action="{{ route('register.proses') }}" novalidate>
    @csrf
    <div class="mb-3">
        <label class="form-label" for="name">Nama lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" autofocus required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <div class="input-group">
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
            <button class="btn btn-outline-secondary" type="button" data-eye="password" aria-label="Tampilkan password"><i class="bi bi-eye"></i></button>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <div class="mb-4">
        <label class="form-label" for="password2">Ulangi password</label>
        <input id="password2" type="password" name="password_confirmation" class="form-control" required>
    </div>
    <button class="btn btn-primary w-100 py-2">Daftar</button>
</form>
<p class="text-center mt-4 mb-0 small">Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold">Masuk</a></p>
@endsection
