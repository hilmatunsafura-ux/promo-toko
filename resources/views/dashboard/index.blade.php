@extends('layouts.app')
@section('title', 'Beranda')
@section('content')
<div class="mb-4">
    <h4 class="mb-1">Selamat datang, {{ auth()->user()->name }}</h4>
    <div class="text-muted">Pilih apa yang ingin Anda lakukan.</div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6"><a href="{{ route('kasir') }}" class="act utama">
        <span class="ai"><i class="bi bi-cart-check"></i></span>
        <div><b>Layani pembeli</b><span>Catat penjualan. Diskon dihitung otomatis.</span></div><i class="bi bi-chevron-right go"></i></a></div>
    <div class="col-md-6"><a href="{{ route('promo.create') }}" class="act">
        <span class="ai"><i class="bi bi-ticket-perforated"></i></span>
        <div><b>Pasang diskon</b><span>Atur diskon untuk barang tertentu.</span></div><i class="bi bi-chevron-right go"></i></a></div>
    <div class="col-md-6"><a href="{{ route('voucher.create') }}" class="act">
        <span class="ai"><i class="bi bi-percent"></i></span>
        <div><b>Buat voucher</b><span>Buat kode potongan harga untuk pembeli.</span></div><i class="bi bi-chevron-right go"></i></a></div>
    <div class="col-md-6"><a href="{{ route('member.index') }}" class="act">
        <span class="ai"><i class="bi bi-gem"></i></span>
        <div><b>Pelanggan VIP</b><span>Daftarkan pelanggan, beri harga lebih murah.</span></div><i class="bi bi-chevron-right go"></i></a></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3"><div class="box stat"><div class="ic tone-g"><i class="bi bi-wallet2"></i></div>
        <div><div class="v">Rp {{ number_format($stat['penjualan'], 0, ',', '.') }}</div><div class="l">Penjualan hari ini</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="box stat"><div class="ic tone-b"><i class="bi bi-bag-check"></i></div>
        <div><div class="v">{{ $stat['transaksi'] }}</div><div class="l">Transaksi hari ini</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="box stat"><div class="ic tone-o"><i class="bi bi-ticket-perforated"></i></div>
        <div><div class="v">{{ $stat['promo'] }}</div><div class="l">Diskon yang berjalan</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="box stat"><div class="ic tone-y"><i class="bi bi-percent"></i></div>
        <div><div class="v">{{ $stat['voucher'] }}</div><div class="l">Voucher aktif</div></div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="box h-100">
            <div class="box-h">Diskon yang sedang berjalan <a href="{{ route('promo.index') }}" class="small fw-semibold">Lihat semua</a></div>
            <div class="table-responsive"><table class="table tbl">
                <tbody>
                @forelse($promos as $p)
                    <tr>
                        <td><div class="fw-semibold">{{ $p->nama }}</div><div class="hint">{{ $p->category->nama ?? 'Semua barang' }} &middot; sampai {{ $p->selesai->format('d/m/Y') }}</div></td>
                        <td class="text-end"><span class="st tone-o">{{ $p->label_diskon }}</span></td>
                    </tr>
                @empty
                    <tr><td class="empty"><i class="bi bi-ticket-perforated"></i>Belum ada diskon aktif. <a href="{{ route('promo.create') }}">Pasang diskon</a></td></tr>
                @endforelse
                </tbody></table></div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="box h-100">
            <div class="box-h">Transaksi terakhir <a href="{{ route('laporan') }}" class="small fw-semibold">Lihat semua</a></div>
            <div class="table-responsive"><table class="table tbl">
                <tbody>
                @forelse($terakhir as $o)
                    <tr>
                        <td><div class="fw-semibold">{{ $o->member->nama ?? 'Pembeli umum' }}</div><div class="hint">{{ $o->created_at->format('d/m/Y H:i') }}</div></td>
                        <td class="text-end fw-semibold">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                        <td class="text-end"><a href="{{ route('pesanan.show', $o) }}" class="btn btn-sm btn-outline-secondary">Struk</a></td>
                    </tr>
                @empty
                    <tr><td class="empty"><i class="bi bi-receipt"></i>Belum ada transaksi. <a href="{{ route('kasir') }}">Mulai di Kasir</a></td></tr>
                @endforelse
                </tbody></table></div>
        </div>
    </div>
</div>

<div class="box mt-3"><div class="box-b d-flex align-items-center gap-3 flex-wrap">
    <span class="ai" style="width:48px;height:48px;border-radius:12px;background:var(--brand-l);color:var(--brand);display:grid;place-items:center;font-size:1.4rem"><i class="bi bi-eye"></i></span>
    <div class="flex-grow-1"><b>Tampilan untuk pembeli</b><div class="hint">Pembeli bisa melihat harga promo dan voucher di alamat ini, tanpa login.</div></div>
    <input id="urlToko" class="form-control" style="max-width:290px" readonly value="{{ route('toko') }}">
    <button class="btn btn-outline-primary" type="button" onclick="salinToko(this)">Salin</button>
    <a href="{{ route('toko') }}" target="_blank" class="btn btn-primary">Buka</a>
</div></div>
@endsection

@push('scripts')
<script>
    function salinToko(b) {
        const u = document.getElementById('urlToko'); u.select();
        (navigator.clipboard ? navigator.clipboard.writeText(u.value) : Promise.reject()).catch(() => document.execCommand('copy'));
        const o = b.textContent; b.textContent = 'Tersalin'; setTimeout(() => b.textContent = o, 1400);
    }
</script>
@endpush
