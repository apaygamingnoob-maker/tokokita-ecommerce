@extends('layouts.app')

@section('title', 'Detail Pesanan - Toko Kita')

@section('content')

<style>
    .detail-container {
        max-width: 1000px;
        margin: 30px auto;
    }

    .detail-header {
        background: linear-gradient(120deg, #176b3a, #278b50);
        padding: 28px;
        border-radius: 15px;
        color: white;
        margin-bottom: 22px;
    }

    .detail-header h1 {
        font-size: 25px;
        margin-bottom: 9px;
    }

    .detail-header p {
        color: #e2f4e7;
        font-size: 13px;
        margin-bottom: 15px;
    }

    .order-number {
        display: inline-block;
        background: rgba(255,255,255,.16);
        padding: 9px 13px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: bold;
        word-break: break-word;
    }

    .detail-card {
        background: white;
        padding: 23px;
        border-radius: 13px;
        border: 1px solid #edf0ed;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
        margin-bottom: 20px;
    }

    .detail-card h3 {
        color: #26352b;
        font-size: 17px;
        margin-bottom: 19px;
    }

    .detail-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 13px;
    }

    .summary-box {
        background: #f5f8f5;
        padding: 15px;
        border-radius: 9px;
    }

    .summary-label {
        color: #888;
        font-size: 11px;
        margin-bottom: 8px;
    }

    .summary-value {
        color: #26352b;
        font-size: 14px;
        font-weight: bold;
    }

    .detail-status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        text-transform: capitalize;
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

    .detail-table-wrapper {
        overflow-x: auto;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 600px;
    }

    .detail-table th {
        background: #f3f8f4;
        color: #176b3a;
        font-size: 12px;
        text-align: left;
        padding: 14px 12px;
    }

    .detail-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0ed;
        color: #555;
        font-size: 13px;
    }

    .detail-table tr:last-child td {
        border-bottom: none;
    }

    .detail-product-name {
        color: #26352b;
        font-weight: bold;
    }

    .detail-subtotal {
        color: #176b3a;
        font-weight: bold;
        white-space: nowrap;
    }

    .detail-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        background: #f2f8f3;
        padding: 18px;
        border-radius: 10px;
        margin-top: 18px;
    }

    .detail-total-label {
        color: #374151;
        font-weight: bold;
        font-size: 14px;
    }

    .detail-total-price {
        color: #176b3a;
        font-size: 23px;
        font-weight: bold;
    }

    .shipping-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }

    .shipping-item {
        background: #f7faf7;
        padding: 14px;
        border-radius: 9px;
    }

    .shipping-label {
        color: #888;
        font-size: 11px;
        margin-bottom: 7px;
    }

    .shipping-value {
        color: #26352b;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.7;
        overflow-wrap: anywhere;
    }

    .shipping-full {
        grid-column: 1 / -1;
    }

    .back-link {
        display: inline-block;
        color: #176b3a;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
        margin-bottom: 20px;
    }

    .back-link:hover {
        text-decoration: underline;
    }

    .detail-note {
        color: #888;
        font-size: 12px;
        line-height: 1.7;
        margin-top: 15px;
    }

    @media(max-width: 650px) {
        .detail-container {
            margin: 20px auto;
        }

        .detail-header {
            padding: 23px 19px;
        }

        .detail-header h1 {
            font-size: 22px;
        }

        .detail-card {
            padding: 17px;
        }

        .detail-summary {
            grid-template-columns: 1fr;
        }

        .shipping-grid {
            grid-template-columns: 1fr;
        }

        .shipping-full {
            grid-column: auto;
        }

        .detail-total-price {
            font-size: 19px;
        }
    }
</style>

<div class="detail-container">

    {{-- KEMBALI --}}
    <a href="{{ route('customer.orders.index') }}"
       class="back-link">
        ← Kembali ke Riwayat Pesanan
    </a>

    {{-- HEADER PESANAN --}}
    <div class="detail-header">

        <h1>Detail Pesanan</h1>

        <p>
            Berikut informasi lengkap transaksi yang kamu lakukan di Toko Kita.
        </p>

        <div class="order-number">
            No. Pesanan: {{ $order->order_number }}
        </div>

    </div>

    {{-- INFORMASI STATUS --}}
    <div class="detail-card">

        <h3>Informasi Pesanan</h3>

        <div class="detail-summary">

            <div class="summary-box">

                <p class="summary-label">
                    Tanggal Pesanan
                </p>

                <div class="summary-value">
                    {{ $order->created_at->format('d M Y, H:i') }}
                </div>

            </div>

            <div class="summary-box">

                <p class="summary-label">
                    Status Pesanan
                </p>

                <span class="detail-status status-{{ $order->status }}">
                    {{ ucfirst($order->status) }}
                </span>

            </div>

            <div class="summary-box">

                <p class="summary-label">
                    Jumlah Jenis Produk
                </p>

                <div class="summary-value">
                    {{ $order->items->count() }} produk
                </div>

            </div>

        </div>

    </div>

    {{-- RINCIAN PRODUK --}}
    <div class="detail-card">

        <h3>🛒 Rincian Produk</h3>

        <div class="detail-table-wrapper">

            <table class="detail-table">

                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga Satuan</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($order->items as $item)

                        <tr>

                            <td>
                                <span class="detail-product-name">
                                    {{ $item->product_name }}
                                </span>
                            </td>

                            <td>
                                Rp{{ number_format($item->price, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $item->quantity }}
                            </td>

                            <td class="detail-subtotal">
                                Rp{{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        {{-- TOTAL PEMBAYARAN --}}
        <div class="detail-total">

            <span class="detail-total-label">
                Total Pembayaran
            </span>

            <span class="detail-total-price">
                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
            </span>

        </div>

    </div>

    {{-- INFORMASI PENGIRIMAN --}}
    <div class="detail-card">

        <h3>📍 Informasi Pengiriman</h3>

        <div class="shipping-grid">

            <div class="shipping-item">

                <p class="shipping-label">
                    Nama Penerima
                </p>

                <div class="shipping-value">
                    {{ $order->recipient_name }}
                </div>

            </div>

            <div class="shipping-item">

                <p class="shipping-label">
                    Nomor Telepon
                </p>

                <div class="shipping-value">
                    {{ $order->recipient_phone }}
                </div>

            </div>

            <div class="shipping-item shipping-full">

                <p class="shipping-label">
                    Alamat Pengiriman
                </p>

                <div class="shipping-value">
                    {{ $order->shipping_address }}
                </div>

            </div>

            <div class="shipping-item shipping-full">

                <p class="shipping-label">
                    Catatan Pesanan
                </p>

                <div class="shipping-value">
                    {{ $order->notes ?: 'Tidak ada catatan.' }}
                </div>

            </div>

        </div>

        <p class="detail-note">
            Simpan nomor pesanan ini sebagai referensi apabila kamu ingin menanyakan perkembangan transaksi.
        </p>

    </div>

</div>

@endsection
