<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    // Menampilkan halaman checkout
    public function index()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($cart->items->isEmpty()) {
            return redirect()
                ->route('customer.cart.index')
                ->with('error', 'Keranjang belanja masih kosong.');
        }

        foreach ($cart->items as $item) {
            if (
                !$item->product ||
                !$item->product->is_active ||
                $item->quantity > $item->product->stock
            ) {
                return redirect()
                    ->route('customer.cart.index')
                    ->with('error', 'Ada produk yang stoknya tidak mencukupi.');
            }
        }

        $total = $cart->items->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('customer.checkout.index', compact(
            'cart',
            'total'
        ));
    }

    // Memproses konfirmasi pesanan
    public function store(Request $request)
    {
        // Validasi data checkout dan metode pembayaran
        $validated = $request->validate([
            'recipient_name' => ['required', 'string', 'max:255'],
            'recipient_phone' => ['required', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:1000'],

            // Metode pembayaran
            'payment_method' => [
                'required',
                'in:cod,bank_transfer'
            ],
        ]);

        $order = DB::transaction(function () use ($validated) {

            // Mengunci keranjang milik pelanggan
            $cart = Cart::where('user_id', auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            // Mengunci daftar barang dalam keranjang
            $cartItems = $cart->items()
                ->lockForUpdate()
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Keranjang belanja masih kosong.',
                ]);
            }

            $orderItems = [];
            $total = 0;

            // Periksa stok dan hitung total terbaru
            foreach ($cartItems as $item) {

                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$product ||
                    !$product->is_active ||
                    $product->stock < $item->quantity
                ) {
                    throw ValidationException::withMessages([
                        'cart' => 'Stok produk ' .
                            ($product?->name ?? 'yang dipilih') .
                            ' tidak mencukupi. Silakan periksa keranjang.',
                    ]);
                }

                $price = (float) $product->price;
                $subtotal = $price * $item->quantity;

                $total += $subtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $price,
                    'quantity' => $item->quantity,
                    'subtotal' => $subtotal,
                ];
            }

            // Membuat nomor pesanan
            $orderNumber = 'ORD-' .
                now()->format('YmdHis') . '-' .
                Str::upper(Str::random(5));

            // Menyimpan data pesanan dan pembayaran
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => $orderNumber,
                'total_amount' => $total,
                'recipient_name' => $validated['recipient_name'],
                'recipient_phone' => $validated['recipient_phone'],
                'shipping_address' => $validated['shipping_address'],
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,

                // Data pembayaran
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'unpaid',
            ]);

            // Menyimpan rincian pesanan dan mengurangi stok
            foreach ($orderItems as $item) {

                $order->items()->create($item);

                Product::whereKey($item['product_id'])
                    ->decrement('stock', $item['quantity']);
            }

            // Mengosongkan keranjang
            $cart->items()->delete();

            return $order;
        });

        return redirect()
            ->route('customer.cart.index')
            ->with(
                'success',
                'Pesanan berhasil dibuat! Nomor pesanan: ' .
                $order->order_number
            );
    }
}
