<?php
namespace App\Http\Controllers;

use App\Models\{Category, Product, Promo, Voucher};
use App\Services\HargaService;
use Illuminate\Http\Request;

class EtalaseController extends Controller
{
    // Halaman untuk pembeli, tanpa login
    public function index(Request $r, HargaService $svc)
    {
        $q = Product::with('category');
        if ($r->q)        $q->where('nama', 'like', '%' . $r->q . '%');
        if ($r->kategori) $q->where('category_id', $r->kategori);

        $products = $q->orderBy('nama')->paginate(12)->withQueryString();
        $promos = Promo::berlaku()->with('category')->get();

        $products->getCollection()->transform(function ($p) use ($promos, $svc) {
            $s = $svc->satuan($p, $promos);
            $p->promo_terbaik = $s['promo'];
            $p->harga_promo = $s['harga_promo'];
            $p->persen_hemat = $s['persen'];
            $p->harga_vip = $s['harga_vip'];
            return $p;
        });

        return view('etalase.index', [
            'products' => $products,
            'promos' => $promos,
            'categories' => Category::orderBy('nama')->get(),
            // voucher khusus VIP tidak ditampilkan ke umum
            'vouchers' => Voucher::berlaku()->where('khusus_vip', false)->orderBy('selesai')->get(),
            'adaVip' => Voucher::berlaku()->where('khusus_vip', true)->exists(),
            'vipPersen' => $svc->persenVip(),
            'akhir' => $promos->sortBy('selesai')->first(),
        ]);
    }
}
