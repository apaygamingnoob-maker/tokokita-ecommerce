@extends('layouts.app')

@section('title', 'Detail Pesanan - Toko Kita')

@section('content')

@php
    $paymentStatusLabels = [
        'unpaid' => 'Belum Dibayar',
        'waiting_verification' => 'Menunggu Verifikasi',
        'paid' => 'Sudah Dibayar',
        'rejected' => 'Pembayaran Ditolak',
    ];

    $paymentStatusClasses = [
        'unpaid' => 'payment-unpaid',
        'waiting_verification' => 'payment-waiting',
        'paid' => 'payment-paid',
        'rejected' => 'payment-rejected',
    ];

    $paymentStatus = $order->payment_status ?? 'unpaid';

    $canUploadProof = $order->payment_method === 'bank_transfer'
        && in_array($paymentStatus, ['unpaid', 'rejected'])
        && !in_array($order->status, ['cancelled', 'completed']);

    $danaNumber = '083119740940';
    $danaRecipient = auth()->user()->name;
@endphp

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

    /* INFORMASI PEMBAYARAN */

    .payment-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 13px;
    }

    .payment-box {
        background: #f5f8f5;
        padding: 16px;
        border-radius: 9px;
    }

    .payment-label {
        color: #888;
        font-size: 11px;
        margin-bottom: 8px;
    }

    .payment-value {
        color: #26352b;
        font-size: 14px;
        font-weight: bold;
    }

    .payment-status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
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

    .payment-info {
        padding: 15px;
        border-radius: 9px;
        font-size: 12px;
        line-height: 1.7;
        margin-top: 17px;
    }

    .payment-info.info-blue {
        background: #eff6ff;
        color: #1e40af;
    }

    .payment-info.info-green {
        background: #f0fdf4;
        color: #166534;
    }

    .payment-info.info-yellow {
        background: #fffbeb;
        color: #92400e;
    }

    .payment-info.info-red {
        background: #fef2f2;
        color: #991b1b;
    }

    /* KARTU DANA */

    .dana-card {
        background: linear-gradient(135deg, #e8f2ff, #f3f8ff);
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        padding: 20px;
        margin-top: 20px;
    }

    .dana-title {
        color: #0756a5;
        font-size: 17px;
        font-weight: bold;
        margin-bottom: 17px;
    }

    .dana-item {
        margin-bottom: 15px;
    }

    .dana-label {
        display: block;
        color: #64748b;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .dana-value {
        color: #1e293b;
        font-size: 15px;
        font-weight: bold;
        overflow-wrap: anywhere;
    }

    .dana-number {
        font-size: 23px;
        color: #0756a5;
        letter-spacing: 1px;
    }

    .dana-amount {
        color: #166534;
        font-size: 22px;
    }

    .copy-dana-btn {
        background: #0874d1;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 16px;
        font-size: 12px;
        font-weight: bold;
        cursor: pointer;
        transition: .2s;
        margin-top: 5px;
    }

    .copy-dana-btn:hover {
        background: #0756a5;
        transform: translateY(-1px);
    }

    .copy-message {
        color: #166534;
        font-size: 12px;
        margin-top: 9px;
        display: none;
    }

    .payment-form {
        margin-top: 20px;
        padding: 18px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
    }

    .payment-form h4 {
        color: #26352b;
        font-size: 15px;
        margin-bottom: 8px;
    }

    .payment-form p {
        color: #777;
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 14px;
    }

    .payment-file {
        display: block;
        width: 100%;
        padding: 12px;
        border: 1px dashed #a7b8aa;
        border-radius: 8px;
        background: #f8faf8;
        font-size: 12px;
        box-sizing: border-box;
        margin-bottom: 13px;
    }

    .payment-file:focus {
        outline: 2px solid #176b3a;
    }

    .payment-btn {
        background: #176b3a;
        color: white;
        border: none;
        padding: 12px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
        transition: .2s;
    }

    .payment-btn:hover {
        background: #10552d;
        transform: translateY(-1px);
    }

    .payment-file-name {
        color: #176b3a;
        font-size: 12px;
        margin-top: 10px;
        overflow-wrap: anywhere;
    }

    .payment-date {
        color: #64748b;
        font-size: 11px;
        margin-top: 9px;
        line-height: 1.6;
    }

    .alert-success {
        background: #dcfce7;
        color: #166534;
        padding: 13px 16px;
        border-radius: 9px;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
        padding: 13px 16px;
        border-radius: 9px;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .alert-error ul {
        margin: 7px 0 0 18px;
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

        .shipping-grid,
        .payment-grid {
            grid-template-columns: 1fr;
        }

        .shipping-full {
            grid-column: auto;
        }

        .detail-total-price {
            font-size: 19px;
        }

        .payment-btn,
        .copy-dana-btn {
            width: 100%;
        }

        .dana-number {
            font-size: 20px;
        }
    }
</style>

<div class="detail-container">

    {{-- KEMBALI --}}
    <a href="{{ route('customer.orders.index') }}" class="back-link">
        ← Kembali ke Riwayat Pesanan
    </a>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <strong>Terjadi kesalahan:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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

    {{-- INFORMASI STATUS PESANAN --}}
    <div class="detail-card">

        <h3>Informasi Pesanan</h3>

        <div class="detail-summary">

            <div class="summary-box">
                <p class="summary-label">Tanggal Pesanan</p>

                <div class="summary-value">
                    {{ $order->created_at->format('d M Y, H:i') }}
                </div>
            </div>

            <div class="summary-box">
                <p class="summary-label">Status Pesanan</p>

                <span class="detail-status status-{{ $order->status }}">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <div class="summary-box">
                <p class="summary-label">Jumlah Jenis Produk</p>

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

        <div class="detail-total">

            <span class="detail-total-label">
                Total Pembayaran
            </span>

            <span class="detail-total-price">
                Rp{{ number_format($order->total_amount, 0, ',', '.') }}
            </span>

        </div>

    </div>

    {{-- INFORMASI PEMBAYARAN --}}
    <div class="detail-card">

        <h3>💳 Informasi Pembayaran</h3>

        <div class="payment-grid">

            <div class="payment-box">

                <p class="payment-label">
                    Metode Pembayaran
                </p>

                <div class="payment-value">
                    @if($order->payment_method === 'cod')
                        Bayar di Tempat (COD)
                    @elseif($order->payment_method === 'bank_transfer')
                        DANA
                    @else
                        Belum ditentukan
                    @endif
                </div>

            </div>

            <div class="payment-box">

                <p class="payment-label">
                    Status Pembayaran
                </p>

                <span class="payment-status {{ $paymentStatusClasses[$paymentStatus] ?? 'payment-unpaid' }}">
                    {{ $paymentStatusLabels[$paymentStatus] ?? ucfirst($paymentStatus) }}
                </span>

                @if($order->payment_verified_at)
                    <div class="payment-date">
                        ✓ Diverifikasi admin:
                        {{ $order->payment_verified_at->format('d M Y, H:i') }}
                    </div>
                @endif

                @if($order->paid_at)
                    <div class="payment-date">
                        ✓ Waktu pembayaran:
                        {{ $order->paid_at->format('d M Y, H:i') }}
                    </div>
                @endif

            </div>

        </div>

        {{-- PEMBAYARAN COD --}}
        @if($order->payment_method === 'cod')

            @if($paymentStatus === 'paid')

                <div class="payment-info info-green">
                    <strong>Pembayaran berhasil.</strong><br>
                    Pembayaran pesanan COD ini telah dikonfirmasi oleh admin.

                    @if($order->payment_verified_at)
                        <div class="payment-date">
                            Waktu konfirmasi admin:
                            {{ $order->payment_verified_at->format('d M Y, H:i') }}
                        </div>
                    @endif
                </div>

            @else

                <div class="payment-info info-yellow">
                    <strong>Pembayaran COD.</strong><br>
                    Silakan lakukan pembayaran secara langsung kepada petugas ketika pesanan diterima.
                    Status pembayaran akan diperbarui setelah admin mengonfirmasi pembayaran.
                </div>

            @endif

        {{-- PEMBAYARAN DANA --}}
        @elseif($order->payment_method === 'bank_transfer')

            {{-- INFORMASI REKENING DANA --}}
            @if($paymentStatus !== 'paid' && !in_array($order->status, ['cancelled', 'completed']))

                <div class="dana-card">

                    <div class="dana-title">
                        💙 Informasi Transfer DANA
                    </div>

                    <div class="dana-item">

                        <span class="dana-label">
                            Metode Pembayaran
                        </span>

                        <div class="dana-value">
                            DANA
                        </div>

                    </div>

                    <div class="dana-item">

                        <span class="dana-label">
                            Nomor DANA Tujuan
                        </span>

                        <div class="dana-value dana-number">
                            {{ $danaNumber }}
                        </div>

                        <button
                            type="button"
                            class="copy-dana-btn"
                            onclick="copyDanaNumber()"
                        >
                            📋 Salin Nomor DANA
                        </button>

                        <div id="copyDanaMessage" class="copy-message">
                            Nomor DANA berhasil disalin!
                        </div>

                    </div>

                    <div class="dana-item">

                        <span class="dana-label">
                            Nama Penerima
                        </span>

                        <div class="dana-value">
                            {{ $danaRecipient }}
                        </div>

                    </div>

                    <div class="dana-item" style="margin-bottom: 0;">

                        <span class="dana-label">
                            Jumlah yang Harus Dibayar
                        </span>

                        <div class="dana-value dana-amount">
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </div>

                    </div>

                    <div class="payment-info info-blue" style="margin-bottom: 0;">
                        <strong>Petunjuk Pembayaran:</strong>
                        <ol style="padding-left: 18px; margin-top: 8px;">
                            <li>Buka aplikasi DANA.</li>
                            <li>Pilih menu Kirim atau Transfer.</li>
                            <li>Masukkan nomor DANA tujuan di atas.</li>
                            <li>Pastikan informasi penerima sesuai sebelum melanjutkan.</li>
                            <li>Transfer sesuai nominal total pesanan.</li>
                            <li>Simpan bukti transaksi untuk diunggah ke Toko Kita.</li>
                        </ol>
                    </div>

                </div>

            @endif

            @if($paymentStatus === 'paid')

                <div class="payment-info info-green">
                    <strong>Pembayaran berhasil diverifikasi!</strong><br>
                    Pembayaran pesanan kamu telah diterima dan dikonfirmasi oleh admin.

                    @if($order->payment_verified_at)
                        <div class="payment-date">
                            Waktu verifikasi:
                            {{ $order->payment_verified_at->format('d M Y, H:i') }}
                        </div>
                    @endif

                    @if($order->paid_at)
                        <div class="payment-date">
                            Waktu pembayaran:
                            {{ $order->paid_at->format('d M Y, H:i') }}
                        </div>
                    @endif
                </div>

            @elseif($paymentStatus === 'waiting_verification')

                <div class="payment-info info-blue">
                    <strong>Bukti transfer berhasil diunggah.</strong><br>
                    Pembayaran kamu sedang menunggu pemeriksaan dan verifikasi dari admin.

                    @if($order->payment_proof)
                        <div class="payment-file-name">
                            <strong>File bukti:</strong>
                            {{ basename($order->payment_proof) }}
                        </div>
                    @endif
                </div>

            @elseif($paymentStatus === 'rejected')

                <div class="payment-info info-red">
                    <strong>Bukti pembayaran ditolak.</strong><br>
                    Silakan periksa kembali bukti transfer kamu dan unggah ulang bukti pembayaran yang benar.
                </div>

            @else

                <div class="payment-info info-yellow">
                    <strong>Menunggu pembayaran.</strong><br>
                    Silakan lakukan transfer sesuai total pesanan dan unggah bukti pembayaran melalui formulir di bawah ini.
                </div>

            @endif

            {{-- FORM UPLOAD BUKTI TRANSFER --}}
            @if($canUploadProof)

                <div class="payment-form">

                    <h4>📤 Upload Bukti Transfer</h4>

                    <p>
                        Pilih file bukti transfer yang sudah kamu lakukan.
                        Format yang diperbolehkan adalah JPG, JPEG, PNG, atau PDF
                        dengan ukuran maksimal 5 MB.
                    </p>

                    <form
                        action="{{ route('customer.orders.payment-proof', $order) }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >

                        @csrf

                        <input
                            type="file"
                            name="payment_proof"
                            class="payment-file"
                            accept=".jpg,.jpeg,.png,.pdf"
                            required
                        >

                        @error('payment_proof')
                            <small style="color: #dc2626; display: block; margin-bottom: 12px;">
                                {{ $message }}
                            </small>
                        @enderror

                        <button type="submit" class="payment-btn">
                            Upload Bukti Pembayaran
                        </button>

                    </form>

                </div>

            @endif

        @endif

        <p class="detail-note">
            Simpan bukti transaksi dan nomor pesanan kamu untuk keperluan pengecekan pembayaran.
        </p>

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

<script>
    function copyDanaNumber() {
        const danaNumber = @json($danaNumber);
        const message = document.getElementById('copyDanaMessage');

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(danaNumber)
                .then(() => {
                    message.style.display = 'block';
                    message.textContent = 'Nomor DANA berhasil disalin!';
                })
                .catch(() => {
                    fallbackCopyDana(danaNumber, message);
                });
        } else {
            fallbackCopyDana(danaNumber, message);
        }
    }

    function fallbackCopyDana(number, message) {
        const input = document.createElement('textarea');

        input.value = number;
        input.style.position = 'fixed';
        input.style.opacity = '0';

        document.body.appendChild(input);
        input.select();

        try {
            document.execCommand('copy');
            message.style.display = 'block';
            message.textContent = 'Nomor DANA berhasil disalin!';
        } catch (error) {
            message.style.display = 'block';
            message.textContent = 'Gagal menyalin. Silakan salin nomor secara manual.';
        }

        document.body.removeChild(input);
    }
</script>

@endsection
