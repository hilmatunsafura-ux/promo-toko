@extends('layouts.app')
@section('title', 'Simulasi Promo')
@section('content')
<div class="row g-3">
    <div class="col-lg-6">
        <div class="box"><div class="box-h">Hitung belanja</div><div class="box-b">
            <form method="POST" action="{{ route('simulasi.gunakan') }}">
                @csrf
                <div class="mb-3"><label class="form-label">Produk</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">Pilih produk</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }} ({{ $p->category->nama }}) - Rp {{ number_format($p->harga, 0, ',', '.') }}</option>
                        @endforeach
                    </select></div>
                <div class="mb-3"><label class="form-label">Jumlah</label>
                    <input type="number" name="qty" min="1" value="1" class="form-control" required></div>
                <button class="btn btn-primary w-100"><i class="bi bi-calculator me-1"></i>Hitung dan catat</button>
            </form>
        </div></div>

        @if(session('hasil'))
            @php $h = session('hasil'); @endphp
            <div class="box mt-3" style="border-color:var(--brand)">
                <div class="box-h" style="background:var(--brand-l)">Rincian belanja</div>
                <div class="box-b">
                    <div class="d-flex justify-content-between"><span>{{ $h['produk'] }} &times; {{ $h['qty'] }}</span><span>Rp {{ number_format($h['subtotal'], 0, ',', '.') }}</span></div>
                    <div class="d-flex justify-content-between text-success mt-1">
                        <span><i class="bi bi-ticket-perforated me-1"></i>{{ $h['promo'] ?? 'Tidak ada promo yang berlaku' }}</span>
                        <span>-Rp {{ number_format($h['potongan'], 0, ',', '.') }}</span></div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5"><span>Total bayar</span><span style="color:var(--brand)">Rp {{ number_format($h['total'], 0, ',', '.') }}</span></div>
                </div>
            </div>
        @endif
    </div>
    <div class="col-lg-6">
        <div class="box"><div class="box-h">Promo yang berlaku hari ini</div>
            <ul class="list-group list-group-flush">
                @forelse($promos as $p)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div><div class="fw-semibold">{{ $p->nama }}</div>
                        <small class="text-muted">{{ $p->category->nama ?? 'Semua kategori' }} &middot; min. Rp {{ number_format($p->min_belanja, 0, ',', '.') }}</small></div>
                        <span class="st tone-o">{{ $p->label_diskon }}</span>
                    </li>
                @empty
                    <li class="list-group-item empty border-0"><i class="bi bi-ticket-perforated"></i>Tidak ada promo aktif</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
