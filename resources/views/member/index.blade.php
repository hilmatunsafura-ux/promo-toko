@extends('layouts.app')
@section('title', 'Pelanggan & VIP')
@section('content')
<div class="tip"><i class="bi bi-info-circle"></i><div><b>Cara kerja:</b> pelanggan VIP mendapat <b>harga lebih murah</b> otomatis di Kasir. Pelanggan bisa dijadikan VIP <b>manual</b> (satu klik) atau <b>otomatis</b> saat total belanjanya mencapai batas yang Anda tentukan.</div></div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="fstep">
            <div class="fstep-h"><span class="fstep-n">1</span><div><b>Atur aturan VIP</b><small>Sekali saja</small></div></div>
            <div class="fstep-b">
                <form method="POST" action="{{ route('member.setting') }}">
                    @csrf
                    <div class="mb-3"><label class="form-label">Potongan tambahan untuk VIP</label>
                        <div class="input-group"><input type="number" name="vip_diskon" min="0" max="50" value="{{ $vipPersen }}" class="form-control" required><span class="input-group-text">%</span></div>
                        <div class="form-text">Diberikan setelah diskon promo.</div></div>
                    <div class="mb-3"><label class="form-label">Jadi VIP otomatis jika total belanja</label>
                        <div class="input-group"><span class="input-group-text">Rp</span><input type="number" name="vip_otomatis" min="0" value="{{ $vipOtomatis }}" class="form-control"></div>
                        <div class="form-text">Contoh: 500000. Isi <b>0</b> jika tidak mau otomatis.</div></div>
                    <button class="btn btn-primary w-100">Simpan aturan</button>
                </form>
            </div>
        </div>
        <div class="fstep">
            <div class="fstep-h"><span class="fstep-n">2</span><div><b>Tambah pelanggan</b><small>Nama saja sudah cukup</small></div></div>
            <div class="fstep-b">
                <form method="POST" action="{{ route('member.store') }}">
                    @csrf
                    <div class="mb-3"><label class="form-label">Nama</label><input type="text" name="nama" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">No. HP <span class="hint fw-normal">(boleh kosong)</span></label><input type="text" name="telepon" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Level</label>
                        <select name="level" class="form-select">
                            <option value="reguler">Pelanggan biasa</option>
                            <option value="vip">VIP (harga lebih murah)</option>
                        </select></div>
                    <button class="btn btn-outline-primary w-100"><i class="bi bi-plus-lg me-1"></i>Tambah pelanggan</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="box"><div class="box-h">Daftar pelanggan</div>
            <div class="table-responsive"><table class="table tbl table-hover">
                <thead><tr><th>Nama</th><th>Level</th><th>Transaksi</th><th></th></tr></thead>
                <tbody>
                @forelse($members as $m)
                    <tr>
                        <td><div class="fw-semibold">{{ $m->nama }}</div><div class="hint">{{ $m->telepon ?: 'Tanpa nomor HP' }}</div></td>
                        <td>@if($m->is_vip)<span class="st st-vip"><i class="bi bi-gem"></i> VIP</span>@else<span class="st st-tidak-aktif">Biasa</span>@endif</td>
                        <td>{{ $m->orders_count }}x</td>
                        <td class="text-end text-nowrap">
                            <form method="POST" action="{{ route('member.level', $m) }}" class="d-inline">@csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-primary">{{ $m->is_vip ? 'Jadikan biasa' : 'Jadikan VIP' }}</button></form>
                            <form method="POST" action="{{ route('member.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">@csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty"><i class="bi bi-people"></i>Belum ada pelanggan</td></tr>
                @endforelse
                </tbody></table></div>
        </div>
    </div>
</div>
@endsection
