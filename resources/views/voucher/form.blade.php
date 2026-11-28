@extends('layouts.app')
@section('title', $voucher->exists ? 'Ubah Voucher' : 'Buat Voucher')
@section('content')
<div style="max-width:760px">
<div class="summary"><small>Ringkasan voucher</small><div id="ringkas" class="fw-semibold">Isi langkah di bawah, ringkasannya muncul di sini.</div></div>

<form method="POST" action="{{ $voucher->exists ? route('voucher.update', $voucher) : route('voucher.store') }}">
    @csrf
    @if($voucher->exists) @method('PUT') @endif

    <div class="fstep">
        <div class="fstep-h"><span class="fstep-n">1</span><div><b>Kode voucher</b><small>Kode inilah yang diketik di Kasir</small></div></div>
        <div class="fstep-b">
            <div class="mb-3"><label class="form-label">Kode</label>
                <div class="input-group">
                    <input type="text" name="kode" id="kode" class="form-control text-uppercase" value="{{ old('kode', $voucher->kode) }}" placeholder="Contoh: HEMAT10" required>
                    <button type="button" class="btn btn-outline-secondary" onclick="acak()">Buat acak</button>
                </div>
                <div class="form-text">Huruf dan angka tanpa spasi.</div></div>
            <div><label class="form-label">Nama voucher</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $voucher->nama) }}" placeholder="Contoh: Diskon 10% Semua Produk" required></div>
        </div>
    </div>

    <div class="fstep">
        <div class="fstep-h"><span class="fstep-n">2</span><div><b>Besar potongan dan syaratnya</b><small>Berapa potongannya dan kapan boleh dipakai</small></div></div>
        <div class="fstep-b">
            <div class="row">
                <div class="col-md-5 mb-3"><label class="form-label">Jenis potongan</label>
                    <select name="tipe" id="tipe" class="form-select" required>
                        <option value="persen" @selected(old('tipe', $voucher->tipe) === 'persen')>Persen (%)</option>
                        <option value="nominal" @selected(old('tipe', $voucher->tipe) === 'nominal')>Rupiah (Rp)</option>
                    </select></div>
                <div class="col-md-7 mb-3"><label class="form-label">Besar potongan</label>
                    <input type="number" name="nilai" id="nilai" min="1" class="form-control" value="{{ old('nilai', $voucher->nilai) }}" required></div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Minimal belanja (Rp)</label>
                    <input type="number" name="min_belanja" id="min" min="0" class="form-control" value="{{ old('min_belanja', $voucher->min_belanja ?? 0) }}"></div>
                <div class="col-md-6 mb-3" id="maks"><label class="form-label">Potongan maksimal (Rp)</label>
                    <input type="number" name="maks_potongan" min="1" class="form-control" value="{{ old('maks_potongan', $voucher->maks_potongan) }}" placeholder="Kosongkan jika tanpa batas"></div>
            </div>
            <div><label class="form-label">Jumlah pemakaian maksimal</label>
                <input type="number" name="kuota" id="kuota" min="1" class="form-control" value="{{ old('kuota', $voucher->kuota) }}" placeholder="Kosongkan jika tidak dibatasi">
                <div class="form-text">Contoh: isi 50 agar voucher hanya bisa dipakai 50 kali.</div></div>
        </div>
    </div>

    <div class="fstep">
        <div class="fstep-h"><span class="fstep-n">3</span><div><b>Waktu berlaku dan untuk siapa</b><small>Atur tanggal dan batasi untuk member VIP bila perlu</small></div></div>
        <div class="fstep-b">
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Mulai tanggal</label>
                    <input type="date" name="mulai" id="mulai" class="form-control" value="{{ old('mulai', optional($voucher->mulai)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Sampai tanggal</label>
                    <input type="date" name="selesai" id="selesai" class="form-control" value="{{ old('selesai', optional($voucher->selesai)->format('Y-m-d') ?? now()->addDays(30)->format('Y-m-d')) }}" required></div>
            </div>
            <div class="form-check form-switch mb-2 fs-6">
                <input type="checkbox" name="khusus_vip" value="1" id="vip" class="form-check-input" @checked(old('khusus_vip', $voucher->khusus_vip))>
                <label for="vip" class="form-check-label"><i class="bi bi-gem text-warning"></i> Hanya untuk member VIP</label></div>
            <div class="form-check form-switch fs-6">
                <input type="checkbox" name="is_active" value="1" id="aktif" class="form-check-input" @checked(old('is_active', $voucher->exists ? $voucher->is_active : true))>
                <label for="aktif" class="form-check-label">Voucher dinyalakan</label></div>
        </div>
    </div>

    <button class="btn btn-primary px-4">Simpan voucher</button>
    <a href="{{ route('voucher.index') }}" class="btn btn-link text-secondary">Batal</a>
</form>
</div>
@endsection

@push('scripts')
<script>
    const g = id => document.getElementById(id);
    function acak() {
        const c = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; let k = '';
        for (let i = 0; i < 7; i++) k += c[Math.floor(Math.random() * c.length)];
        g('kode').value = k; ringkas();
    }
    const tgl = v => v ? v.split('-').reverse().join('/') : '...';
    function ringkas() {
        const persen = g('tipe').value === 'persen', n = g('nilai').value;
        g('maks').style.display = persen ? '' : 'none';
        const besar = n ? (persen ? n + '%' : 'Rp ' + Number(n).toLocaleString('id-ID')) : '...';
        const min = Number(g('min').value || 0), kuota = g('kuota').value;
        g('ringkas').textContent = `Kode ${g('kode').value.toUpperCase() || '...'}: potongan ${besar}` + (min ? `, belanja minimal Rp ${min.toLocaleString('id-ID')}` : '')
            + (kuota ? `, bisa dipakai ${kuota} kali` : '') + (g('vip').checked ? ', khusus member VIP' : '') + `. Berlaku ${tgl(g('mulai').value)} sampai ${tgl(g('selesai').value)}.`;
    }
    ['kode','tipe','nilai','min','kuota','mulai','selesai','vip'].forEach(i => { g(i).addEventListener('input', ringkas); g(i).addEventListener('change', ringkas); });
    ringkas();
</script>
@endpush
