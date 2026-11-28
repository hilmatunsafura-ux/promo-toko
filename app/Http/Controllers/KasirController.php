<?php
namespace App\Http\Controllers;

use App\Models\{Category, Product, Promo, PromoUsage};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasirController extends Controller
{
    public function index()
    {
        return view('kasir.index', [
            'categories' => Category::withCount(['products as tersedia_count' => fn($q) => $q->where('stok', '>', 0)])->orderBy('nama')->get(),
            'products' => Product::with('category')->where('stok', '>', 0)->orderBy('nama')->get(),
            'promos' => Promo::berlaku()->get(),
            'terbaru' => PromoUsage::with(['promo', 'product'])->latest()->take(8)->get(),
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer|min:1',
        ], [
            'product_id.required' => 'Pilih barang dulu.',
            'qty.min' => 'Jumlah minimal 1.',
        ]);

        $p = Product::findOrFail($data['product_id']);
        if ($data['qty'] > $p->stok) {
            return back()->withInput()->withErrors(['qty' => 'Stok ' . $p->nama . ' hanya ' . $p->stok . '.']);
        }

        $subtotal = $p->harga * $data['qty'];
        $promo = Promo::terbaik(Promo::berlaku()->get(), $p, $subtotal);
        $potongan = $promo ? $promo->hitungPotongan($subtotal) : 0;

        DB::transaction(function () use ($p, $data, $promo, $subtotal, $potongan) {
            if ($promo) {
                PromoUsage::create([
                    'promo_id' => $promo->id, 'product_id' => $p->id, 'qty' => $data['qty'],
                    'harga_asli' => $subtotal, 'potongan' => $potongan, 'harga_akhir' => $subtotal - $potongan,
                ]);
            }
            Product::where('id', $p->id)->where('stok', '>=', $data['qty'])->decrement('stok', $data['qty']);
        });

        return redirect()->route('kasir')->with('hasil', [
            'produk' => $p->nama, 'qty' => $data['qty'], 'subtotal' => $subtotal,
            'promo' => $promo ? $promo->nama : null, 'potongan' => $potongan, 'total' => $subtotal - $potongan,
        ]);
    }
}
