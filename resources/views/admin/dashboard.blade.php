@extends('layouts.app')

@section('title', 'Dashboard Admin - Toko Kita')

@section('content')

<style>
    .admin-dashboard {
        padding: 10px 0 35px;
    }

    .admin-header {
        background: linear-gradient(120deg, #14532d, #23834b);
        color: white;
        padding: 30px;
        border-radius: 18px;
        margin-bottom: 25px;
        box-shadow: 0 8px 25px rgba(23, 107, 58, .15);
    }

    .admin-header h2 {
        font-size: 27px;
        margin-bottom: 8px;
    }

    .admin-header p {
        color: rgba(255,255,255,.85);
        font-size: 14px;
    }

    .admin-header-label {
        display: inline-block;
        background: rgba(255,255,255,.15);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        margin-bottom: 15px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 18px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        padding: 22px;
        border-radius: 15px;
        border: 1px solid #edf0ed;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
        transition: .25s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 22px rgba(0,0,0,.08);
    }

    .stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .stat-title {
        color: #788078;
        font-size: 13px;
        font-weight: 500;
    }

    .stat-value {
        font-size: 29px;
        font-weight: 750;
        color: #25352a;
        margin: 17px 0 8px;
    }

    .stat-link {
        color: #176b3a;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .stat-link:hover {
        text-decoration: underline;
    }

    .admin-panel {
        background: white;
        padding: 24px;
        border-radius: 16px;
        border: 1px solid #edf0ed;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
        margin-bottom: 25px;
    }

    .panel-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .panel-heading h3 {
        color: #176b3a;
        font-size: 18px;
        margin: 0;
    }

    .panel-heading p {
        color: #879087;
        font-size: 13px;
        margin-top: 5px;
    }

    .status-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 14px;
    }

    .status-card {
        padding: 18px;
        border-radius: 12px;
        border: 1px solid transparent;
    }

    .status-card p {
        font-size: 13px;
        color: #687268;
    }

    .status-card h2 {
        font-size: 27px;
        margin-top: 9px;
        color: #27352a;
    }

    .revenue-card {
        background: linear-gradient(120deg, #14532d, #23834b);
        color: white;
        padding: 26px;
        border-radius: 16px;
        margin-bottom: 25px;
        box-shadow: 0 7px 20px rgba(23,107,58,.13);
    }

    .revenue-card p {
        color: rgba(255,255,255,.8);
        font-size: 14px;
    }

    .revenue-card h2 {
        font-size: 32px;
        margin: 12px 0 7px;
        overflow-wrap: anywhere;
    }

    .revenue-card small {
        color: rgba(255,255,255,.8);
    }

    .revenue-breakdown {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        margin-top: 22px;
    }

    .revenue-breakdown-item {
        background: rgba(255,255,255,.12);
        padding: 15px;
        border-radius: 12px;
    }

    .revenue-breakdown-item span {
        display: block;
        color: rgba(255,255,255,.8);
        font-size: 12px;
        margin-bottom: 7px;
    }

    .revenue-breakdown-item strong {
        font-size: 19px;
        overflow-wrap: anywhere;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1000px;
    }

    .admin-table th {
        padding: 14px 12px;
        background: #f5f8f5;
        color: #667166;
        font-size: 12px;
        text-align: left;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0ed;
        font-size: 13px;
        color: #465047;
    }

    .admin-table tbody tr:hover {
        background: #fafcf9;
    }

    .order-number {
        font-weight: 700;
        color: #176b3a;
    }

    .customer-name {
        font-weight: 600;
        color: #303b32;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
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

    .detail-link {
        color: #176b3a;
        font-weight: 700;
        text-decoration: none;
    }

    .detail-link:hover {
        text-decoration: underline;
    }

    .empty-orders {
        padding: 35px 15px;
        text-align: center;
        color: #879087;
    }

    .empty-orders div {
        font-size: 35px;
        margin-bottom: 10px;
    }

    @media (max-width: 600px) {
        .admin-header {
            padding: 23px 20px;
        }

        .admin-header h2 {
            font-size: 22px;
        }

        .admin-panel {
            padding: 18px 14px;
        }

        .stat-card {
            padding: 18px;
        }

        .stat-value {
            font-size: 25px;
        }

        .revenue-card h2 {
            font-size: 26px;
        }

        .revenue-breakdown {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="admin-dashboard">

    {{-- Header --}}
    <div class="admin-header">
        <span class="admin-header-label">ADMINISTRATOR</span>

        <h2>Dashboard Admin</h2>

        <p>
            Selamat datang, {{ auth()->user()->name }}.
            Kelola toko dan pantau aktivitas transaksi Toko Kita melalui halaman ini.
        </p>
    </div>

    {{-- Statistik Utama --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Total Kategori</span>
                <div class="stat-icon" style="background:#e8f5e9;">📂</div>
            </div>
            <div class="stat-value">{{ $totalCategories }}</div>
            <a href="{{ route('admin.categories.index') }}" class="stat-link">
                Kelola Kategori →
            </a>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Total Produk</span>
                <div class="stat-icon" style="background:#e3f2fd;">📦</div>
            </div>
            <div class="stat-value">{{ $totalProducts }}</div>
            <a href="{{ route('admin.products.index') }}" class="stat-link">
                Kelola Produk →
            </a>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Produk Aktif</span>
                <div class="stat-icon" style="background:#e0f2f1;">🛍️</div>
            </div>
            <div class="stat-value">{{ $activeProducts }}</div>
            <span class="stat-title">Produk tersedia di katalog</span>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Total Pelanggan</span>
                <div class="stat-icon" style="background:#f3e5f5;">👥</div>
            </div>
            <div class="stat-value">{{ $totalCustomers }}</div>
            <span class="stat-title">Customer terdaftar</span>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Total Stok</span>
                <div class="stat-icon" style="background:#fff3e0;">📊</div>
            </div>
            <div class="stat-value">
                {{ number_format($totalStock, 0, ',', '.') }}
            </div>
            <span class="stat-title">Akumulasi stok produk</span>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Total Pesanan</span>
                <div class="stat-icon" style="background:#e8eaf6;">🧾</div>
            </div>
            <div class="stat-value">{{ $totalOrders }}</div>
            <a href="{{ route('admin.orders.index') }}" class="stat-link">
                Kelola Pesanan →
            </a>
        </div>

    </div>

    {{-- Ringkasan Status Pesanan --}}
    <div class="admin-panel">

        <div class="panel-heading">
            <div>
                <h3>Ringkasan Status Pesanan</h3>
                <p>Pantau perkembangan transaksi pelanggan.</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="stat-link">
                Lihat Pesanan →
            </a>
        </div>

        <div class="status-grid">

            <div class="status-card" style="background:#fff8e1;">
                <p>Menunggu</p>
                <h2>{{ $pendingOrders }}</h2>
            </div>

            <div class="status-card" style="background:#e3f2fd;">
                <p>Diproses</p>
                <h2>{{ $processingOrders }}</h2>
            </div>

            <div class="status-card" style="background:#ede7f6;">
                <p>Dikirim</p>
                <h2>{{ $shippedOrders }}</h2>
            </div>

            <div class="status-card" style="background:#e8f5e9;">
                <p>Selesai</p>
                <h2>{{ $completedOrders }}</h2>
            </div>

            <div class="status-card" style="background:#ffebee;">
                <p>Dibatalkan</p>
                <h2>{{ $cancelledOrders }}</h2>
            </div>

        </div>
    </div>

    {{-- Ringkasan Metode Pembayaran --}}
    <div class="admin-panel">

        <div class="panel-heading">
            <div>
                <h3>Ringkasan Metode Pembayaran</h3>
                <p>Perbandingan pesanan berdasarkan metode pembayaran pelanggan.</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="stat-link">
                Kelola Pembayaran →
            </a>
        </div>

        <div class="status-grid">

            <div class="status-card" style="background:#e8f5e9;">
                <p>Pesanan COD</p>
                <h2>{{ $totalCodOrders }}</h2>
            </div>

            <div class="status-card" style="background:#e3f2fd;">
                <p>Pesanan DANA</p>
                <h2>{{ $totalDanaOrders }}</h2>
            </div>

        </div>
    </div>

    {{-- Ringkasan Status Pembayaran --}}
    <div class="admin-panel">

        <div class="panel-heading">
            <div>
                <h3>Ringkasan Status Pembayaran</h3>
                <p>Pantau pembayaran pelanggan dan bukti transfer yang perlu diverifikasi.</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="stat-link">
                Periksa Pembayaran →
            </a>
        </div>

        <div class="status-grid">

            <div class="status-card" style="background:#fff8e1;">
                <p>Belum Dibayar</p>
                <h2>{{ $unpaidPayments }}</h2>
            </div>

            <div class="status-card" style="background:#e3f2fd;">
                <p>Menunggu Verifikasi</p>
                <h2>{{ $waitingPayments }}</h2>
            </div>

            <div class="status-card" style="background:#e8f5e9;">
                <p>Sudah Lunas</p>
                <h2>{{ $paidPayments }}</h2>
            </div>

            <div class="status-card" style="background:#ffebee;">
                <p>Pembayaran Ditolak</p>
                <h2>{{ $rejectedPayments }}</h2>
            </div>

        </div>
    </div>

    {{-- Total Pendapatan --}}
    <div class="revenue-card">
        <p>💰 Total Pendapatan Terverifikasi</p>

        <h2>
            Rp {{ number_format($totalRevenue, 0, ',', '.') }}
        </h2>

        <small>
            Akumulasi pesanan dengan status pembayaran sudah lunas.
        </small>

        <div class="revenue-breakdown">

            <div class="revenue-breakdown-item">
                <span>Pendapatan COD</span>
                <strong>
                    Rp {{ number_format($codRevenue, 0, ',', '.') }}
                </strong>
            </div>

            <div class="revenue-breakdown-item">
                <span>Pendapatan DANA</span>
                <strong>
                    Rp {{ number_format($danaRevenue, 0, ',', '.') }}
                </strong>
            </div>

        </div>
    </div>

    {{-- Pesanan Terbaru --}}
    <div class="admin-panel">

        <div class="panel-heading">
            <div>
                <h3>Pesanan Terbaru</h3>
                <p>Daftar lima transaksi terbaru yang masuk ke Toko Kita.</p>
            </div>

            <a href="{{ route('admin.orders.index') }}" class="stat-link">
                Lihat Semua →
            </a>
        </div>

        <div class="table-wrapper">
            <table class="admin-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Total Pembayaran</th>
                        <th>Metode Pembayaran</th>
                        <th>Status Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($recentOrders as $order)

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

                            $paymentLabels = [
                                'unpaid' => 'Belum Dibayar',
                                'waiting_verification' => 'Menunggu Verifikasi',
                                'paid' => 'Lunas',
                                'rejected' => 'Ditolak',
                            ];

                            $paymentClasses = [
                                'unpaid' => 'payment-unpaid',
                                'waiting_verification' => 'payment-waiting',
                                'paid' => 'payment-paid',
                                'rejected' => 'payment-rejected',
                            ];

                            $paymentMethodLabel = $order->payment_method === 'cod'
                                ? 'COD'
                                : ($order->payment_method === 'bank_transfer' ? 'DANA' : '-');
                        @endphp

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <span class="order-number">
                                    {{ $order->order_number }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-name">
                                    {{ $order->user->name ?? $order->recipient_name }}
                                </span>
                            </td>

                            <td>
                                Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                            </td>

                            <td>
                                <strong>{{ $paymentMethodLabel }}</strong>
                            </td>

                            <td>
                                <span class="status-badge {{ $paymentClasses[$order->payment_status] ?? '' }}">
                                    {{ $paymentLabels[$order->payment_status] ?? ucfirst($order->payment_status ?? '-') }}
                                </span>
                            </td>

                            <td>
                                <span class="status-badge {{ $statusClasses[$order->status] ?? '' }}">
                                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="detail-link">
                                    Detail →
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">
                                <div class="empty-orders">
                                    <div>🧾</div>
                                    <strong>Belum Ada Pesanan</strong>
                                    <p>Pesanan pelanggan akan muncul di sini.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection
