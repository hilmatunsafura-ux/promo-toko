<?php
namespace App\Services;

use App\Models\{Member, Order, OrderItem, Product, Promo, PromoUsage, Setting, Voucher};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Semua hitungan harga ada di sini, supaya etalase, kasir, dan struk selalu sama.
 * Urutan: harga normal -> promo -> diskon VIP -> voucher -> total.
 */
class HargaService
{
    public function persenVip(): int
    {
        return max(0, min(90, (int) Setting::ambil('vip_diskon', 10)));
    }

    // Harga satuan sebuah produk (untuk etalase dan kasir)
    public function satuan(Product $p, $promos): array
    {
        $best = $promos
            ->filter(fn($pr) => is_null($pr->category_id) || $pr->category_id == $p->category_id)
            ->sortByDesc(fn($pr) => $pr->hitungPotongan($p->harga))
            ->first();
        $pot = $best ? $best->hitungPotongan($p->harga) : 0;
        $hargaPromo = $p->harga - $pot;
        $vip = $this->persenVip();

        return [
            'promo' => $pot > 0 ? $best : null,
            'harga_promo' => $hargaPromo,
            'persen' => $pot > 0 ? (int) round($pot / $p->harga * 100) : 0,
            'harga_vip' => $hargaPromo - intdiv($hargaPromo * $vip, 100),
        ];
    }

    public function hitung(array $items, ?Member $member, ?string $kode): array
    {
        $gabung = [];
        foreach ($items as $it) {
            $id = (int) ($it['product_id'] ?? 0);
            $qty = (int) ($it['qty'] ?? 0);
            if ($id > 0 && $qty > 0) $gabung[$id] = ($gabung[$id] ?? 0) + $qty;
        }

        $products = Product::whereIn('id', array_keys($gabung))->get()->keyBy('id');
        $promos = Promo::berlaku()->get();

        $baris = [];
        $subtotal = 0;
        $potPromo = 0;
        foreach ($gabung as $id => $qty) {
            $p = $products->get($id);
            if (!$p) continue;
            $sub = $p->harga * $qty;
            $best = $promos
                ->filter(fn($pr) => is_null($pr->category_id) || $pr->category_id == $p->category_id)
                ->sortByDesc(fn($pr) => $pr->hitungPotongan($sub))
                ->first();
            $pot = $best ? $best->hitungPotongan($sub) : 0;
            if ($pot <= 0) { $best = null; $pot = 0; }

            $baris[] = [
                'product_id' => $p->id, 'nama' => $p->nama, 'qty' => $qty, 'harga' => $p->harga,
                'subtotal' => $sub, 'promo_id' => $best ? $best->id : null,
                'promo_nama' => $best ? $best->nama : null, 'potongan_promo' => $pot, 'stok' => $p->stok,
            ];
            $subtotal += $sub;
            $potPromo += $pot;
        }

        $sesudahPromo = $subtotal - $potPromo;

        $vipPersen = ($member && $member->is_vip) ? $this->persenVip() : 0;
        $potVip = intdiv($sesudahPromo * $vipPersen, 100);
        $sesudahVip = $sesudahPromo - $potVip;

        $voucher = null;
        $potVoucher = 0;
        $pesan = null;
        $kode = strtoupper(trim((string) $kode));
        if ($kode !== '') {
            $v = Voucher::where('kode', $kode)->first();
            if (!$v) {
                $pesan = 'Kode voucher "' . $kode . '" tidak ditemukan.';
            } elseif (!$baris) {
                $pesan = 'Pilih produk dulu sebelum memakai voucher.';
            } elseif ($err = $v->cek($sesudahVip, $member)) {
                $pesan = $err;
            } else {
                $voucher = $v;
                $potVoucher = $v->hitungPotongan($sesudahVip);
            }
        }

        return [
            'baris' => $baris,
            'subtotal' => $subtotal,
            'potongan_promo' => $potPromo,
            'vip_persen' => $vipPersen,
            'potongan_vip' => $potVip,
            'voucher' => $voucher,
            'voucher_pesan' => $pesan,
            'potongan_voucher' => $potVoucher,
            'total' => $sesudahVip - $potVoucher,
        ];
    }

    // Simpan transaksi dari hasil hitung()
    public function buatOrder(array $h, ?Member $member, $tanggal = null): Order
    {
        return DB::transaction(function () use ($h, $member, $tanggal) {
            $order = new Order([
                'member_id' => $member ? $member->id : null,
                'voucher_id' => $h['voucher'] ? $h['voucher']->id : null,
                'subtotal' => $h['subtotal'],
                'potongan_promo' => $h['potongan_promo'],
                'potongan_vip' => $h['potongan_vip'],
                'potongan_voucher' => $h['potongan_voucher'],
                'total' => $h['total'],
            ]);
            $order->kode = 'INV-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
            if ($tanggal) {
                $order->created_at = $tanggal;
                $order->updated_at = $tanggal;
            }
            $order->save();

            foreach ($h['baris'] as $b) {
                OrderItem::create([
                    'order_id' => $order->id, 'product_id' => $b['product_id'], 'nama_produk' => $b['nama'],
                    'harga' => $b['harga'], 'qty' => $b['qty'], 'promo_id' => $b['promo_id'],
                    'promo_nama' => $b['promo_nama'], 'potongan_promo' => $b['potongan_promo'],
                ]);

                if ($b['promo_id']) {
                    $u = new PromoUsage([
                        'promo_id' => $b['promo_id'], 'product_id' => $b['product_id'], 'qty' => $b['qty'],
                        'harga_asli' => $b['subtotal'], 'potongan' => $b['potongan_promo'],
                        'harga_akhir' => $b['subtotal'] - $b['potongan_promo'],
                    ]);
                    if ($tanggal) {
                        $u->created_at = $tanggal;
                        $u->updated_at = $tanggal;
                    }
                    $u->save();
                }

                Product::where('id', $b['product_id'])->where('stok', '>=', $b['qty'])->decrement('stok', $b['qty']);
            }

            if ($h['voucher']) $h['voucher']->increment('terpakai');

            // VIP otomatis: jika total belanja pelanggan mencapai batas yang diatur
            if ($member && !$member->is_vip) {
                $batas = (int) Setting::ambil('vip_otomatis', 0);
                if ($batas > 0 && (int) Order::where('member_id', $member->id)->sum('total') >= $batas) {
                    $member->update(['level' => 'vip']);
                    $order->naikVip = true;
                }
            }

            return $order;
        });
    }
}
