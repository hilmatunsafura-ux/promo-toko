@extends('layouts.app')
@section('title', 'Struk ' . $order->kode)
@section('content')
<div class="struk">
    <div class="box">
        <div class="box-b text-center" style="border-bottom:1px dashed #ddd">
            <div class="logo mx-auto mb-2"><i class="bi bi-tags-fill"></i></div>
            <div class="fw-bold fs-5">PromoToko</div>
            <div class="hint">Struk pembelian</div>
        </div>
        <div class="box-b" style="border-bottom:1px dashed #ddd">
            <div class="sum-row"><span class="text-muted">Kode</span><b>{{ $order->kode }}</b></div>
            <div class="sum-row"><span class="text-muted">Waktu</span><span>{{ $order->created_at->format('d/m/Y H:i') }}</span></div>
            <div class="sum-row"><span class="text-muted">Pelanggan</span>
                <span>{{ $order->member->nama ?? 'Umum' }} @if($order->member && $order->member->is_vip)<i class="bi bi-gem text-warning"></i> VIP @endif</span></div>
        </div>
        <div class="box-b" style="border-bottom:1px dashed #ddd">
            @foreach($order->items as $i)
                <div class="mb-2">
                    <div class="d-flex justify-content-between"><span class="fw-semibold">{{ $i->nama_produk }}</span><span>Rp {{ number_format($i->harga * $i->qty, 0, ',', '.') }}</span></div>
                    <div class="hint">{{ $i->qty }} &times; Rp {{ number_format($i->harga, 0, ',', '.') }}</div>
                    @if($i->potongan_promo > 0)<div class="small text-success">{{ $i->promo_nama }}: -Rp {{ number_format($i->potongan_promo, 0, ',', '.') }}</div>@endif
                </div>
            @endforeach
        </div>
        <div class="box-b">
            <div class="sum-row"><span>Subtotal</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
            @if($order->potongan_promo)<div class="sum-row hemat"><span>Diskon promo</span><span>-Rp {{ number_format($order->potongan_promo, 0, ',', '.') }}</span></div>@endif
            @if($order->potongan_vip)<div class="sum-row hemat"><span><i class="bi bi-gem"></i> Diskon VIP</span><span>-Rp {{ number_format($order->potongan_vip, 0, ',', '.') }}</span></div>@endif
            @if($order->potongan_voucher)<div class="sum-row hemat"><span>Voucher {{ $order->voucher->kode ?? '' }}</span><span>-Rp {{ number_format($order->potongan_voucher, 0, ',', '.') }}</span></div>@endif
            <div class="sum-row total"><span>Total bayar</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span></div>
            @if($order->total_hemat > 0)<div class="text-center text-success small mt-2">Kamu hemat Rp {{ number_format($order->total_hemat, 0, ',', '.') }}. Terima kasih sudah berbelanja!</div>@endif
        </div>
    </div>
    <div class="d-flex gap-2 mt-3 no-print">
        <a href="{{ route('kasir') }}" class="btn btn-primary flex-grow-1"><i class="bi bi-plus-lg me-1"></i>Transaksi baru</a>
        <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer me-1"></i>Cetak</button>
        <a href="{{ route('laporan') }}" class="btn btn-outline-secondary">Laporan</a>
    </div>
</div>
@endsection
