<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    

public function index(Request $request)
{
    $search = $request->input('search');
    $status = $request->input('status');

    $orders = Order::with('user')
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        })
        ->when($status, function ($query) use ($status) {
            $query->where('status', $status);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin.orders.index', compact(
        'orders',
        'search',
        'status'
    ));
}



    public function show(Order $order)
    {
        $order->load('user', 'items.product');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,processing,shipped,completed,cancelled'
            ],
        ]);

        DB::transaction(function () use ($order, $validated) {

            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $transitions = [
                'pending' => ['processing', 'cancelled'],
                'processing' => ['shipped', 'cancelled'],
                'shipped' => ['completed'],
                'completed' => [],
                'cancelled' => [],
            ];

            $newStatus = $validated['status'];

            if (!in_array($newStatus, $transitions[$order->status] ?? [])) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status pesanan tidak diperbolehkan.'
                ]);
            }

            // Kembalikan stok jika pesanan dibatalkan
            if ($newStatus === 'cancelled') {
                $orderItems = $order->items()
                    ->lockForUpdate()
                    ->get();

                foreach ($orderItems as $item) {
                    if ($item->product_id) {
                        $product = Product::whereKey($item->product_id)
                            ->lockForUpdate()
                            ->first();

                        if ($product) {
                            $product->increment('stock', $item->quantity);
                        }
                    }
                }
            }

            $order->update([
                'status' => $newStatus
            ]);
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
