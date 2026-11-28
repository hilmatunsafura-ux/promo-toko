<?php
namespace App\Http\Controllers;

use App\Models\{Order, Promo, Voucher};

class DashboardController extends Controller
{
    public function __invoke()
    {
        $hariIni = Order::whereDate('created_at', today());

        return view('dashboard.index', [
            'stat' => [
                'penjualan' => (int) (clone $hariIni)->sum('total'),
                'transaksi' => (clone $hariIni)->count(),
                'promo' => Promo::berlaku()->count(),
                'voucher' => Voucher::berlaku()->count(),
            ],
            'promos' => Promo::berlaku()->with('category')->orderBy('selesai')->take(5)->get(),
            'terakhir' => Order::with('member')->latest()->take(5)->get(),
        ]);
    }
}
