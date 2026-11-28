@extends('layouts.app')
@section('kicker', 'Fitur 1 · Data produk')
@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')
@section('sub', 'Isi dua langkah di bawah, lalu simpan.')
@section('content')
<form method="POST" enctype="multipart/form-data" style="max-width:780px" action="{{ $product->exists ? route('produk.update', $product) : route('produk.store') }}">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="sec">
        <div class="sec-n">1</div>
        <div>
            <h3>Data barang</h3><div class="sub">Nama, kategori, harga, dan jumlah stok.</div>
            <div class="mb-3"><label class="form-label">Nama produk</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $product->nama) }}" placeholder="Contoh: Kopi Susu Gula Aren" required></div>
            <div class="mb-3"><label class="form-label">Kategori</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Pilih kategori</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->nama }}</option>
                    @endforeach
                </select></div>
            <div class="row">
                <div class="col-md-6 mb-2"><label class="form-label">Harga (Rp)</label>
                    <input type="number" name="harga" min="0" class="form-control" value="{{ old('harga', $product->harga) }}" required></div>
                <div class="col-md-6 mb-2"><label class="form-label">Stok</label>
                    <input type="number" name="stok" min="0" class="form-control" value="{{ old('stok', $product->stok ?? 0) }}" required></div>
            </div>
        </div>
    </div>

    <div class="sec">
        <div class="sec-n">2</div>
        <div>
            <h3>Foto produk</h3><div class="sub">Boleh dilewati. Foto persegi paling rapi.</div>
            <div class="d-flex gap-3 align-items-start flex-wrap">
                <img id="prev" class="prev" src="{{ $product->gambar_url ?? '' }}" alt="" @if(!$product->gambar_url) style="display:none" @endif>
                <div class="flex-grow-1" style="min-width:240px">
                    <input type="file" name="gambar" id="gambar" accept="image/png,image/jpeg,image/webp" class="form-control">
                    <div class="form-text">JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                    @if($product->gambar)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="hapus_gambar" value="1" id="hapus">
                            <label class="form-check-label" for="hapus">Hapus foto ini</label>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="pt-3" style="border-top:1px solid var(--line)">
        <button class="btn btn-primary px-4">Simpan produk</button>
        <a href="{{ route('produk.index') }}" class="btn btn-link text-secondary">Batal</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.getElementById('gambar').addEventListener('change', e => {
        const f = e.target.files[0], p = document.getElementById('prev');
        if (!f) return;
        p.src = URL.createObjectURL(f); p.style.display = 'block';
    });
</script>
@endpush
