@extends('layouts.app')
@section('kicker', 'Fitur 2 sampai 5 · Diskon, kategori, periode, status')
@section('title', 'Diskon & Promo')
@section('sub', 'Setiap promo berlaku otomatis di Kasir selama dinyalakan dan tanggalnya sedang berjalan.')
@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div class="hint"><b>{{ $hitung['aktif'] }}</b> promo sedang berjalan dari <b>{{ $hitung['semua'] }}</b> promo.</div>
    <a href="{{ route('promo.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Pasang promo baru</a>
</div>

@if($promos->count())
<div class="tk-grid">
    @foreach($promos as $p)
    <article class="tk {{ $p->status === 'Aktif' ? '' : 'off' }}">
        <div class="tk-l"><span class="big">{{ $p->label_diskon }}</span><small>diskon</small></div>
        <div class="tk-r">
            <div class="d-flex justify-content-between align-items-start gap-2">
                <h3 class="tk-t">{{ $p->nama }}</h3>
                <span class="pill pill-{{ \Illuminate\Support\Str::slug($p->status) }}">{{ $p->status }}</span>
            </div>
            <div class="tk-m"><i class="bi bi-tag"></i> {{ $p->category->nama ?? 'Semua kategori' }}</div>
            <div class="tk-m"><i class="bi bi-calendar-event"></i> {{ $p->mulai->format('d/m/Y') }} sampai {{ $p->selesai->format('d/m/Y') }}</div>
            @if($p->min_belanja > 0)<div class="tk-m"><i class="bi bi-bag"></i> Minimal belanja Rp {{ number_format($p->min_belanja, 0, ',', '.') }}</div>@endif
            <div class="tk-f">
                <form method="POST" action="{{ route('promo.toggle', $p) }}" class="d-flex align-items-center gap-2">
                    @csrf @method('PATCH')
                    <button class="sw {{ $p->is_active ? 'on' : '' }}" title="Klik untuk {{ $p->is_active ? 'mematikan' : 'menyalakan' }}"><span></span></button>
                    <span class="sw-l">{{ $p->is_active ? 'Dinyalakan' : 'Dimatikan' }}</span>
                </form>
                <span class="ms-auto d-flex gap-1">
                    <a href="{{ route('promo.edit', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Ubah</a>
                    <form method="POST" action="{{ route('promo.destroy', $p) }}" onsubmit="return confirm('Hapus promo ini?')">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" aria-label="Hapus"><i class="bi bi-trash"></i></button></form>
                </span>
            </div>
        </div>
    </article>
    @endforeach
</div>
<div class="mt-4">{{ $promos->links() }}</div>
@else
<div class="card2"><div class="empty"><i class="bi bi-ticket-perforated"></i>Belum ada promo. <a href="{{ route('promo.create') }}">Pasang promo pertama</a></div></div>
@endif
@endsection
