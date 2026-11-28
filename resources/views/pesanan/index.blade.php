@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="hint">Semua transaksi yang sudah dibayar lewat halaman Kasir.</span>
    <a href="{{ route('kasir') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Transaksi baru</a>
</div>
<div class="box"><div class="table-responsive"><table class="table tbl table-hover">
    <thead><tr><th>Kode</th><th>Waktu</th><th>Pelanggan</th><th>Item</th><th>Voucher</th><th class="text-end">Hemat</th><th class="text-end">Total</th><th></th></tr></thead>
    <tbody>
    @forelse($orders as $o)
        <tr>
            <td class="fw-semibold">{{ $o->kode }}</td>
            <td class="text-nowrap">{{ $o->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $o->member->nama ?? 'Umum' }} @if($o->member && $o->member->is_vip)<span class="st" style="background:#fff3cd;color:#8a6100"><i class="bi bi-gem"></i> VIP</span>@endif</td>
            <td>{{ $o->items_count }} produk</td>
            <td>{{ $o->voucher->kode ?? '-' }}</td>
            <td class="text-end text-success">-Rp {{ number_format($o->total_hemat, 0, ',', '.') }}</td>
            <td class="text-end fw-semibold">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td class="text-end"><a href="{{ route('pesanan.show', $o) }}" class="btn btn-sm btn-outline-secondary">Lihat struk</a></td>
        </tr>
    @empty
        <tr><td colspan="8" class="empty"><i class="bi bi-receipt"></i>Belum ada transaksi. <a href="{{ route('kasir') }}">Mulai transaksi pertama</a></td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
