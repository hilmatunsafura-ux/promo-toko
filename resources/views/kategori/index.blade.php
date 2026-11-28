@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="box"><div class="box-h">Tambah kategori</div>
            <div class="box-b">
                <form method="POST" action="{{ route('kategori.store') }}">
                    @csrf
                    <label class="form-label">Nama kategori</label>
                    <input type="text" name="nama" class="form-control mb-3" placeholder="Contoh: Elektronik" required>
                    <button class="btn btn-primary w-100"><i class="bi bi-plus-lg me-1"></i>Tambah</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="box"><div class="box-h">Daftar kategori</div>
            <div class="table-responsive"><table class="table tbl table-hover">
                <thead><tr><th style="width:60px">No</th><th>Nama</th><th>Jumlah produk</th><th></th></tr></thead>
                <tbody>
                @forelse($categories as $c)
                    <tr>
                        <td>{{ $loop->iteration }}</td><td class="fw-semibold">{{ $c->nama }}</td><td>{{ $c->products_count }} produk</td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('kategori.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini beserta produknya?')">
                                @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty"><i class="bi bi-grid"></i>Belum ada kategori</td></tr>
                @endforelse
                </tbody></table></div>
        </div>
    </div>
</div>
@endsection
