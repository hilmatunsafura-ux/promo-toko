@extends('layouts.app')
@section('title', 'Cara Pakai (Bantuan)')
@section('content')
<div class="bantu" style="border-color:var(--brand)">
    <h5><i class="bi bi-lightbulb"></i> Gambaran singkat</h5>
    <p class="mb-0">Web ini dipakai <b>petugas toko</b>. Petugas memasang promo dan voucher, lalu saat ada pembeli, petugas memakai halaman <b>Transaksi</b>. Diskon dihitung sendiri oleh web, jadi tidak perlu menghitung manual. Pembeli bisa melihat daftar promo di halaman etalase tanpa perlu login.</p>
</div>

<div class="bantu">
    <h5><i class="bi bi-cart-check"></i> Cara melayani pembeli (paling sering dipakai)</h5>
    <ol>
        <li>Buka menu <b>Transaksi (Kasir)</b>.</li>
        <li>Klik produk yang dibeli. Klik lagi untuk menambah jumlahnya.</li>
        <li>Kalau pembeli punya kartu member, pilih namanya di kotak <b>Pelanggan</b>.</li>
        <li>Kalau pembeli punya kode voucher, ketik kodenya lalu klik <b>Pakai</b>.</li>
        <li>Lihat <b>Total bayar</b>, lalu klik tombol oranye <b>Bayar</b>. Struk akan muncul dan bisa dicetak.</li>
    </ol>
    <a href="{{ route('kasir') }}" class="btn btn-primary">Buka halaman Transaksi</a>
</div>

<div class="bantu">
    <h5><i class="bi bi-ticket-perforated"></i> Cara memasang promo diskon</h5>
    <ol>
        <li>Buka menu <b>Menu lainnya</b>, lalu <b>Diskon &amp; Promo</b>.</li>
        <li>Klik <b>Buat promo</b>.</li>
        <li>Isi nama promo, besar diskon, kategori barang yang kena diskon, dan tanggal mulai sampai selesai.</li>
        <li>Klik <b>Simpan promo</b>. Promo langsung berlaku otomatis sesuai tanggalnya.</li>
    </ol>
    <a href="{{ route('promo.create') }}" class="btn btn-primary">Buat promo sekarang</a>
</div>

<div class="bantu">
    <h5><i class="bi bi-percent"></i> Cara membuat voucher</h5>
    <ol>
        <li>Buka <b>Menu lainnya</b>, lalu <b>Voucher</b>, lalu klik <b>Buat voucher</b>.</li>
        <li>Klik tombol <b>Acak</b> untuk membuat kode, atau ketik sendiri, misalnya HEMAT10.</li>
        <li>Isi besar diskon, minimal belanja, dan sampai kapan voucher berlaku.</li>
        <li>Klik <b>Simpan voucher</b>. Kode voucher ini tinggal diberikan ke pembeli.</li>
    </ol>
    <a href="{{ route('voucher.create') }}" class="btn btn-primary">Buat voucher sekarang</a>
</div>

<div class="bantu">
    <h5><i class="bi bi-gem"></i> Cara menjadikan pelanggan VIP (harga lebih murah)</h5>
    <ol>
        <li>Buka <b>Menu lainnya</b>, lalu <b>Pelanggan &amp; VIP</b>.</li>
        <li>Isi nama pelanggan di kotak <b>Tambah pelanggan</b>, pilih level <b>VIP</b>, lalu klik <b>Tambah</b>.</li>
        <li>Untuk pelanggan yang sudah ada, klik tombol <b>Jadikan VIP</b> di barisnya.</li>
        <li>Saat transaksi, pilih nama pelanggan VIP tersebut. Diskon VIP terpasang sendiri.</li>
    </ol>
    <a href="{{ route('member.index') }}" class="btn btn-primary">Buka Pelanggan &amp; VIP</a>
</div>

<div class="bantu">
    <h5><i class="bi bi-eye"></i> Cara menunjukkan promo ke pembeli</h5>
    <ol>
        <li>Klik tombol <b>Bagikan etalase (QR)</b> di halaman Dashboard.</li>
        <li>Minta pembeli memindai kode QR dengan kamera HP, atau buka alamat web yang tertulis.</li>
        <li>Pembeli bisa melihat harga promo, harga VIP, dan voucher tanpa login. Mereka cukup menyebutkan kode voucher ke kasir.</li>
    </ol>
    <a href="{{ route('toko') }}" target="_blank" class="btn btn-primary">Lihat tampilan untuk pembeli</a>
</div>

<div class="bantu">
    <h5><i class="bi bi-eyeglasses"></i> Huruf terlalu kecil atau terlalu besar?</h5>
    <p class="mb-0">Klik tombol <b>Mode Mudah</b> di bagian atas layar. Saat <b>Aktif</b>, huruf dan tombol dibuat lebih besar dan menu disederhanakan. Klik lagi untuk mematikannya.</p>
</div>
@endsection
