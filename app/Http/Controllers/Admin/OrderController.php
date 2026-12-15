<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // Menampilkan seluruh pesanan pelanggan
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:pending,processing,shipped,completed,cancelled'],
            'payment_method' => ['nullable', 'in:cod,bank_transfer'],
            'payment_status' => ['nullable', 'in:unpaid,waiting_verification,paid,rejected'],
        ]);

        $search = $validated['search'] ?? null;
        $status = $validated['status'] ?? null;
        $paymentMethod = $validated['payment_method'] ?? null;
        $paymentStatus = $validated['payment_status'] ?? null;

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
            ->when($paymentMethod, function ($query) use ($paymentMethod) {
                $query->where('payment_method', $paymentMethod);
            })
            ->when($paymentStatus, function ($query) use ($paymentStatus) {
                $query->where('payment_status', $paymentStatus);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact(
            'orders',
            'search',
            'status',
            'paymentMethod',
            'paymentStatus'
        ));
    }

    // Menampilkan riwayat dan rekap pembayaran
    public function payments(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['nullable', 'in:cod,bank_transfer'],
            'payment_status' => ['nullable', 'in:unpaid,waiting_verification,paid,rejected'],
        ]);

        $search = $validated['search'] ?? null;
        $paymentMethod = $validated['payment_method'] ?? null;
        $paymentStatus = $validated['payment_status'] ?? null;

        $paymentsQuery = Order::with('user')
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
            ->when($paymentMethod, function ($query) use ($paymentMethod) {
                $query->where('payment_method', $paymentMethod);
            })
            ->when($paymentStatus, function ($query) use ($paymentStatus) {
                $query->where('payment_status', $paymentStatus);
            });

        $totalPayments = (clone $paymentsQuery)->count();

        $paidPayments = (clone $paymentsQuery)
            ->where('payment_status', 'paid')
            ->count();

        $waitingPayments = (clone $paymentsQuery)
            ->where('payment_status', 'waiting_verification')
            ->count();

        $unpaidPayments = (clone $paymentsQuery)
            ->where('payment_status', 'unpaid')
            ->count();

        $rejectedPayments = (clone $paymentsQuery)
            ->where('payment_status', 'rejected')
            ->count();

        $totalPaidAmount = (clone $paymentsQuery)
            ->where('payment_status', 'paid')
            ->sum('total_amount');

        $payments = (clone $paymentsQuery)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', compact(
            'payments',
            'search',
            'paymentMethod',
            'paymentStatus',
            'totalPayments',
            'paidPayments',
            'waitingPayments',
            'unpaidPayments',
            'rejectedPayments',
            'totalPaidAmount'
        ));
    }

    // Mengunduh laporan pembayaran dalam format CSV
    public function exportPayments(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['nullable', 'in:cod,bank_transfer'],
            'payment_status' => ['nullable', 'in:unpaid,waiting_verification,paid,rejected'],
        ]);

        $search = $validated['search'] ?? null;
        $paymentMethod = $validated['payment_method'] ?? null;
        $paymentStatus = $validated['payment_status'] ?? null;

        // Mengambil data sesuai filter yang digunakan admin
        $payments = Order::with('user')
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
            ->when($paymentMethod, function ($query) use ($paymentMethod) {
                $query->where('payment_method', $paymentMethod);
            })
            ->when($paymentStatus, function ($query) use ($paymentStatus) {
                $query->where('payment_status', $paymentStatus);
            })
            ->latest()
            ->get();

        $fileName = 'laporan-pembayaran-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($payments) {
            $handle = fopen('php://output', 'w');

            // BOM agar karakter UTF-8 terbaca dengan baik di Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No.',
                'Nomor Pesanan',
                'Nama Pelanggan',
                'Email',
                'Tanggal Pesanan',
                'Total Pembayaran',
                'Metode Pembayaran',
                'Status Pembayaran',
                'Status Pesanan',
                'Tanggal Lunas',
            ], ';');

            $statusLabels = [
                'unpaid' => 'Belum Dibayar',
                'waiting_verification' => 'Menunggu Verifikasi',
                'paid' => 'Lunas',
                'rejected' => 'Ditolak',
            ];

            $orderStatusLabels = [
                'pending' => 'Menunggu',
                'processing' => 'Diproses',
                'shipped' => 'Dikirim',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];

            foreach ($payments as $index => $payment) {
                fputcsv($handle, [
                    $index + 1,
                    $payment->order_number,
                    $payment->user->name ?? $payment->recipient_name,
                    $payment->user->email ?? '-',
                    $payment->created_at?->format('d/m/Y H:i'),
                    $payment->total_amount,
                    $payment->payment_method === 'cod'
                        ? 'COD'
                        : ($payment->payment_method === 'bank_transfer' ? 'DANA' : '-'),
                    $statusLabels[$payment->payment_status] ?? '-',
                    $orderStatusLabels[$payment->status] ?? '-',
                    $payment->paid_at?->format('d/m/Y H:i') ?? '-',
                ], ';');
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // Menampilkan detail pesanan
    public function show(Order $order)
    {
        $order->load('user', 'items.product');

        return view('admin.orders.show', compact('order'));
    }

    // Memperbarui status pesanan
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

    // Memverifikasi atau menolak bukti pembayaran DANA
    public function verifyPayment(Request $request, Order $order)
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:paid,rejected'],
        ]);

        if ($order->payment_method !== 'bank_transfer') {
            return back()->with(
                'error',
                'Pesanan ini bukan menggunakan pembayaran DANA.'
            );
        }

        DB::transaction(function () use ($order, $validated) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->payment_status !== 'waiting_verification') {
                throw ValidationException::withMessages([
                    'decision' => 'Pembayaran ini tidak sedang menunggu verifikasi.',
                ]);
            }

            if (!$order->payment_proof) {
                throw ValidationException::withMessages([
                    'decision' => 'Bukti pembayaran belum tersedia.',
                ]);
            }

            $now = now();

            $order->update([
                'payment_status' => $validated['decision'],
                'payment_verified_at' => $now,
                'paid_at' => $validated['decision'] === 'paid'
                    ? $now
                    : null,
            ]);
        });

        $message = $validated['decision'] === 'paid'
            ? 'Pembayaran berhasil diverifikasi.'
            : 'Bukti pembayaran berhasil ditolak. Pelanggan dapat mengunggah ulang bukti pembayaran.';

        return back()->with('success', $message);
    }

    // Menandai pembayaran COD sebagai lunas
    public function markCodAsPaid(Order $order)
    {
        if ($order->payment_method !== 'cod') {
            return back()->with(
                'error',
                'Pesanan ini bukan menggunakan pembayaran COD.'
            );
        }

        DB::transaction(function () use ($order) {
            $order = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->payment_status !== 'unpaid') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran ini tidak berstatus belum dibayar.',
                ]);
            }

            if ($order->status !== 'completed') {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran COD hanya dapat ditandai lunas setelah pesanan selesai diterima.',
                ]);
            }

            $now = now();

            $order->update([
                'payment_status' => 'paid',
                'payment_verified_at' => $now,
                'paid_at' => $now,
            ]);
        });

        return back()->with(
            'success',
            'Pembayaran COD berhasil ditandai lunas.'
        );
    }

    // Mengunduh bukti pembayaran pelanggan
    public function downloadPaymentProof(Order $order)
    {
        if (
            !$order->payment_proof ||
            !Storage::disk('local')->exists($order->payment_proof)
        ) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $order->payment_proof
        );
    }
}
