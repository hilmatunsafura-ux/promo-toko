<?php
namespace App\Http\Controllers;

use App\Models\Order;

class PesananController extends Controller
{
    public function index()
    {
        $orders = Order::with(['member', 'voucher'])->withCount('items')->latest()->paginate(12);
        return view('pesanan.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items', 'member', 'voucher']);
        return view('pesanan.show', compact('order'));
    }
}
