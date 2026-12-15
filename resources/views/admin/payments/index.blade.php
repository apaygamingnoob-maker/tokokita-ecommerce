@extends('layouts.app')

@section('title', 'Riwayat Pembayaran - Toko Kita')

@section('content')

<style>
    .payments-page {
        padding: 10px 0 35px;
    }

    .payments-header {
        background: linear-gradient(120deg, #14532d, #23834b);
        color: white;
        padding: 30px;
        border-radius: 18px;
        margin-bottom: 25px;
        box-shadow: 0 8px 25px rgba(23, 107, 58, .15);
    }

    .payments-header span {
        display: inline-block;
        background: rgba(255,255,255,.15);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        margin-bottom: 15px;
    }

    .payments-header h2 {
        font-size: 27px;
        margin-bottom: 8px;
    }

    .payments-header p {
        color: rgba(255,255,255,.85);
        font-size: 14px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 17px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        padding: 21px;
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

    .stat-title {
        color: #788078;
        font-size: 13px;
        font-weight: 500;
    }

    .stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 750;
        color: #25352a;
        margin-top: 17px;
    }

    .payment-revenue {
        background: linear-gradient(120deg, #14532d, #23834b);
        color: white;
        padding: 24px;
        border-radius: 16px;
        margin-bottom: 25px;
        box-shadow: 0 7px 20px rgba(23,107,58,.13);
    }

    .payment-revenue p {
        color: rgba(255,255,255,.8);
        font-size: 14px;
    }

    .payment-revenue h2 {
        font-size: 31px;
        margin-top: 12px;
        overflow-wrap: anywhere;
    }

    .filter-panel,
    .table-panel {
        background: white;
        padding: 24px;
        border-radius: 16px;
        border: 1px solid #edf0ed;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
        margin-bottom: 25px;
    }

    .panel-heading {
        margin-bottom: 20px;
    }

    .panel-heading h3 {
        color: #176b3a;
        font-size: 18px;
        margin-bottom: 5px;
    }

    .panel-heading p {
        color: #879087;
        font-size: 13px;
    }

    .filter-form {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr auto auto;
        gap: 12px;
        align-items: end;
    }

    .filter-group label {
        display: block;
        color: #59645a;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .filter-group input,
    .filter-group select {
        width: 100%;
        min-height: 43px;
        padding: 10px 12px;
        border: 1px solid #dfe6df;
        border-radius: 9px;
        outline: none;
        background: white;
        font-size: 13px;
        color: #354237;
    }

    .filter-group input:focus,
    .filter-group select:focus {
        border-color: #23834b;
        box-shadow: 0 0 0 3px rgba(35,131,75,.1);
    }

    .btn-filter,
    .btn-reset {
        min-height: 43px;
        padding: 10px 17px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-filter {
        background: #176b3a;
        color: white;
    }

    .btn-filter:hover {
        background: #14532d;
    }

    .btn-reset {
        background: #edf1ed;
        color: #536053;
    }

    .btn-reset:hover {
        background: #dfe6df;
    }

    .table-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .table-heading h3 {
        color: #176b3a;
        font-size: 18px;
        margin-bottom: 5px;
    }

    .table-heading p {
        color: #879087;
        font-size: 13px;
    }

    .result-count {
        background: #e8f5e9;
        color: #176b3a;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .payment-table {
        width: 100%;
        min-width: 1050px;
        border-collapse: collapse;
    }

    .payment-table th {
        padding: 14px 12px;
        background: #f5f8f5;
        color: #667166;
        font-size: 12px;
        text-align: left;
        font-weight: 700;
        white-space: nowrap;
    }

    .payment-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0ed;
        font-size: 13px;
        color: #465047;
        vertical-align: middle;
    }

    .payment-table tbody tr:hover {
        background: #fafcf9;
    }

    .order-number {
        color: #176b3a;
        font-weight: 700;
    }

    .customer-name {
        font-weight: 650;
        color: #303b32;
    }

    .customer-email {
        display: block;
        color: #879087;
        font-size: 11px;
        margin-top: 4px;
    }

    .payment-method {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .method-cod {
        background: #fff3e0;
        color: #a35a00;
    }

    .method-dana {
        background: #e3f2fd;
        color: #07569a;
    }

    .payment-badge {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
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
        display: inline-block;
        background: #e8f5e9;
        color: #176b3a;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }

    .detail-link:hover {
        background: #d1e7d5;
    }

    .empty-state {
        text-align: center;
        padding: 40px 15px;
        color: #879087;
    }

    .empty-state div {
        font-size: 38px;
        margin-bottom: 10px;
    }

    .empty-state strong {
        color: #536053;
    }

    .pagination-wrapper {
        margin-top: 22px;
    }

    @media (max-width: 950px) {
        .filter-form {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .payments-header {
            padding: 23px 20px;
        }

        .payments-header h2 {
            font-size: 22px;
        }

        .filter-panel,
        .table-panel {
            padding: 18px 14px;
        }

        .filter-form {
            grid-template-columns: 1fr;
        }

        .payment-revenue h2 {
            font-size: 25px;
        }
    }
</style>

<div class="payments-page">

    {{-- Header --}}
    <div class="payments-header">
        <span>ADMINISTRATOR</span>

        <h2>Riwayat dan Rekap Pembayaran</h2>

        <p>
            Pantau seluruh transaksi pembayaran pelanggan Toko Kita,
            termasuk pembayaran COD dan DANA.
        </p>
    </div>

    {{-- Statistik Pembayaran --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Total Transaksi</span>
                <div class="stat-icon" style="background:#e8eaf6;">🧾</div>
            </div>
            <div class="stat-value">
                {{ number_format($totalPayments, 0, ',', '.') }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Pembayaran Lunas</span>
                <div class="stat-icon" style="background:#e8f5e9;">✅</div>
            </div>
            <div class="stat-value">
                {{ number_format($paidPayments, 0, ',', '.') }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Menunggu Verifikasi</span>
                <div class="stat-icon" style="background:#e3f2fd;">⏳</div>
            </div>
            <div class="stat-value">
                {{ number_format($waitingPayments, 0, ',', '.') }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Belum Dibayar</span>
                <div class="stat-icon" style="background:#fff3cd;">💳</div>
            </div>
            <div class="stat-value">
                {{ number_format($unpaidPayments, 0, ',', '.') }}
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-title">Pembayaran Ditolak</span>
                <div class="stat-icon" style="background:#ffebee;">❌</div>
            </div>
            <div class="stat-value">
                {{ number_format($rejectedPayments, 0, ',', '.') }}
            </div>
        </div>

    </div>

    {{-- Total Pembayaran Lunas --}}
    <div class="payment-revenue">
        <p>💰 Total Nominal Pembayaran Lunas</p>

        <h2>
            Rp {{ number_format($totalPaidAmount, 0, ',', '.') }}
        </h2>

        <small>
            Total nominal dari transaksi yang berstatus sudah lunas,
            sesuai pencarian dan filter yang dipilih.
        </small>
    </div>

    {{-- Filter Pembayaran --}}
    <div class="filter-panel">

        <div class="panel-heading">
            <h3>Filter Riwayat Pembayaran</h3>
            <p>Cari transaksi berdasarkan pelanggan, metode, atau status pembayaran.</p>
        </div>

        <form action="{{ route('admin.payments.index') }}"
              method="GET"
              class="filter-form">

            <div class="filter-group">
                <label for="search">Cari Transaksi</label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ $search }}"
                    placeholder="Nomor pesanan / nama / email..."
                >
            </div>

            <div class="filter-group">
                <label for="payment_method">Metode Pembayaran</label>
                <select name="payment_method" id="payment_method">
                    <option value="">Semua Metode</option>
                    <option value="cod" {{ $paymentMethod === 'cod' ? 'selected' : '' }}>
                        COD
                    </option>
                    <option value="bank_transfer" {{ $paymentMethod === 'bank_transfer' ? 'selected' : '' }}>
                        DANA
                    </option>
                </select>
            </div>

            <div class="filter-group">
                <label for="payment_status">Status Pembayaran</label>
                <select name="payment_status" id="payment_status">
                    <option value="">Semua Status</option>
                    <option value="unpaid" {{ $paymentStatus === 'unpaid' ? 'selected' : '' }}>
                        Belum Dibayar
                    </option>
                    <option value="waiting_verification" {{ $paymentStatus === 'waiting_verification' ? 'selected' : '' }}>
                        Menunggu Verifikasi
                    </option>
                    <option value="paid" {{ $paymentStatus === 'paid' ? 'selected' : '' }}>
                        Lunas
                    </option>
                    <option value="rejected" {{ $paymentStatus === 'rejected' ? 'selected' : '' }}>
                        Ditolak
                    </option>
                </select>
            </div>

            <button type="submit" class="btn-filter">
                🔍 Cari
            </button>

            <a href="{{ route('admin.payments.index') }}" class="btn-reset">
                Reset
            </a>

        </form>
    </div>

    {{-- Tabel Riwayat Pembayaran --}}
    <div class="table-panel">

        
<div class="table-heading">
    <div>
        <h3>Daftar Riwayat Pembayaran</h3>
        <p>Seluruh transaksi pembayaran yang tercatat di Toko Kita.</p>
    </div>

    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">

        <span class="result-count">
            {{ $payments->total() }} Transaksi
        </span>

        <a href="{{ route('admin.payments.export', request()->query()) }}"
           style="
                display:inline-flex;
                align-items:center;
                justify-content:center;
                gap:7px;
                background:#176b3a;
                color:white;
                padding:9px 15px;
                border-radius:9px;
                font-size:12px;
                font-weight:700;
                text-decoration:none;
                white-space:nowrap;
           ">
            📥 Export Excel (CSV)
        </a>

    </div>
</div>


        <div class="table-wrapper">

            <table class="payment-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total Pesanan</th>
                        <th>Metode</th>
                        <th>Status Pembayaran</th>
                        <th>Tanggal Lunas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($payments as $payment)

                        @php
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

                            $methodLabel = $payment->payment_method === 'cod'
                                ? 'COD'
                                : ($payment->payment_method === 'bank_transfer' ? 'DANA' : '-');

                            $methodClass = $payment->payment_method === 'cod'
                                ? 'method-cod'
                                : 'method-dana';
                        @endphp

                        <tr>
                            <td>
                                {{ $payments->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="order-number">
                                    {{ $payment->order_number }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-name">
                                    {{ $payment->user->name ?? $payment->recipient_name }}
                                </span>

                                @if ($payment->user?->email)
                                    <span class="customer-email">
                                        {{ $payment->user->email }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $payment->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                <strong>
                                    Rp {{ number_format($payment->total_amount, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>
                                <span class="payment-method {{ $methodClass }}">
                                    {{ $methodLabel }}
                                </span>
                            </td>

                            <td>
                                <span class="payment-badge {{ $paymentClasses[$payment->payment_status] ?? '' }}">
                                    {{ $paymentLabels[$payment->payment_status] ?? ucfirst($payment->payment_status ?? '-') }}
                                </span>
                            </td>

                            <td>
                                @if ($payment->paid_at)
                                    {{ $payment->paid_at->format('d/m/Y H:i') }}
                                @else
                                    <span style="color:#9ca39c;">Belum lunas</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('admin.orders.show', $payment) }}"
                                   class="detail-link">
                                    Detail →
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <div>💳</div>
                                    <strong>Belum Ada Riwayat Pembayaran</strong>
                                    <p>Transaksi pembayaran akan muncul di halaman ini.</p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination-wrapper">
            {{ $payments->links() }}
        </div>

    </div>

</div>

@endsection
