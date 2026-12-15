@extends('layouts.app')

@section('title', 'Checkout - Toko Kita')

@section('content')

<style>
    .checkout-container {
        max-width: 1100px;
        margin: 30px auto;
    }

    .checkout-header {
        margin-bottom: 25px;
    }

    .checkout-header h1 {
        color: #176b3a;
        font-size: 27px;
        margin-bottom: 8px;
    }

    .checkout-header p {
        color: #777;
        font-size: 14px;
    }

    .checkout-grid {
        display: grid;
        grid-template-columns: 1.1fr .9fr;
        gap: 22px;
        align-items: start;
    }

    .checkout-card {
        background: white;
        border: 1px solid #edf0ed;
        border-radius: 14px;
        padding: 23px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
    }

    .checkout-card h3 {
        color: #26352b;
        font-size: 17px;
        margin-bottom: 20px;
    }

    .checkout-product {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 13px 0;
        border-bottom: 1px solid #edf0ed;
    }

    .checkout-product:last-child {
        border-bottom: none;
    }

    .checkout-product img,
    .checkout-product-placeholder {
        width: 65px;
        height: 65px;
        border-radius: 9px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .checkout-product-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f1;
        color: #999;
        font-size: 11px;
    }

    .checkout-product-info {
        flex: 1;
        min-width: 0;
    }

    .checkout-product-name {
        color: #26352b;
        font-weight: bold;
        font-size: 13px;
        margin-bottom: 5px;
    }

    .checkout-product-detail {
        color: #888;
        font-size: 12px;
    }

    .checkout-product-subtotal {
        color: #176b3a;
        font-weight: bold;
        font-size: 13px;
        white-space: nowrap;
    }

    .checkout-total {
        background: #f2f8f3;
        padding: 17px;
        border-radius: 10px;
        margin-top: 18px;
    }

    .checkout-total-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .checkout-total-label {
        color: #555;
        font-size: 14px;
        font-weight: bold;
    }

    .checkout-total-price {
        color: #176b3a;
        font-size: 23px;
        font-weight: bold;
    }

    .checkout-note {
        color: #888;
        font-size: 11px;
        margin-top: 9px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        color: #374151;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #dce5de;
        border-radius: 8px;
        outline: none;
        font-family: inherit;
        font-size: 13px;
        box-sizing: border-box;
        background: white;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #176b3a;
        box-shadow: 0 0 0 3px rgba(23,107,58,.08);
    }

    .form-group textarea {
        resize: vertical;
    }

    .field-error {
        color: #dc2626;
        display: block;
        font-size: 12px;
        margin-top: 6px;
    }

    .checkout-alert {
        background: #fee2e2;
        color: #991b1b;
        padding: 13px 16px;
        border-radius: 9px;
        font-size: 13px;
        margin-bottom: 18px;
    }

    .checkout-alert ul {
        margin: 7px 0 0 18px;
    }

    /* METODE PEMBAYARAN */
    .payment-options {
        display: grid;
        gap: 12px;
    }

    .payment-option {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px;
        border: 1px solid #dce5de;
        border-radius: 10px;
        cursor: pointer;
        transition: .2s;
        background: #fff;
    }

    .payment-option:hover {
        border-color: #176b3a;
        background: #f5faf6;
    }

    .payment-option:has(input:checked) {
        border-color: #176b3a;
        background: #f0f8f1;
        box-shadow: 0 0 0 2px rgba(23,107,58,.08);
    }

    .payment-option input {
        width: 17px;
        height: 17px;
        margin-top: 3px;
        accent-color: #176b3a;
        flex-shrink: 0;
    }

    .payment-option-content {
        flex: 1;
    }

    .payment-option-title {
        color: #26352b;
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 5px;
    }

    .payment-option-description {
        color: #777;
        font-size: 12px;
        line-height: 1.6;
    }

    .payment-icon {
        font-size: 23px;
    }

    .payment-info {
        background: #f2f8f3;
        border: 1px solid #dcebdd;
        padding: 13px;
        border-radius: 9px;
        color: #526b58;
        font-size: 12px;
        line-height: 1.7;
        margin-top: 14px;
    }

    .payment-info strong {
        color: #176b3a;
    }

    .btn-confirm {
        width: 100%;
        background: #176b3a;
        color: white;
        border: none;
        padding: 14px;
        border-radius: 9px;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
        transition: .2s;
    }

    .btn-confirm:hover {
        background: #10552d;
        transform: translateY(-2px);
    }

    .btn-back {
        display: inline-block;
        margin: 5px 0 25px;
        color: #176b3a;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
    }

    .btn-back:hover {
        text-decoration: underline;
    }

    .checkout-info {
        background: #f5f8f5;
        padding: 13px;
        border-radius: 9px;
        color: #647568;
        font-size: 12px;
        line-height: 1.7;
        margin-bottom: 18px;
    }

    @media(max-width: 750px) {
        .checkout-grid {
            grid-template-columns: 1fr;
        }

        .checkout-container {
            margin: 20px auto;
        }

        .checkout-header h1 {
            font-size: 23px;
        }

        .checkout-card {
            padding: 17px;
        }
    }

    @media(max-width: 400px) {
        .checkout-product img,
        .checkout-product-placeholder {
            width: 52px;
            height: 52px;
        }

        .checkout-product-subtotal {
            font-size: 11px;
        }

        .checkout-total-price {
            font-size: 19px;
        }
    }
</style>

<div class="checkout-container">

    {{-- HEADER --}}
    <div class="checkout-header">
        <h1>Checkout Pesanan</h1>

        <p>
            Satu langkah lagi! Periksa pesanan dan lengkapi informasi pengirimanmu.
        </p>
    </div>

    {{-- NOTIFIKASI ERROR --}}
    @if(session('error'))
        <div class="checkout-alert">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="checkout-alert">
            <strong>Periksa kembali data yang kamu masukkan:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="checkout-grid">

        {{-- KOLOM KIRI: RINGKASAN PESANAN --}}
        <div>

            <div class="checkout-card">

                <h3>🛒 Ringkasan Pesanan</h3>

                @foreach($cart->items as $item)

                    @if($item->product)

                        <div class="checkout-product">

                            {{-- FOTO PRODUK --}}
                            @if($item->product->image)
                                <img
                                    src="{{ asset('storage/' . $item->product->image) }}"
                                    alt="{{ $item->product->name }}"
                                >
                            @else
                                <div class="checkout-product-placeholder">
                                    📦 Produk
                                </div>
                            @endif

                            {{-- INFORMASI PRODUK --}}
                            <div class="checkout-product-info">

                                <div class="checkout-product-name">
                                    {{ $item->product->name }}
                                </div>

                                <div class="checkout-product-detail">
                                    {{ $item->quantity }} ×
                                    Rp{{ number_format($item->product->price, 0, ',', '.') }}
                                </div>

                            </div>

                            {{-- SUBTOTAL --}}
                            <div class="checkout-product-subtotal">
                                Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                            </div>

                        </div>

                    @endif

                @endforeach

                {{-- TOTAL --}}
                <div class="checkout-total">

                    <div class="checkout-total-row">

                        <span class="checkout-total-label">
                            Total Belanja
                        </span>

                        <span class="checkout-total-price">
                            Rp{{ number_format($total, 0, ',', '.') }}
                        </span>

                    </div>

                    <p class="checkout-note">
                        Pastikan produk dan jumlah pesanan sudah sesuai sebelum melakukan konfirmasi.
                    </p>

                </div>

            </div>

            <div class="checkout-info">
                <strong>Informasi:</strong><br>
                Pastikan nama penerima, nomor telepon, dan alamat pengiriman sudah benar agar pesanan dapat diproses dengan baik.
            </div>

        </div>

        {{-- KOLOM KANAN: FORM CHECKOUT --}}
        <div>

            <div class="checkout-card">

                <h3>📍 Informasi Pengiriman</h3>

                <form action="{{ route('customer.checkout.store') }}"
                      method="POST">

                    @csrf

                    {{-- NAMA PENERIMA --}}
                    <div class="form-group">

                        <label for="recipient_name">
                            Nama Penerima
                        </label>

                        <input
                            type="text"
                            id="recipient_name"
                            name="recipient_name"
                            value="{{ old('recipient_name', auth()->user()->name) }}"
                            placeholder="Masukkan nama penerima"
                            maxlength="255"
                            required
                        >

                        @error('recipient_name')
                            <small class="field-error">{{ $message }}</small>
                        @enderror

                    </div>

                    {{-- NOMOR TELEPON --}}
                    <div class="form-group">

                        <label for="recipient_phone">
                            Nomor Telepon
                        </label>

                        <input
                            type="tel"
                            id="recipient_phone"
                            name="recipient_phone"
                            value="{{ old('recipient_phone', auth()->user()->phone) }}"
                            placeholder="Contoh: 081234567890"
                            maxlength="20"
                            required
                        >

                        @error('recipient_phone')
                            <small class="field-error">{{ $message }}</small>
                        @enderror

                    </div>

                    {{-- ALAMAT --}}
                    <div class="form-group">

                        <label for="shipping_address">
                            Alamat Pengiriman
                        </label>

                        <textarea
                            id="shipping_address"
                            name="shipping_address"
                            rows="4"
                            maxlength="5000"
                            placeholder="Masukkan alamat lengkap, desa, kecamatan, dan kabupaten"
                            required
                        >{{ old('shipping_address', auth()->user()->address) }}</textarea>

                        @error('shipping_address')
                            <small class="field-error">{{ $message }}</small>
                        @enderror

                    </div>

                    {{-- CATATAN --}}
                    <div class="form-group">

                        <label for="notes">
                            Catatan Pesanan (Opsional)
                        </label>

                        <textarea
                            id="notes"
                            name="notes"
                            rows="3"
                            placeholder="Contoh: Tolong hubungi saya sebelum pengiriman"
                        >{{ old('notes') }}</textarea>

                        @error('notes')
                            <small class="field-error">{{ $message }}</small>
                        @enderror

                    </div>

                    {{-- METODE PEMBAYARAN --}}
                    <div class="form-group">

                        <label>
                            Metode Pembayaran
                        </label>

                        <div class="payment-options">

                            {{-- COD --}}
                            <label class="payment-option">

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="cod"
                                    required
                                    {{ old('payment_method', 'cod') === 'cod' ? 'checked' : '' }}
                                >

                                <div class="payment-option-content">

                                    <div class="payment-option-title">
                                        Bayar di Tempat (COD)
                                    </div>

                                    <div class="payment-option-description">
                                        Lakukan pembayaran secara langsung ketika pesanan diterima.
                                    </div>

                                </div>

                                <span class="payment-icon">💵</span>

                            </label>

                            {{-- TRANSFER BANK --}}
                            <label class="payment-option">

                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="bank_transfer"
                                    required
                                    {{ old('payment_method') === 'bank_transfer' ? 'checked' : '' }}
                                >

                                <div class="payment-option-content">

                                    <div class="payment-option-title">
                                        Transfer Bank
                                    </div>

                                    <div class="payment-option-description">
                                        Lakukan transfer pembayaran terlebih dahulu dan unggah bukti transfer untuk diverifikasi admin.
                                    </div>

                                </div>

                                <span class="payment-icon">🏦</span>

                            </label>

                        </div>

                        @error('payment_method')
                            <small class="field-error">{{ $message }}</small>
                        @enderror

                        <div class="payment-info">
                            <strong>Informasi Pembayaran:</strong><br>
                            Untuk pembayaran COD, pembayaran dilakukan saat pesanan diterima.
                            Untuk transfer bank, informasi rekening dan fitur unggah bukti pembayaran akan tersedia setelah pesanan dibuat.
                        </div>

                    </div>

                    {{-- KONFIRMASI --}}
                    <button type="submit" class="btn-confirm">
                        Konfirmasi Pesanan →
                    </button>

                </form>

            </div>

        </div>

    </div>

    {{-- KEMBALI KE KERANJANG --}}
    <a href="{{ route('customer.cart.index') }}"
       class="btn-back">
        ← Kembali ke Keranjang
    </a>

</div>

@endsection
