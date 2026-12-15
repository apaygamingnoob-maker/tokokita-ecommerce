<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

    // Mengunggah bukti pembayaran transfer bank
    public function uploadPaymentProof(Request $request, Order $order)
    {
        // Memastikan pesanan milik pelanggan yang sedang login
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Kamu tidak memiliki akses ke pesanan ini.');
        }

        // Memastikan metode pembayaran adalah transfer bank
        if ($order->payment_method !== 'bank_transfer') {
            return back()->with(
                'error',
                'Upload bukti pembayaran hanya tersedia untuk transfer bank.'
            );
        }

        // Upload hanya tersedia untuk pembayaran belum dibayar
        // atau bukti sebelumnya ditolak admin
        if (!in_array($order->payment_status, ['unpaid', 'rejected'])) {
            return back()->with(
                'error',
                'Bukti pembayaran tidak dapat diunggah pada status pembayaran ini.'
            );
        }

        // Validasi file bukti pembayaran
        $validated = $request->validate([
            'payment_proof' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ], [
            'payment_proof.required' => 'Silakan pilih bukti transfer.',
            'payment_proof.file' => 'File yang diunggah tidak valid.',
            'payment_proof.mimes' => 'Bukti transfer harus berupa JPG, JPEG, PNG, atau PDF.',
            'payment_proof.max' => 'Ukuran bukti transfer maksimal 5 MB.',
        ]);

        // Menyimpan file pada penyimpanan lokal Laravel
        $newPath = $validated['payment_proof']->store(
            'payment-proofs',
            'local'
        );

        // Menyimpan lokasi file dan mengubah status pembayaran
        $oldPath = $order->payment_proof;

        try {
            $order->update([
                'payment_proof' => $newPath,
                'payment_status' => 'waiting_verification',
                'payment_verified_at' => null,
                'paid_at' => null,
            ]);
        } catch (\Throwable $e) {
            // Menghapus file baru jika penyimpanan database gagal
            Storage::disk('local')->delete($newPath);

            throw $e;
        }

        // Menghapus bukti transfer sebelumnya jika ada
        if ($oldPath) {
            Storage::disk('local')->delete($oldPath);
        }

        // Kembali ke halaman detail pesanan
        return redirect()
            ->route('customer.orders.show', $order)
            ->with(
                'success',
                'Bukti transfer berhasil diunggah. Silakan tunggu verifikasi admin.'
            );
    }
}
