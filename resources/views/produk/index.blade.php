@extends('layouts.app')
@section('kicker', 'Fitur 1 · Data produk')
@section('title', 'Data Produk')
@section('sub', 'Daftar barang yang dijual. Kategori dipakai nanti untuk menentukan barang mana yang kena diskon.')
@section('content')
<div class="card2 mb-4">
    <div class="card2-h"><h3>Kategori</h3><span class="hint">Klik kategori untuk menyaring daftar barang di bawah.</span></div>
    <div class="card2-b">
        <div class="d-flex gap-2 flex-wrap mb-3">
            <span class="chip-k semua {{ request('kategori') ? '' : 'on' }}"><a href="{{ route('produk.index') }}">Semua <span class="hint">({{ $total }})</span></a></span>
            @foreach($categories as $c)
                <span class="chip-k {{ request('kategori') == $c->id ? 'on' : '' }}">
                    <a href="{{ route('produk.index', ['kategori' => $c->id]) }}">{{ $c->nama }} <span class="hint">({{ $c->products_count }})</span></a>
                    <form method="POST" action="{{ route('kategori.destroy', $c) }}" onsubmit="return confirm('Hapus kategori {{ $c->nama }} beserta {{ $c->products_count }} produknya?')">
                        @csrf @method('DELETE')<button title="Hapus kategori"><i class="bi bi-x-circle-fill"></i></button>
                    </form>
                </span>
            @endforeach
        </div>
        <form method="POST" action="{{ route('kategori.store') }}" class="d-flex gap-2" style="max-width:440px">
            @csrf
            <input type="text" name="nama" class="form-control" placeholder="Nama kategori baru, misalnya Makanan" required>
            <button class="btn btn-outline-primary text-nowrap"><i class="bi bi-plus-lg"></i> Tambah</button>
        </form>
    </div>
</div>

<div class="card2">
    <div class="card2-h">
        <h3>Daftar barang <span class="hint fw-normal">- {{ $products->total() }} barang{{ request('kategori') ? ' di kategori ini' : '' }}</span></h3>
        <div class="d-flex gap-2 flex-wrap">
            <form method="GET" class="d-flex gap-2">
                @if(request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width:200px" placeholder="Cari barang">
                <button class="btn btn-outline-secondary" aria-label="Cari"><i class="bi bi-search"></i></button>
            </form>
            <a href="{{ route('produk.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah produk</a>
        </div>
    </div>
    <div class="table-responsive"><table class="table tbl table-hover">
        <thead><tr><th>Barang</th><th>Kategori</th><th>Harga</th><th>Stok</th><th></th></tr></thead>
        <tbody>
        @forelse($products as $p)
            <tr>
                <td><div class="d-flex align-items-center gap-3">
                    @if($p->gambar_url)<img class="thumb" src="{{ $p->gambar_url }}" alt="">
                    @else<span class="thumb" style="background:hsl({{ ($p->id * 47) % 360 }},38%,42%)">{{ strtoupper(mb_substr($p->nama, 0, 1)) }}</span>@endif
                    <span class="fw-semibold">{{ $p->nama }}</span></div></td>
                <td>{{ $p->category->nama }}</td>
                <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                <td><span class="pill {{ $p->stok < 10 ? 'pill-berakhir' : 'pill-aktif' }}">{{ $p->stok }}</span></td>
                <td class="text-end text-nowrap">
                    <a href="{{ route('produk.edit', $p) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i> Ubah</a>
                    <form method="POST" action="{{ route('produk.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                        @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="empty"><i class="bi bi-box-seam"></i>Belum ada produk.</td></tr>
        @endforelse
        </tbody></table></div>
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
