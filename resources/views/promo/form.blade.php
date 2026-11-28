@extends('layouts.app')
@section('kicker', 'Fitur 2 sampai 5 · Diskon, kategori, periode, status')
@section('title', $promo->exists ? 'Ubah Promo' : 'Pasang Promo Baru')
@section('sub', 'Isi tiga langkah di bawah. Tiket di sebelah kanan berubah mengikuti isian Anda.')
@section('content')
<form method="POST" action="{{ $promo->exists ? route('promo.update', $promo) : route('promo.store') }}">
@csrf
@if($promo->exists) @method('PUT') @endif
<div class="row g-4">
    <div class="col-lg-7">
        <div class="sec">
            <div class="sec-n">1</div>
            <div>
                <h3>Pengaturan diskon</h3><div class="sub">Beri nama, lalu tentukan besar potongannya.</div>
                <div class="mb-3"><label class="form-label">Nama promo</label>
                    <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $promo->nama) }}" placeholder="Contoh: Diskon Minuman 10%" required></div>
                <div class="row">
                    <div class="col-md-5 mb-3"><label class="form-label">Jenis potongan</label>
                        <select name="tipe" id="tipe" class="form-select" required>
                            <option value="persen" @selected(old('tipe', $promo->tipe) === 'persen')>Persen (%)</option>
                            <option value="nominal" @selected(old('tipe', $promo->tipe) === 'nominal')>Rupiah (Rp)</option>
                        </select></div>
                    <div class="col-md-7 mb-3"><label class="form-label">Besar potongan</label>
                        <input type="number" name="nilai" id="nilai" min="1" class="form-control" value="{{ old('nilai', $promo->nilai) }}" placeholder="Contoh: 10" required></div>
                </div>
                <label class="form-label">Minimal belanja (Rp)</label>
                <input type="number" name="min_belanja" id="min" min="0" class="form-control" value="{{ old('min_belanja', $promo->min_belanja ?? 0) }}">
                <div class="form-text">Isi 0 jika berlaku tanpa syarat belanja minimal.</div>
            </div>
        </div>

        <div class="sec">
            <div class="sec-n">2</div>
            <div>
                <h3>Promo berdasarkan kategori</h3><div class="sub">Pilih barang mana yang mendapat diskon ini.</div>
                <select name="category_id" id="kat" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $promo->category_id) == $c->id)>Hanya kategori {{ $c->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="sec">
            <div class="sec-n">3</div>
            <div>
                <h3>Periode dan status</h3><div class="sub">Promo mulai dan berhenti sendiri sesuai tanggal.</div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Mulai tanggal</label>
                        <input type="date" name="mulai" id="mulai" class="form-control" value="{{ old('mulai', optional($promo->mulai)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Sampai tanggal</label>
                        <input type="date" name="selesai" id="selesai" class="form-control" value="{{ old('selesai', optional($promo->selesai)->format('Y-m-d') ?? now()->addDays(14)->format('Y-m-d')) }}" required></div>
                </div>
                <div class="form-check form-switch fs-6">
                    <input type="checkbox" name="is_active" value="1" id="aktif" class="form-check-input" @checked(old('is_active', $promo->exists ? $promo->is_active : true))>
                    <label for="aktif" class="form-check-label">Promo dinyalakan (aktif)</label>
                </div>
            </div>
        </div>

        <div class="pt-3" style="border-top:1px solid var(--line)">
            <button class="btn btn-primary px-4">Simpan promo</button>
            <a href="{{ route('promo.index') }}" class="btn btn-link text-secondary">Batal</a>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="aside-sticky">
            <div class="pv-label">Pratinjau tiket</div>
            <article class="tk" id="pv">
                <div class="tk-l"><span class="big" id="pv-big">0%</span><small>diskon</small></div>
                <div class="tk-r">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <h3 class="tk-t" id="pv-nama">Nama promo</h3>
                        <span class="pill pill-aktif" id="pv-st">Aktif</span>
                    </div>
                    <div class="tk-m"><i class="bi bi-tag"></i> <span id="pv-kat">Semua kategori</span></div>
                    <div class="tk-m"><i class="bi bi-calendar-event"></i> <span id="pv-tgl">-</span></div>
                    <div class="tk-m" id="pv-minrow"><i class="bi bi-bag"></i> <span id="pv-min"></span></div>
                </div>
            </article>
            <p class="hint mt-3">Contoh: barang seharga Rp 20.000 dengan promo ini akan dijual seharga <b id="pv-contoh">-</b>.</p>
        </div>
    </div>
</div>
</form>
@endsection

@push('scripts')
<script>
    const g = id => document.getElementById(id);
    const tgl = v => v ? v.split('-').reverse().join('/') : '...';
    const rpx = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    function pratinjau() {
        const persen = g('tipe').value === 'persen', n = Number(g('nilai').value || 0);
        g('pv-big').textContent = !n ? (persen ? '0%' : 'Rp0') : persen ? n + '%' : (n >= 1000 && n % 1000 === 0 ? 'Rp' + (n / 1000) + 'rb' : 'Rp' + n.toLocaleString('id-ID'));
        g('pv-nama').textContent = g('nama').value || 'Nama promo';
        g('pv-kat').textContent = g('kat').value ? g('kat').options[g('kat').selectedIndex].text.replace('Hanya kategori ', '') : 'Semua kategori';
        g('pv-tgl').textContent = tgl(g('mulai').value) + ' sampai ' + tgl(g('selesai').value);
        const min = Number(g('min').value || 0);
        g('pv-minrow').style.display = min ? '' : 'none';
        g('pv-min').textContent = 'Minimal belanja ' + rpx(min);

        const d = new Date(), h = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
        let st = 'Aktif';
        if (!g('aktif').checked) st = 'Tidak Aktif';
        else if (g('mulai').value > h) st = 'Belum Mulai';
        else if (g('selesai').value && g('selesai').value < h) st = 'Berakhir';
        g('pv-st').textContent = st;
        g('pv-st').className = 'pill pill-' + st.toLowerCase().replace(' ', '-');
        g('pv').classList.toggle('off', st !== 'Aktif');

        let pot = 0;
        if (n && 20000 >= min) pot = Math.min(persen ? Math.floor(20000 * n / 100) : n, 20000);
        g('pv-contoh').textContent = pot ? rpx(20000 - pot) + ' (hemat ' + rpx(pot) + ')' : (min > 20000 ? 'harga normal (belum memenuhi minimal belanja)' : 'harga normal');
    }
    ['nama','tipe','nilai','min','kat','mulai','selesai','aktif'].forEach(i => { g(i).addEventListener('input', pratinjau); g(i).addEventListener('change', pratinjau); });
    pratinjau();
</script>
@endpush
