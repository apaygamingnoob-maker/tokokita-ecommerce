@extends('layouts.app')

@section('title', 'Detail Pesanan - Toko Kita')

@section('content')

<style>
    .order-detail-page {
        padding: 10px 0 35px;
    }

    .order-detail-header {
        background: linear-gradient(120deg, #14532d, #23834b);
        padding: 27px;
        border-radius: 16px;
        color: white;
        margin-bottom: 22px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }

    .order-detail-header h2 {
        font-size: 25px;
        margin-bottom: 7px;
    }

    .order-detail-header p {
        color: rgba(255,255,255,.82);
        font-size: 13px;
    }

    .order-back-btn {
        display: inline-block;
        background: white;
        color: #176b3a;
        padding: 11px 17px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .order-back-btn:hover {
        background: #e8f5e9;
        transform: translateY(-2px);
    }

    .order-detail-card {
        background: white;
        padding: 23px;
        border-radius: 15px;
        border: 1px solid #edf0ed;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
        margin-bottom: 20px;
    }

    .order-card-heading {
        color: #176b3a;
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 19px;
    }

    .order-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .order-info-item {
        margin-bottom: 17px;
    }

    .order-info-item:last-child {
        margin-bottom: 0;
    }

    .order-info-label {
        display: block;
        color: #899389;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .order-info-value {
        color: #354236;
        font-size: 14px;
        font-weight: 600;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .order-status-badge {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-processing {
        background: #cfe2ff;
        color: #084298;
    }

    .status-shipped {
        background: #e2d9f3;
        color: #59359a;
    }

    .status-completed {
        background: #d1e7dd;
        color: #146c43;
    }

    .status-cancelled {
        background: #f8d7da;
        color: #842029;
    }

    .payment-unpaid {
        background: #fff3cd;
        color: #856404;
    }

    .payment-waiting {
        background: #cfe2ff;
        color: #084298;
    }

    .payment-paid {
        background: #d1e7dd;
        color: #146c43;
    }

    .payment-rejected {
        background: #f8d7da;
        color: #842029;
    }

    .payment-info-box {
        background: #f5faf5;
        border: 1px solid #e3eee3;
        padding: 19px;
        border-radius: 11px;
        margin-top: 15px;
    }

    .payment-info-box p {
        color: #647564;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 10px;
    }

    .payment-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-top: 16px;
    }

    .payment-btn {
        display: inline-block;
        border: none;
        padding: 11px 17px;
        border-radius: 8px;
        color: white;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: .2s;
    }

    .payment-btn:hover {
        opacity: .88;
        transform: translateY(-1px);
    }

    .payment-btn-approve {
        background: #176b3a;
    }

    .payment-btn-reject {
        background: #dc3545;
    }

    .payment-btn-download {
        background: #2563eb;
    }

    .payment-btn-cod {
        background: #15803d;
    }

    .payment-warning {
        background: #fff8e7;
        border: 1px solid #f5e5b9;
        color: #8a6415;
        padding: 13px 15px;
        border-radius: 9px;
        font-size: 12px;
        margin-top: 15px;
        line-height: 1.7;
    }

    .order-customer-box {
        background: #f5faf5;
        border: 1px solid #e3eee3;
        padding: 18px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .order-customer-avatar {
        width: 48px;
        height: 48px;
        background: #dff1e2;
        color: #176b3a;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .order-customer-box h4 {
        color: #354236;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .order-customer-box p {
        color: #7b877c;
        font-size: 12px;
        overflow-wrap: anywhere;
    }

    .order-table-wrapper {
        overflow-x: auto;
    }

    .order-detail-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .order-detail-table th {
        background: #f4f8f4;
        color: #697569;
        font-size: 12px;
        text-align: left;
        padding: 14px;
    }

    .order-detail-table td {
        padding: 15px 14px;
        border-bottom: 1px solid #edf0ed;
        color: #4d584e;
        font-size: 13px;
    }

    .order-detail-table tbody tr:hover {
        background: #fafcf9;
    }

    .order-product-name {
        color: #354236;
        font-weight: 700;
    }

    .order-money {
        white-space: nowrap;
        font-weight: 600;
    }

    .order-total-box {
        margin-top: 20px;
        padding: 19px;
        border-radius: 11px;
        background: #f2f9f3;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .order-total-box p {
        color: #647564;
        font-size: 13px;
    }

    .order-total-box h2 {
        color: #176b3a;
        font-size: 24px;
    }

    .order-status-form select {
        width: 100%;
        max-width: 380px;
        min-height: 45px;
        padding: 11px 13px;
        border: 1px solid #dfe6df;
        border-radius: 9px;
        background: white;
        margin: 8px 0 15px;
        outline: none;
    }

    .order-status-form select:focus {
        border-color: #23834b;
        box-shadow: 0 0 0 3px rgba(35,131,75,.1);
    }

    .order-update-btn {
        background: #176b3a;
        color: white;
        border: none;
        padding: 12px 21px;
        border-radius: 9px;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .order-update-btn:hover {
        background: #14532d;
        transform: translateY(-1px);
    }

    .order-warning {
        background: #fff8e7;
        border: 1px solid #f5e5b9;
        color: #8a6415;
        padding: 13px 15px;
        border-radius: 9px;
        font-size: 12px;
        margin-top: 16px;
        line-height: 1.7;
    }

    .order-final-notice {
        background: #f1f5f9;
        color: #475569;
        padding: 15px;
        border-radius: 9px;
        font-size: 13px;
    }

    @media(max-width:650px) {
        .order-detail-header {
            padding: 22px 18px;
        }

        .order-detail-header h2 {
            font-size: 21px;
        }

        .order-info-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .order-detail-card {
            padding: 18px 15px;
        }

        .order-total-box h2 {
            font-size: 21px;
        }
    }
</style>

@php
    $statusLabels = [
        'pending' => 'Menunggu',
        'processing' => 'Diproses',
        'shipped' => 'Dikirim',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    $statusClasses = [
        'pending' => 'status-pending',
        'processing' => 'status-processing',
        'shipped' => 'status-shipped',
        'completed' => 'status-completed',
        'cancelled' => 'status-cancelled',
    ];

    $nextStatuses = [
        'pending' => ['processing', 'cancelled'],
        'processing' => ['shipped', 'cancelled'],
        'shipped' => ['completed'],
        'completed' => [],
        'cancelled' => [],
    ];

    $paymentLabels = [
        'unpaid' => 'Belum Dibayar',
        'waiting_verification' => 'Menunggu Verifikasi',
        'paid' => 'Sudah Dibayar',
        'rejected' => 'Pembayaran Ditolak',
    ];

    $paymentClasses = [
        'unpaid' => 'payment-unpaid',
        'waiting_verification' => 'payment-waiting',
        'paid' => 'payment-paid',
        'rejected' => 'payment-rejected',
    ];
@endphp

<div class="order-detail-page">

    {{-- Header --}}
    <div class="order-detail-header">
        <div>
            <h2>Detail Pesanan</h2>
            <p>Informasi lengkap transaksi pelanggan Toko Kita.</p>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="order-back-btn">
            ← Kembali ke Pesanan
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin:8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Informasi pesanan dan penerima --}}
    <div class="order-info-grid">

        <div class="order-detail-card">
            <h3 class="order-card-heading">Informasi Pesanan</h3>

            <div class="order-info-item">
                <span class="order-info-label">Nomor Pesanan</span>
                <div class="order-info-value">{{ $order->order_number }}</div>
            </div>

            <div class="order-info-item">
                <span class="order-info-label">Tanggal Pesanan</span>
                <div class="order-info-value">
                    {{ $order->created_at->format('d F Y, H:i') }}
                </div>
            </div>

            <div class="order-info-item">
                <span class="order-info-label">Status Pesanan</span>
                <span class="order-status-badge {{ $statusClasses[$order->status] ?? '' }}">
                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                </span>
            </div>
        </div>

        <div class="order-detail-card">
            <h3 class="order-card-heading">Informasi Penerima</h3>

            <div class="order-info-item">
                <span class="order-info-label">Nama Penerima</span>
                <div class="order-info-value">{{ $order->recipient_name }}</div>
            </div>

            <div class="order-info-item">
                <span class="order-info-label">Nomor Telepon</span>
                <div class="order-info-value">{{ $order->recipient_phone }}</div>
            </div>

            <div class="order-info-item">
                <span class="order-info-label">Alamat Pengiriman</span>
                <div class="order-info-value" style="white-space:pre-line;">
                    {{ $order->shipping_address }}
                </div>
            </div>

            <div class="order-info-item">
                <span class="order-info-label">Catatan Pesanan</span>
                <div class="order-info-value">
                    {{ $order->notes ?: 'Tidak ada catatan.' }}
                </div>
            </div>
        </div>

    </div>

    {{-- Akun pelanggan --}}
    <div class="order-detail-card">

        <h3 class="order-card-heading">Akun Pelanggan</h3>

        <div class="order-customer-box">
            <div class="order-customer-avatar">👤</div>

            <div>
                <h4>{{ $order->user->name ?? '-' }}</h4>
                <p>{{ $order->user->email ?? 'Email tidak tersedia' }}</p>
            </div>
        </div>

    </div>

    {{-- Informasi pembayaran --}}
    <div class="order-detail-card">

        <h3 class="order-card-heading">Informasi Pembayaran</h3>

        <div class="order-info-grid">

            <div class="order-info-item">
                <span class="order-info-label">Metode Pembayaran</span>

                <div class="order-info-value">
                    @if($order->payment_method === 'cod')
                        Bayar di Tempat (COD)
                    @elseif($order->payment_method === 'bank_transfer')
                        Transfer Bank
                    @else
                        Belum ditentukan
                    @endif
                </div>
            </div>

            <div class="order-info-item">
                <span class="order-info-label">Status Pembayaran</span>

                <span class="order-status-badge {{ $paymentClasses[$order->payment_status] ?? 'payment-unpaid' }}">
                    {{ $paymentLabels[$order->payment_status] ?? ucfirst($order->payment_status ?? 'unpaid') }}
                </span>
            </div>

            <div class="order-info-item">
                <span class="order-info-label">Waktu Verifikasi</span>

                <div class="order-info-value">
                    {{ $order->payment_verified_at
                        ? $order->payment_verified_at->format('d F Y, H:i')
                        : 'Belum diverifikasi' }}
                </div>
            </div>

            <div class="order-info-item">
                <span class="order-info-label">Waktu Pembayaran</span>

                <div class="order-info-value">
                    {{ $order->paid_at
                        ? $order->paid_at->format('d F Y, H:i')
                        : 'Belum dibayar' }}
                </div>
            </div>

        </div>

        {{-- Pembayaran transfer bank --}}
        @if($order->payment_method === 'bank_transfer')

            <div class="payment-info-box">

                <h4 style="color:#176b3a; margin-bottom:10px;">
                    Bukti Transfer Bank
                </h4>

                @if($order->payment_proof)

                    <p>
                        Pelanggan telah mengunggah bukti pembayaran.
                        Admin dapat mengunduh file untuk memeriksa nominal dan
                        informasi transaksi.
                    </p>

                    <div class="payment-actions">

                        <a
                            href="{{ route('admin.orders.paymentProof', $order) }}"
                            class="payment-btn payment-btn-download"
                        >
                            Unduh Bukti Transfer
                        </a>

                    </div>

                @else

                    <p>
                        Pelanggan belum mengunggah bukti transfer.
                    </p>

                @endif

                @if($order->payment_status === 'waiting_verification' && $order->payment_proof)

                    <div class="payment-warning">
                        <strong>Perlu Verifikasi:</strong>
                        Periksa bukti transfer terlebih dahulu sebelum
                        menyetujui atau menolak pembayaran.
                    </div>

                    <div class="payment-actions">

                        <form
                            action="{{ route('admin.orders.verifyPayment', $order) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pembayaran ini?')"
                        >
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="decision" value="paid">

                            <button
                                type="submit"
                                class="payment-btn payment-btn-approve"
                            >
                                ✓ Setujui Pembayaran
                            </button>
                        </form>

                        <form
                            action="{{ route('admin.orders.verifyPayment', $order) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menolak bukti transfer ini?')"
                        >
                            @csrf
                            @method('PATCH')

                            <input type="hidden" name="decision" value="rejected">

                            <button
                                type="submit"
                                class="payment-btn payment-btn-reject"
                            >
                                ✕ Tolak Pembayaran
                            </button>
                        </form>

                    </div>

                @elseif($order->payment_status === 'paid')

                    <div class="payment-info-box">
                        <p style="color:#146c43; margin:0;">
                            <strong>✓ Pembayaran telah diverifikasi dan dinyatakan lunas.</strong>
                        </p>
                    </div>

                @elseif($order->payment_status === 'rejected')

                    <div class="payment-warning">
                        Bukti transfer sebelumnya ditolak.
                        Pelanggan dapat mengunggah ulang bukti pembayaran
                            melalui halaman detail pesanan.
                    </div>

                @elseif($order->payment_status === 'unpaid')

                    <div class="payment-warning">
                        Menunggu pelanggan mengunggah bukti transfer.
                    </div>

                @endif

            </div>

        {{-- Pembayaran COD --}}
        @elseif($order->payment_method === 'cod')

            <div class="payment-info-box">

                <h4 style="color:#176b3a; margin-bottom:10px;">
                    Pembayaran Cash on Delivery
                </h4>

                @if($order->payment_status === 'paid')

                    <p style="color:#146c43;">
                        <strong>✓ Pembayaran COD telah dikonfirmasi lunas.</strong>
                    </p>

                @elseif($order->payment_status === 'unpaid')

                    <p>
                        Pembayaran dilakukan ketika pesanan diterima pelanggan.
                    </p>

                    @if($order->status === 'completed')

                        <div class="payment-warning">
                            Pesanan sudah selesai. Jika pelanggan telah
                            membayar secara langsung, admin dapat mengonfirmasi
                            pembayaran COD sebagai lunas.
                        </div>

                        <div class="payment-actions">

                            <form
                                action="{{ route('admin.orders.markCodAsPaid', $order) }}"
                                method="POST"
                                onsubmit="return confirm('Pastikan pelanggan sudah membayar. Tandai pembayaran COD sebagai lunas?')"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="payment-btn payment-btn-cod"
                                >
                                    ✓ Tandai COD Lunas
                                </button>
                            </form>

                        </div>

                    @elseif($order->status === 'cancelled')

                        <div class="payment-warning">
                            Pesanan telah dibatalkan. Pembayaran COD tidak
                            dapat dikonfirmasi untuk pesanan ini.
                        </div>

                    @else

                        <div class="payment-warning">
                            Tombol konfirmasi COD akan tersedia setelah
                            status pesanan menjadi Selesai.
                        </div>

                    @endif

                @endif

            </div>

        @else

            <div class="payment-warning">
                Metode pembayaran belum ditentukan untuk pesanan ini.
            </div>

        @endif

    </div>

    {{-- Produk yang dipesan --}}
    <div class="order-detail-card">

        <h3 class="order-card-heading">Produk yang Dipesan</h3>

        <div class="order-table-wrapper">

            <table class="order-detail-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Produk</th>
                        <th style="text-align:right;">Harga</th>
                        <th style="text-align:center;">Jumlah</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($order->items as $index => $item)

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                <span class="order-product-name">
                                    {{ $item->product_name }}
                                </span>
                            </td>

                            <td style="text-align:right;">
                                <span class="order-money">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </span>
                            </td>

                            <td style="text-align:center;">
                                {{ $item->quantity }}
                            </td>

                            <td style="text-align:right;">
                                <span class="order-money">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" style="text-align:center; padding:30px;">
                                Tidak ada detail produk pada pesanan ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="order-total-box">
            <p>Total Pembayaran</p>
            <h2>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</h2>
        </div>

    </div>

    {{-- Kelola status pesanan --}}
    <div class="order-detail-card">

        <h3 class="order-card-heading">Kelola Status Pesanan</h3>

        <p style="color:#758075; font-size:13px; margin-bottom:17px;">
            Status pesanan saat ini:
            <strong style="color:#354236;">
                {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
            </strong>
        </p>

        @if(count($nextStatuses[$order->status] ?? []) > 0)

            <form
                action="{{ route('admin.orders.updateStatus', $order) }}"
                method="POST"
                class="order-status-form"
            >
                @csrf
                @method('PATCH')

                <label
                    for="status"
                    style="display:block; font-weight:700; color:#354236; font-size:13px;"
                >
                    Pilih Status Berikutnya
                </label>

                <select name="status" id="status" required>
                    <option value="">-- Pilih Status --</option>

                    @foreach($nextStatuses[$order->status] as $nextStatus)

                        <option
                            value="{{ $nextStatus }}"
                            {{ old('status') === $nextStatus ? 'selected' : '' }}
                        >
                            {{ $statusLabels[$nextStatus] }}
                        </option>

                    @endforeach

                </select>

                <div>
                    <button
                        type="submit"
                        class="order-update-btn"
                        onclick="return confirm('Apakah kamu yakin ingin mengubah status pesanan ini?')"
                    >
                        Perbarui Status
                    </button>
                </div>

            </form>

            @if(in_array('cancelled', $nextStatuses[$order->status]))
                <div class="order-warning">
                    <strong>Perhatian:</strong>
                    Jika pesanan dibatalkan, stok produk akan dikembalikan secara otomatis.
                </div>
            @endif

        @else

            <div class="order-final-notice">
                Pesanan ini sudah berstatus final dan tidak dapat diubah kembali.
            </div>

        @endif

    </div>

</div>

@endsection
