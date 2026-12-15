@extends('layouts.app')

@section('title', 'Riwayat Pesanan - Toko Kita')

@section('content')

<style>
    .orders-container {
        max-width: 1050px;
        margin: 30px auto;
    }

    .orders-header {
        background: linear-gradient(120deg, #176b3a, #278b50);
        padding: 32px;
        border-radius: 15px;
        color: white;
        margin-bottom: 27px;
    }

    .orders-header h1 {
        font-size: 26px;
        margin-bottom: 9px;
    }

    .orders-header p {
        color: #e2f4e7;
        font-size: 14px;
        line-height: 1.7;
    }

    .orders-count {
        display: inline-block;
        background: rgba(255,255,255,.16);
        padding: 8px 13px;
        border-radius: 20px;
        margin-top: 15px;
        font-size: 12px;
    }

    .orders-section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .orders-section-title h3 {
        color: #26352b;
        font-size: 18px;
    }

    .orders-section-title p {
        color: #888;
        font-size: 12px;
    }

    .order-card {
        background: white;
        border: 1px solid #edf0ed;
        padding: 22px;
        border-radius: 13px;
        margin-bottom: 17px;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
        transition: .2s;
    }

    .order-card:hover {
        border-color: #c9dfcf;
        box-shadow: 0 7px 20px rgba(0,0,0,.06);
    }

    .order-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        padding-bottom: 17px;
        border-bottom: 1px solid #edf0ed;
        margin-bottom: 18px;
    }

    .order-number-label {
        color: #999;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .order-number {
        color: #176b3a;
        font-weight: bold;
        font-size: 15px;
        word-break: break-word;
    }

    .order-date {
        color: #888;
        font-size: 12px;
        margin-top: 6px;
    }

    .order-status {
        display: inline-block;
        padding: 7px 13px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        text-transform: capitalize;
        white-space: nowrap;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-processing {
        background: #dbeafe;
        color: #1e40af;
    }

    .status-shipped {
        background: #e0e7ff;
        color: #3730a3;
    }

    .status-completed {
        background: #dcfce7;
        color: #166534;
    }

    .status-cancelled {
        background: #fee2e2;
        color: #991b1b;
    }

    .payment-status {
        display: inline-block;
        padding: 7px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        line-height: 1.4;
    }

    .payment-unpaid {
        background: #fef3c7;
        color: #92400e;
    }

    .payment-waiting {
        background: #dbeafe;
        color: #1e40af;
    }

    .payment-paid {
        background: #dcfce7;
        color: #166534;
    }

    .payment-rejected {
        background: #fee2e2;
        color: #991b1b;
    }

    .order-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 19px;
    }

    .order-info-box {
        background: #f7faf7;
        padding: 14px;
        border-radius: 9px;
        min-width: 0;
    }

    .order-info-label {
        color: #888;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .order-info-value {
        color: #26352b;
        font-size: 14px;
        font-weight: bold;
        overflow-wrap: anywhere;
    }

    .order-total {
        color: #176b3a;
        font-size: 19px;
        font-weight: bold;
    }

    .payment-date {
        color: #718071;
        font-size: 11px;
        margin-top: 7px;
        line-height: 1.6;
    }

    .order-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        padding-top: 15px;
        border-top: 1px solid #edf0ed;
    }

    .order-footer-note {
        color: #999;
        font-size: 11px;
    }

    .btn-detail {
        display: inline-block;
        padding: 11px 17px;
        background: #176b3a;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 12px;
        font-weight: bold;
        transition: .2s;
    }

    .btn-detail:hover {
        background: #10552d;
        color: white;
        transform: translateY(-2px);
    }

    .empty-orders {
        background: white;
        border: 1px solid #edf0ed;
        border-radius: 13px;
        text-align: center;
        padding: 55px 20px;
    }

    .empty-orders-icon {
        font-size: 52px;
        margin-bottom: 17px;
    }

    .empty-orders h3 {
        color: #334155;
        margin-bottom: 10px;
    }

    .empty-orders p {
        color: #888;
        font-size: 13px;
        margin-bottom: 22px;
    }

    .btn-shopping {
        display: inline-block;
        padding: 12px 20px;
        background: #176b3a;
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: bold;
    }

    .orders-alert {
        background: #e8f5ec;
        color: #176b3a;
        padding: 13px 16px;
        border-radius: 9px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .pagination-wrapper {
        margin-top: 25px;
    }

    @media(max-width: 600px) {
        .orders-container {
            margin: 20px auto;
        }

        .orders-header {
            padding: 25px 20px;
        }

        .orders-header h1 {
            font-size: 23px;
        }

        .order-card {
            padding: 17px;
        }

        .order-info {
            grid-template-columns: 1fr 1fr;
            gap: 9px;
        }

        .order-info-box {
            padding: 11px;
        }

        .order-total {
            font-size: 16px;
        }

        .order-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .btn-detail {
            text-align: center;
        }

        .orders-section-title h3 {
            font-size: 16px;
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

<div class="orders-container">

    {{-- HEADER --}}
    <div class="orders-header">

        <h1>Riwayat Pesanan</h1>

        <p>
            Pantau semua transaksi, status pesanan, dan pembayaranmu
            melalui halaman riwayat pesanan Toko Kita.
        </p>

        <span class="orders-count">
            🧾 {{ $orders->total() }} transaksi tercatat
        </span>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="orders-alert">
            ✓ {{ session('success') }}
        </div>
    @endif

    {{-- JUDUL DAFTAR --}}
    <div class="orders-section-title">

        <h3>Daftar Transaksi</h3>

        <p>
            Halaman {{ $orders->currentPage() }}
            dari {{ $orders->lastPage() }}
        </p>

    </div>

    {{-- DAFTAR PESANAN --}}
    @forelse($orders as $order)

        <div class="order-card">

            {{-- HEADER PESANAN --}}
            <div class="order-header">

                <div>

                    <div class="order-number-label">
                        NOMOR PESANAN
                    </div>

                    <div class="order-number">
                        {{ $order->order_number }}
                    </div>

                    <div class="order-date">
                        📅 {{ $order->created_at->format('d M Y, H:i') }}
                    </div>

                </div>

                <span class="order-status status-{{ $order->status }}">
                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                </span>

            </div>

            {{-- INFORMASI PESANAN DAN PEMBAYARAN --}}
            <div class="order-info">

                <div class="order-info-box">

                    <p class="order-info-label">
                        Jumlah Jenis Produk
                    </p>

                    <div class="order-info-value">
                        {{ $order->items_count }} produk
                    </div>

                </div>

                <div class="order-info-box">

                    <p class="order-info-label">
                        Total Pembayaran
                    </p>

                    <div class="order-total">
                        Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                    </div>

                </div>

                
        <div class="order-info-box">

    <p class="order-info-label">
        Metode Pembayaran
    </p>

    <div class="order-info-value">
        @if($order->payment_method === 'cod')
            Bayar di Tempat (COD)
        @elseif($order->payment_method === 'bank_transfer')
            DANA
        @else
            Belum ditentukan
        @endif
    </div>

</div>


                <div class="order-info-box">

                    <p class="order-info-label">
                        Status Pembayaran
                    </p>

                    <span class="payment-status {{ $paymentClasses[$order->payment_status] ?? 'payment-unpaid' }}">
                        {{ $paymentLabels[$order->payment_status] ?? ucfirst($order->payment_status ?? 'unpaid') }}
                    </span>

                    @if($order->paid_at)
                        <p class="payment-date">
                            ✓ Dibayar pada
                            {{ $order->paid_at->format('d M Y, H:i') }}
                        </p>
                    @endif

                </div>

            </div>

            {{-- FOOTER --}}
            <div class="order-footer">

                <p class="order-footer-note">
                    Terima kasih telah berbelanja di Toko Kita.
                </p>

                <a
                    href="{{ route('customer.orders.show', $order->id) }}"
                    class="btn-detail"
                >
                    Lihat Detail Pesanan →
                </a>

            </div>

        </div>

    @empty

        <div class="empty-orders">

            <div class="empty-orders-icon">
                🛍️
            </div>

            <h3>Belum Ada Pesanan</h3>

            <p>
                Kamu belum melakukan transaksi di Toko Kita.
                Yuk, temukan produk kebutuhan harianmu!
            </p>

            <a
                href="{{ route('customer.products.index') }}"
                class="btn-shopping"
            >
                Mulai Belanja
            </a>

        </div>

    @endforelse

    {{-- PAGINATION --}}
    <div class="pagination-wrapper">
        {{ $orders->links() }}
    </div>

</div>

@endsection
