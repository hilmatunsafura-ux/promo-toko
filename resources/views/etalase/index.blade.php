@extends('layouts.publik')
@section('title', 'Promo Hari Ini')
@section('content')
<div class="hero mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2><i class="bi bi-lightning-charge-fill"></i> Promo hari ini</h2>
            <p>Harga di bawah sudah termasuk diskon. Member VIP dapat harga lebih murah lagi.</p>
        </div>
        @if($akhir)
        <div class="text-end">
            <div class="small mb-1" style="opacity:.95">Promo "{{ $akhir->nama }}" berakhir dalam</div>
            <div class="cd" id="cd" data-end="{{ $akhir->selesai->copy()->endOfDay()->toIso8601String() }}">
                <span id="cd-h">00</span>:<span id="cd-m">00</span>:<span id="cd-s">00</span>
            </div>
        </div>
        @endif
    </div>
    <div class="chips">
        @forelse($promos as $p)<span class="chip"><i class="bi bi-lightning-charge-fill"></i> {{ $p->nama }}</span>
        @empty<span class="chip">Belum ada promo aktif</span>@endforelse
    </div>
</div>

@if($vouchers->count())
<div class="d-flex justify-content-between align-items-end mb-2 flex-wrap gap-1">
    <h5 class="mb-0"><i class="bi bi-ticket-perforated text-danger"></i> Voucher untukmu</h5>
    <span class="hint">Salin kode, lalu sebutkan ke kasir saat membayar.</span>
</div>
<div class="vwrap mb-3">
    @foreach($vouchers as $v)
    <div class="vch">
        <div class="vl"><b>{{ $v->label }}</b><small>DISKON</small></div>
        <div class="vbody">
            <div class="vn">{{ $v->nama }}</div>
            <div class="vm">Min. belanja Rp{{ number_format($v->min_belanja, 0, ',', '.') }}@if($v->maks_potongan) &middot; maks Rp{{ number_format($v->maks_potongan, 0, ',', '.') }}@endif</div>
            <div class="vm">Sampai {{ $v->selesai->format('d M Y') }}@if(!is_null($v->sisa_kuota)) &middot; sisa {{ $v->sisa_kuota }}@endif</div>
            <div class="vc"><code>{{ $v->kode }}</code><button type="button" onclick="salin('{{ $v->kode }}', this)">Salin</button></div>
        </div>
    </div>
    @endforeach
</div>
@endif

@if($vipPersen > 0)
<div class="vipbanner mb-4">
    <i class="bi bi-gem"></i>
    <div><b>Jadi member VIP, hemat tambahan {{ $vipPersen }}%</b> dari harga promo{{ $adaVip ? ' dan dapat voucher khusus VIP' : '' }}. Tanyakan ke kasir cara daftarnya.</div>
</div>
@endif

<form method="GET" action="{{ route('toko') }}" class="row g-2 mb-3">
    <div class="col-md-5"><div class="input-group">
        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari produk...">
    </div></div>
    @if(request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
    <div class="col-auto"><button class="btn btn-primary">Cari</button></div>
</form>

<div class="cat-row mb-3">
    <a href="{{ route('toko', array_filter(['q' => request('q')])) }}" class="{{ request('kategori') ? '' : 'on' }}">Semua</a>
    @foreach($categories as $c)
        <a href="{{ route('toko', array_filter(['q' => request('q'), 'kategori' => $c->id])) }}" class="{{ request('kategori') == $c->id ? 'on' : '' }}">{{ $c->nama }}</a>
    @endforeach
</div>

@if($products->count())
<div class="grid-p">
    @foreach($products as $p)
        @php $h = ($p->id * 47) % 360; @endphp
        <div class="pcard">
            <div class="pimg" style="background:linear-gradient(135deg,hsl({{ $h }},62%,62%),hsl({{ ($h + 30) % 360 }},68%,52%))">
                @if($p->gambar_url)<img src="{{ $p->gambar_url }}" alt="{{ $p->nama }}" loading="lazy">@else{{ strtoupper(mb_substr($p->nama, 0, 1)) }}@endif
                <small>{{ $p->category->nama }}</small>
                @if($p->persen_hemat)<div class="disc">{{ $p->persen_hemat }}%<span style="display:block;font-size:.64rem">OFF</span></div>@endif
            </div>
            <div class="pbody">
                <div class="pname">{{ $p->nama }}</div>
                @if($p->promo_terbaik)<span class="ptag">{{ $p->promo_terbaik->nama }}</span>@endif
                <div class="mt-auto">
                    <span class="pprice"><small>Rp</small>{{ number_format($p->harga_promo, 0, ',', '.') }}</span>
                    @if($p->persen_hemat)<span class="pold">Rp{{ number_format($p->harga, 0, ',', '.') }}</span>@endif
                </div>
                @if($vipPersen > 0)<div class="vipline"><i class="bi bi-gem"></i> VIP Rp{{ number_format($p->harga_vip, 0, ',', '.') }}</div>@endif
                <div class="pmeta">
                    <span>{{ $p->stok < 1 ? 'Stok habis' : 'Tersedia' }}</span>
                    @if($p->stok > 0 && $p->stok < 10)<span class="text-danger fw-semibold">Hampir habis</span>@endif
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="mt-3">{{ $products->links() }}</div>
@else
<div class="box"><div class="empty"><i class="bi bi-search"></i>Produk tidak ditemukan.</div></div>
@endif
@endsection

@push('scripts')
<script>
    function salin(kode, btn) {
        (navigator.clipboard ? navigator.clipboard.writeText(kode) : Promise.reject()).catch(() => {
            const t = document.createElement('textarea'); t.value = kode; document.body.appendChild(t); t.select(); document.execCommand('copy'); t.remove();
        });
        const o = btn.textContent; btn.textContent = 'Tersalin'; setTimeout(() => btn.textContent = o, 1400);
    }
    const cd = document.getElementById('cd');
    if (cd) {
        const end = new Date(cd.dataset.end).getTime();
        const p = n => String(n).padStart(2, '0');
        const tick = () => {
            let s = Math.max(0, Math.floor((end - Date.now()) / 1000));
            document.getElementById('cd-h').textContent = p(Math.floor(s / 3600));
            document.getElementById('cd-m').textContent = p(Math.floor(s % 3600 / 60));
            document.getElementById('cd-s').textContent = p(s % 60);
        };
        tick(); setInterval(tick, 1000);
    }
</script>
@endpush
