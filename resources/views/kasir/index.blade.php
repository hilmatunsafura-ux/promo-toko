@extends('layouts.app')
@section('kicker', 'Bukti promo terpakai')
@section('title', 'Kasir')
@section('sub', 'Pilih kategori, lalu barangnya. Promo yang sesuai terpasang otomatis dan tercatat di Laporan.')
@section('content')
@php
    $dataProduk = $products->map(fn($p) => ['id' => $p->id, 'nama' => $p->nama, 'harga' => $p->harga, 'stok' => $p->stok, 'kat' => $p->category_id])->values();
    $dataPromo = $promos->map(fn($p) => ['nama' => $p->nama, 'tipe' => $p->tipe, 'nilai' => $p->nilai, 'min' => $p->min_belanja, 'kat' => $p->category_id])->values();
@endphp

@if(session('hasil'))
    @php $h = session('hasil'); @endphp
    <div class="alert alert-success d-flex gap-3 align-items-center">
        <i class="bi bi-check-circle-fill fs-3"></i>
        <div><b>Penjualan tercatat.</b> {{ $h['produk'] }} &times; {{ $h['qty'] }}
            @if($h['promo']) memakai promo <b>{{ $h['promo'] }}</b>, hemat Rp {{ number_format($h['potongan'], 0, ',', '.') }}.
            @else tanpa promo (tidak ada promo yang berlaku untuk barang ini).@endif
            Total Rp {{ number_format($h['total'], 0, ',', '.') }}.</div>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-6">
        <form method="POST" action="{{ route('kasir.simpan') }}">
            @csrf
            <div class="sec">
                <div class="sec-n">1</div>
                <div>
                    <h3>Pilih kategori</h3><div class="sub">Angka di kurung adalah jumlah barang yang stoknya masih ada.</div>
                    <select id="kategori" class="form-select">
                        <option value="">Semua kategori ({{ $products->count() }} barang)</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}">{{ $c->nama }} ({{ $c->tersedia_count }} barang)</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="sec">
                <div class="sec-n">2</div>
                <div>
                    <h3>Pilih barang</h3><div class="sub" id="infoBarang">Pilih barangnya dari daftar.</div>
                    <select name="product_id" id="produk" class="form-select" required></select>
                </div>
            </div>
            <div class="sec">
                <div class="sec-n">3</div>
                <div>
                    <h3>Jumlah</h3><div class="sub">Tekan tombol + atau - untuk mengubah.</div>
                    <div class="qtybox">
                        <button type="button" onclick="ubah(-1)" aria-label="Kurangi">&minus;</button>
                        <input type="number" name="qty" id="qty" min="1" value="{{ old('qty', 1) }}" required>
                        <button type="button" onclick="ubah(1)" aria-label="Tambah">+</button>
                    </div>
                </div>
            </div>
            <div class="sec">
                <div class="sec-n">4</div>
                <div>
                    <h3>Catat penjualan</h3><div class="sub">Periksa rincian di sebelah kanan, lalu klik tombol ini.</div>
                    <button class="btn btn-primary btn-lg px-4" id="btn" disabled><i class="bi bi-check2-circle me-1"></i>Catat penjualan</button>
                </div>
            </div>
        </form>
    </div>

    <div class="col-lg-6">
        <div class="aside-sticky">
            <div class="pv-label">Rincian harga (otomatis)</div>
            <div class="rcp" id="rcp"></div>
        </div>
    </div>
</div>

<div class="card2 mt-5">
    <div class="card2-h"><h3>Pemakaian promo terbaru</h3><a href="{{ route('laporan') }}">Lihat laporan lengkap</a></div>
    <div class="table-responsive"><table class="table tbl table-hover">
        <thead><tr><th>Waktu</th><th>Barang</th><th>Promo</th><th class="text-end">Potongan</th><th class="text-end">Dibayar</th></tr></thead>
        <tbody>
        @forelse($terbaru as $u)
            <tr><td class="text-nowrap">{{ $u->created_at->format('d/m H:i') }}</td><td>{{ $u->product->nama }} &times; {{ $u->qty }}</td><td>{{ $u->promo->nama }}</td>
                <td class="text-end" style="color:var(--ok)">-Rp {{ number_format($u->potongan, 0, ',', '.') }}</td>
                <td class="text-end fw-semibold">Rp {{ number_format($u->harga_akhir, 0, ',', '.') }}</td></tr>
        @empty
            <tr><td colspan="5" class="empty"><i class="bi bi-receipt"></i>Belum ada promo yang terpakai.</td></tr>
        @endforelse
        </tbody></table></div>
</div>
@endsection

@push('scripts')
<script>
    const PRODUK = {}; @json($dataProduk).forEach(p => PRODUK[p.id] = p);
    const PROMO = @json($dataPromo);
    const TERPILIH = @json((int) old('product_id'));
    const g = id => document.getElementById(id);
    const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    const potongan = (pr, sub) => {
        if (sub < pr.min) return 0;
        return Math.min(pr.tipe === 'persen' ? Math.floor(sub * pr.nilai / 100) : pr.nilai, sub);
    };

    // Daftar barang disaring sesuai kategori yang dipilih
    function isiBarang(pilih) {
        const k = g('kategori').value, sel = g('produk');
        const daftar = Object.values(PRODUK).filter(p => !k || String(p.kat) === k);
        sel.innerHTML = '';
        sel.add(new Option(daftar.length ? 'Klik untuk memilih barang' : 'Tidak ada barang di kategori ini', ''));
        daftar.forEach(p => sel.add(new Option(p.nama + ' - ' + rp(p.harga) + ' (stok ' + p.stok + ')', p.id)));
        if (pilih && PRODUK[pilih] && (!k || String(PRODUK[pilih].kat) === k)) sel.value = pilih;
        g('infoBarang').textContent = daftar.length + ' barang tersedia' + (k ? ' di kategori ini.' : ' dari semua kategori.');
        hitung();
    }
    function ubah(d) {
        const p = PRODUK[g('produk').value], max = p ? p.stok : 9999;
        g('qty').value = Math.min(max, Math.max(1, Number(g('qty').value || 1) + d)); hitung();
    }
    function hitung() {
        const p = PRODUK[g('produk').value], box = g('rcp');
        if (!p) {
            g('btn').disabled = true;
            box.innerHTML = '<div class="empty" style="padding:1.5rem 0"><i class="bi bi-cart"></i>Pilih barang di langkah 2,<br>rinciannya muncul di sini.</div>';
            return;
        }
        let qty = Math.max(1, Number(g('qty').value || 1));
        if (qty > p.stok) { qty = p.stok; g('qty').value = qty; }
        const sub = p.harga * qty;
        let best = null, bp = 0;
        PROMO.forEach(pr => { if (pr.kat && pr.kat !== p.kat) return; const d = potongan(pr, sub); if (d > bp) { bp = d; best = pr; } });
        box.innerHTML = `<h3>${p.nama.replace(/</g,'&lt;')}</h3>
            <div class="rcp-row"><span>${rp(p.harga)} &times; ${qty}</span><span>${rp(sub)}</span></div>
            ${best ? `<div class="rcp-promo"><i class="bi bi-ticket-perforated"></i> Promo terpasang: ${best.nama.replace(/</g,'&lt;')}</div>
                      <div class="rcp-row hemat"><span>Potongan</span><span>-${rp(bp)}</span></div>`
                   : '<div class="rcp-none">Tidak ada promo yang berlaku untuk barang ini.</div>'}
            <div class="rcp-row total"><span>Total</span><span>${rp(sub - bp)}</span></div>`;
        g('btn').disabled = false;
    }
    g('kategori').addEventListener('change', () => { g('qty').value = 1; isiBarang(); });
    g('produk').addEventListener('change', () => { g('qty').value = 1; hitung(); });
    g('qty').addEventListener('input', hitung);

    if (TERPILIH && PRODUK[TERPILIH]) g('kategori').value = PRODUK[TERPILIH].kat;
    isiBarang(TERPILIH);
</script>
@endpush
