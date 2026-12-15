<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    // Menampilkan seluruh riwayat pesanan pelanggan
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('customer.orders.index', compact('orders'));
    }

    // Menampilkan detail pesanan
    public function show(Order $order)
    {
        // Memastikan pelanggan hanya melihat pesanannya sendiri
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Kamu tidak memiliki akses ke pesanan ini.');
        }

        $order->load('items.product');

        return view('customer.orders.show', compact('order'));
    }
}
