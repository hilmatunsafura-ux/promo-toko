<?php
namespace App\Http\Controllers;

use App\Models\PromoUsage;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $r)
    {
        $q = PromoUsage::query();
        if ($r->dari)   $q->whereDate('created_at', '>=', $r->dari);
        if ($r->sampai) $q->whereDate('created_at', '<=', $r->sampai);

        $ringkas = [
            'kali'     => (clone $q)->count(),
            'potongan' => (int) (clone $q)->sum('potongan'),
            'omzet'    => (int) (clone $q)->sum('harga_akhir'),
        ];

        $rekap = (clone $q)->selectRaw('promo_id, COUNT(*) as jumlah, SUM(potongan) as total_potongan')
            ->groupBy('promo_id')->with('promo.category')->orderByDesc('jumlah')->get();

        $detail = (clone $q)->with(['promo', 'product'])->latest()->paginate(10)->withQueryString();

        return view('laporan.index', compact('ringkas', 'rekap', 'detail'));
    }
}
