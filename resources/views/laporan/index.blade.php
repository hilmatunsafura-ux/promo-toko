@extends('layouts.app')
@section('kicker', 'Fitur 6 · Laporan penggunaan promo')
@section('title', 'Laporan Penggunaan Promo')
@section('sub', 'Promo mana yang dipakai, berapa kali, dan berapa total potongan yang diberikan.')
@section('content')
@php $maks = max(1, $rekap->max('jumlah') ?? 1); @endphp
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 no-print">
    <form method="GET" class="d-flex gap-2 align-items-center flex-wrap">
        <label class="fw-semibold mb-0">Periode</label>
        <input type="date" name="dari" value="{{ request('dari') }}" class="form-control" style="width:165px">
        <span class="text-muted">sampai</span>
        <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" style="width:165px">
        <button class="btn btn-primary">Tampilkan</button>
        <a href="{{ route('laporan') }}" class="btn btn-outline-secondary">Semua</a>
    </form>
    <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer me-1"></i>Cetak laporan</button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card2 stat2"><div class="v">{{ $ringkas['kali'] }}x</div><div class="l">Promo dipakai</div></div></div>
    <div class="col-md-4"><div class="card2 stat2"><div class="v">Rp {{ number_format($ringkas['potongan'], 0, ',', '.') }}</div><div class="l">Total potongan diberikan</div></div></div>
    <div class="col-md-4"><div class="card2 stat2"><div class="v">Rp {{ number_format($ringkas['omzet'], 0, ',', '.') }}</div><div class="l">Penjualan berpromo (setelah diskon)</div></div></div>
</div>

<div class="card2 mb-4">
    <div class="card2-h"><h3>Promo yang paling sering dipakai</h3></div>
    <div class="card2-b">
        @forelse($rekap as $r)
            <div class="brow">
                <div><div class="fw-semibold">{{ $r->promo->nama }}</div><div class="hint">{{ $r->promo->category->nama ?? 'Semua kategori' }}</div></div>
                <div class="btrack"><div class="bfill" style="width:{{ round($r->jumlah / $maks * 100) }}%"></div></div>
                <div class="text-end text-nowrap"><b>{{ $r->jumlah }}x</b> <span class="hint">&middot; Rp {{ number_format($r->total_potongan, 0, ',', '.') }}</span></div>
            </div>
        @empty
            <div class="empty"><i class="bi bi-bar-chart-line"></i>Belum ada promo yang terpakai pada periode ini. Coba catat penjualan di <a href="{{ route('kasir') }}">Kasir</a>.</div>
        @endforelse
    </div>
</div>

<div class="card2">
    <div class="card2-h"><h3>Rincian pemakaian</h3></div>
    <div class="table-responsive"><table class="table tbl table-hover">
        <thead><tr><th>Waktu</th><th>Promo</th><th>Barang</th><th>Jumlah</th><th class="text-end">Harga asli</th><th class="text-end">Potongan</th><th class="text-end">Dibayar</th></tr></thead>
        <tbody>
        @forelse($detail as $d)
            <tr>
                <td class="text-nowrap">{{ $d->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $d->promo->nama }}</td><td>{{ $d->product->nama }}</td><td>{{ $d->qty }}</td>
                <td class="text-end">Rp {{ number_format($d->harga_asli, 0, ',', '.') }}</td>
                <td class="text-end" style="color:var(--ok)">-Rp {{ number_format($d->potongan, 0, ',', '.') }}</td>
                <td class="text-end fw-semibold">Rp {{ number_format($d->harga_akhir, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty"><i class="bi bi-receipt"></i>Belum ada data.</td></tr>
        @endforelse
        </tbody></table></div>
</div>
<div class="mt-3 no-print">{{ $detail->links() }}</div>
@endsection
