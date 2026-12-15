@extends('layouts.app')

@section('title', 'Manajemen Pesanan - Toko Kita')

@section('content')

<style>
    .orders-admin-page {
        padding: 10px 0 35px;
    }

    .orders-admin-header {
        background: linear-gradient(120deg, #14532d, #23834b);
        padding: 27px;
        border-radius: 16px;
        color: white;
        margin-bottom: 22px;
    }

    .orders-admin-header h2 {
        font-size: 25px;
        margin-bottom: 7px;
    }

    .orders-admin-header p {
        color: rgba(255,255,255,.82);
        font-size: 13px;
    }

    .orders-summary {
        background: white;
        padding: 20px 23px;
        border-radius: 14px;
        border: 1px solid #edf0ed;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
    }

    .orders-summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #e8f5e9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
    }

    .orders-summary p {
        color: #7a847b;
        font-size: 13px;
    }

    .orders-summary h3 {
        color: #25352a;
        font-size: 24px;
        margin-top: 4px;
    }

    .orders-admin-panel {
        background: white;
        padding: 24px;
        border-radius: 15px;
        border: 1px solid #edf0ed;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
    }

    .orders-panel-heading {
        margin-bottom: 20px;
    }

    .orders-panel-heading h3 {
        color: #176b3a;
        font-size: 17px;
    }

    .orders-panel-heading p {
        color: #879087;
        font-size: 13px;
        margin-top: 5px;
    }

    .orders-filter-form {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 23px;
    }

    .orders-filter-form input,
    .orders-filter-form select {
        min-height: 44px;
        margin: 0;
        border: 1px solid #dfe6df;
        border-radius: 9px;
        padding: 11px 13px;
        outline: none;
        background: white;
    }

    .orders-filter-form input {
        flex: 1;
        min-width: 220px;
    }

    .orders-filter-form select {
        min-width: 175px;
        color: #465047;
    }

    .orders-filter-form input:focus,
    .orders-filter-form select:focus {
        border-color: #23834b;
        box-shadow: 0 0 0 3px rgba(35,131,75,.1);
    }

    .orders-search-btn {
        background: #176b3a;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 12px 21px;
        font-weight: 600;
        cursor: pointer;
    }

    .orders-reset-btn {
        background: #f0f3f0;
        color: #536053;
        padding: 12px 17px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
    }

    .orders-table-wrapper {
        overflow-x: auto;
    }

    .orders-admin-table {
        width: 100%;
        min-width: 1120px;
        border-collapse: collapse;
    }

    .orders-admin-table th {
        background: #f4f8f4;
        color: #697569;
        font-size: 12px;
        text-align: left;
        padding: 14px 12px;
        white-space: nowrap;
    }

    .orders-admin-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0ed;
        color: #4d584e;
        font-size: 13px;
        vertical-align: middle;
    }

    .orders-admin-table tbody tr:hover {
        background: #fafcf9;
    }

    .order-number {
        color: #176b3a;
        font-weight: 700;
        white-space: nowrap;
    }

    .order-customer-name {
        color: #303b32;
        font-weight: 700;
    }

    .order-customer-email {
        display: block;
        color: #879087;
        font-size: 11px;
        margin-top: 4px;
    }

    .order-date {
        white-space: nowrap;
        color: #687268;
    }

    .order-total {
        color: #176b3a;
        font-weight: 700;
        white-space: nowrap;
    }

    .order-status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* Status pesanan */
    .order-pending {
        background: #fff3cd;
        color: #856404;
    }

    .order-processing {
        background: #cfe2ff;
        color: #084298;
    }

    .order-shipped {
        background: #e2d9f3;
        color: #59359a;
    }

    .order-completed {
        background: #d1e7dd;
        color: #146c43;
    }

    .order-cancelled {
        background: #f8d7da;
        color: #842029;
    }

    /* Status pembayaran */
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

    .payment-method {
        font-weight: 700;
        color: #465047;
        white-space: nowrap;
    }

    .order-detail-btn {
        display: inline-block;
        background: #176b3a;
        color: white;
        padding: 8px 13px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        transition: .2s;
    }

    .order-detail-btn:hover {
        background: #14532d;
        transform: translateY(-1px);
    }

    .orders-empty {
        padding: 40px 15px !important;
        text-align: center;
        color: #879087 !important;
    }

    .orders-empty div {
        font-size: 35px;
        margin-bottom: 10px;
    }

    .orders-pagination {
        margin-top: 23px;
    }

    @media(max-width:600px) {
        .orders-admin-header {
            padding: 22px 18px;
        }

        .orders-admin-header h2 {
            font-size: 21px;
        }

        .orders-admin-panel {
            padding: 17px 13px;
        }

        .orders-filter-form {
            align-items: stretch;
        }

        .orders-filter-form input,
        .orders-filter-form select,
        .orders-search-btn,
        .orders-reset-btn {
            width: 100%;
        }
    }
</style>

<div class="orders-admin-page">

    {{-- Header --}}
    <div class="orders-admin-header">
        <h2>Manajemen Pesanan</h2>
        <p>
            Kelola, pantau, dan periksa seluruh transaksi pelanggan Toko Kita.
        </p>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="orders-summary">
        <div class="orders-summary-icon">🧾</div>

        <div>
            <p>Total Pesanan Ditemukan</p>
            <h3>{{ $orders->total() }}</h3>
        </div>
    </div>

    {{-- Panel Pesanan --}}
    <div class="orders-admin-panel">

        <div class="orders-panel-heading">
            <h3>Daftar Transaksi Pesanan</h3>
            <p>
                Cari pesanan berdasarkan pelanggan, status pesanan,
                metode pembayaran, dan status pembayaran.
            </p>
        </div>

        {{-- Pencarian dan Filter --}}
        <form action="{{ route('admin.orders.index') }}"
              method="GET"
              class="orders-filter-form">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nomor pesanan atau nama pelanggan..."
            >

            {{-- Filter status pesanan --}}
            <select name="status">
                <option value="">Semua Status Pesanan</option>
                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>
                    Menunggu
                </option>
                <option value="processing" {{ $status === 'processing' ? 'selected' : '' }}>
                    Diproses
                </option>
                <option value="shipped" {{ $status === 'shipped' ? 'selected' : '' }}>
                    Dikirim
                </option>
                <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>
                    Selesai
                </option>
                <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>
                    Dibatalkan
                </option>
            </select>

            {{-- Filter metode pembayaran --}}
            <select name="payment_method">
                <option value="">Semua Metode Pembayaran</option>
                <option value="cod" {{ $paymentMethod === 'cod' ? 'selected' : '' }}>
                    COD
                </option>
                <option value="bank_transfer" {{ $paymentMethod === 'bank_transfer' ? 'selected' : '' }}>
                    DANA
                </option>
            </select>

            {{-- Filter status pembayaran --}}
            <select name="payment_status">
                <option value="">Semua Status Pembayaran</option>
                <option value="unpaid" {{ $paymentStatus === 'unpaid' ? 'selected' : '' }}>
                    Belum Dibayar
                </option>
                <option value="waiting_verification" {{ $paymentStatus === 'waiting_verification' ? 'selected' : '' }}>
                    Menunggu Verifikasi
                </option>
                <option value="paid" {{ $paymentStatus === 'paid' ? 'selected' : '' }}>
                    Sudah Dibayar
                </option>
                <option value="rejected" {{ $paymentStatus === 'rejected' ? 'selected' : '' }}>
                    Ditolak
                </option>
            </select>

            <button type="submit" class="orders-search-btn">
                Cari Pesanan
            </button>

            <a href="{{ route('admin.orders.index') }}"
               class="orders-reset-btn">
                Reset
            </a>

        </form>

        {{-- Tabel --}}
        <div class="orders-table-wrapper">

            <table class="orders-admin-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total Pembayaran</th>
                        <th>Metode Pembayaran</th>
                        <th>Status Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($orders as $index => $order)

                        @php
                            $statusLabels = [
                                'pending' => 'Menunggu',
                                'processing' => 'Diproses',
                                'shipped' => 'Dikirim',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ];

                            $statusClasses = [
                                'pending' => 'order-pending',
                                'processing' => 'order-processing',
                                'shipped' => 'order-shipped',
                                'completed' => 'order-completed',
                                'cancelled' => 'order-cancelled',
                            ];

                            $paymentMethodLabels = [
                                'cod' => 'COD',
                                'bank_transfer' => 'DANA',
                            ];

                            $paymentStatusLabels = [
                                'unpaid' => 'Belum Dibayar',
                                'waiting_verification' => 'Menunggu Verifikasi',
                                'paid' => 'Sudah Dibayar',
                                'rejected' => 'Ditolak',
                            ];

                            $paymentStatusClasses = [
                                'unpaid' => 'payment-unpaid',
                                'waiting_verification' => 'payment-waiting',
                                'paid' => 'payment-paid',
                                'rejected' => 'payment-rejected',
                            ];
                        @endphp

                        <tr>

                            <td>
                                {{ $orders->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="order-number">
                                    {{ $order->order_number }}
                                </span>
                            </td>

                            <td>
                                <span class="order-customer-name">
                                    {{ $order->user->name ?? $order->recipient_name }}
                                </span>

                                <span class="order-customer-email">
                                    {{ $order->user->email ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="order-date">
                                    {{ $order->created_at->format('d/m/Y H:i') }}
                                </span>
                            </td>

                            <td>
                                <span class="order-total">
                                    Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                </span>
                            </td>

                            {{-- Metode pembayaran --}}
                            <td>
                                <span class="payment-method">
                                    {{ $paymentMethodLabels[$order->payment_method] ?? 'Belum Ditentukan' }}
                                </span>
                            </td>

                            {{-- Status pembayaran --}}
                            <td>
                                <span class="order-status-badge {{ $paymentStatusClasses[$order->payment_status] ?? 'payment-unpaid' }}">
                                    {{ $paymentStatusLabels[$order->payment_status] ?? 'Belum Ditentukan' }}
                                </span>
                            </td>

                            {{-- Status pesanan --}}
                            <td>
                                <span class="order-status-badge {{ $statusClasses[$order->status] ?? '' }}">
                                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                </span>
                            </td>

                            {{-- Detail --}}
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="order-detail-btn">
                                    Detail →
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="orders-empty">
                                <div>🧾</div>
                                <strong>Pesanan Tidak Ditemukan</strong>
                                <p>
                                    Belum ada pesanan yang sesuai dengan pencarian atau filter.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="orders-pagination">
            {{ $orders->links() }}
        </div>

    </div>

</div>

@endsection
