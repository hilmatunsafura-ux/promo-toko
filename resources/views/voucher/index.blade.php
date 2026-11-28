@extends('layouts.app')
@section('title', 'Voucher')
@section('content')
<div class="tip"><i class="bi bi-info-circle"></i><div><b>Cara kerja:</b> voucher adalah <b>kode</b> yang diberikan ke pembeli. Saat membayar, kasir mengetik kodenya di halaman Kasir, dan potongan terpasang otomatis.</div></div>

<div class="box">
    <div class="box-h"><span>Daftar voucher</span>
        <a href="{{ route('voucher.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Buat voucher baru</a></div>
    <div class="table-responsive"><table class="table tbl table-hover">
        <thead><tr><th>Kode</th><th>Potongan</th><th>Syarat</th><th>Sampai</th><th>Dipakai</th><th>Status</th><th></th></tr></thead>
        <tbody>
        @forelse($vouchers as $v)
            <tr>
                <td><code class="fw-bold fs-6" style="color:var(--brand)">{{ $v->kode }}</code>
                    <div class="hint">{{ $v->nama }} @if($v->khusus_vip)<span class="st st-vip"><i class="bi bi-gem"></i> VIP</span>@endif</div></td>
                <td><span class="st tone-o">{{ $v->label }}</span>@if($v->maks_potongan)<div class="hint">maks Rp {{ number_format($v->maks_potongan, 0, ',', '.') }}</div>@endif</td>
                <td>Min. Rp {{ number_format($v->min_belanja, 0, ',', '.') }}</td>
                <td class="text-nowrap">{{ $v->selesai->format('d/m/Y') }}</td>
                <td>{{ $v->terpakai }}{{ $v->kuota ? ' dari '.$v->kuota : 'x' }}</td>
                <td><span class="st st-{{ \Illuminate\Support\Str::slug($v->status) }}">{{ $v->status }}</span></td>
                <td class="text-end text-nowrap">
                    <form method="POST" action="{{ route('voucher.toggle', $v) }}" class="d-inline">@csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-primary">{{ $v->is_active ? 'Matikan' : 'Nyalakan' }}</button></form>
                    <a href="{{ route('voucher.edit', $v) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Ubah</a>
                    <form method="POST" action="{{ route('voucher.destroy', $v) }}" class="d-inline" onsubmit="return confirm('Hapus voucher ini?')">@csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="empty"><i class="bi bi-percent"></i>Belum ada voucher. <a href="{{ route('voucher.create') }}">Buat voucher pertama</a></td></tr>
        @endforelse
        </tbody></table></div>
</div>
<div class="mt-3">{{ $vouchers->links() }}</div>
@endsection
