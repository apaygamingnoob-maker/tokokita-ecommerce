@extends('layouts.app')

@section('title', 'Keranjang Belanja - Toko Kita')

@section('content')

<style>
    .cart-container {
        max-width: 1100px;
        margin: 30px auto;
    }

    .cart-heading {
        margin-bottom: 25px;
    }

    .cart-heading h1 {
        color: #176b3a;
        font-size: 27px;
        margin-bottom: 8px;
    }

    .cart-heading p {
        color: #777;
        font-size: 14px;
    }

    .cart-card {
        background: white;
        border: 1px solid #edf0ed;
        border-radius: 14px;
        padding: 22px;
        margin-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
    }

    .cart-card-title {
        color: #26352b;
        font-size: 17px;
        margin-bottom: 18px;
    }

    .cart-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .cart-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 700px;
    }

    .cart-table th {
        background: #f3f8f4;
        color: #176b3a;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 15px 12px;
        text-align: left;
    }

    .cart-table td {
        padding: 17px 12px;
        border-bottom: 1px solid #edf0ed;
        color: #555;
        font-size: 13px;
        vertical-align: middle;
    }

    .cart-table tr:last-child td {
        border-bottom: none;
    }

    .cart-product {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 200px;
    }

    .cart-product img,
    .cart-product-placeholder {
        width: 65px;
        height: 65px;
        border-radius: 9px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .cart-product-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f1;
        color: #999;
        font-size: 11px;
    }

    .cart-product-name {
        color: #26352b;
        font-weight: bold;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .cart-product-category {
        color: #999;
        font-size: 11px;
    }

    .cart-price {
        color: #555;
        font-weight: 600;
        white-space: nowrap;
    }

    .cart-subtotal {
        color: #176b3a;
        font-weight: bold;
        white-space: nowrap;
    }

    .quantity-form {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .quantity-input {
        width: 65px;
        padding: 9px 7px;
        border: 1px solid #dce5de;
        border-radius: 7px;
        outline: none;
    }

    .quantity-input:focus {
        border-color: #176b3a;
    }

    .cart-button {
        border: none;
        padding: 9px 12px;
        border-radius: 7px;
        cursor: pointer;
        font-size: 12px;
        font-weight: bold;
        transition: .2s;
    }

    .btn-update {
        background: #e5f2e9;
        color: #176b3a;
    }

    .btn-update:hover {
        background: #cce8d4;
    }

    .btn-delete {
        background: #fff0f0;
        color: #dc2626;
    }

    .btn-delete:hover {
        background: #fee2e2;
    }

    .cart-summary {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .summary-label {
        color: #777;
        font-size: 13px;
        margin-bottom: 7px;
    }

    .cart-total {
        color: #176b3a;
        font-size: 27px;
        font-weight: bold;
    }

    .checkout-note {
        color: #999;
        font-size: 11px;
        margin-top: 7px;
    }

    .btn-checkout {
        display: inline-block;
        background: #176b3a;
        color: white;
        padding: 13px 23px;
        border-radius: 9px;
        text-decoration: none;
        font-weight: bold;
        font-size: 13px;
        transition: .2s;
    }

    .btn-checkout:hover {
        background: #10552d;
        color: white;
        transform: translateY(-2px);
    }

    .btn-shopping {
        display: inline-block;
        color: #176b3a;
        text-decoration: none;
        font-size: 13px;
        font-weight: bold;
        margin: 5px 0 20px;
    }

    .btn-shopping:hover {
        text-decoration: underline;
    }

    .empty-cart {
        text-align: center;
        padding: 55px 20px;
    }

    .empty-cart-icon {
        font-size: 55px;
        margin-bottom: 18px;
    }

    .empty-cart h3 {
        color: #334155;
        margin-bottom: 10px;
    }

    .empty-cart p {
        color: #888;
        font-size: 14px;
        margin-bottom: 22px;
    }

    .cart-alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 17px;
        font-size: 13px;
    }

    .alert-success {
        background: #e8f5ec;
        color: #176b3a;
    }

    .alert-error {
        background: #fee2e2;
        color: #991b1b;
    }

    @media(max-width: 600px) {
        .cart-container {
            margin: 20px auto;
        }

        .cart-heading h1 {
            font-size: 23px;
        }

        .cart-card {
            padding: 15px;
        }

        .cart-summary {
            align-items: stretch;
            flex-direction: column;
        }

        .btn-checkout {
            text-align: center;
            width: 100%;
        }

        .cart-total {
            font-size: 24px;
        }
    }
</style>

<div class="cart-container">

    {{-- HEADER --}}
    <div class="cart-heading">

        <h1>Keranjang Belanja</h1>

        <p>
            Periksa kembali produk pilihanmu sebelum melanjutkan pembayaran.
        </p>

    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="cart-alert alert-success">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="cart-alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- VALIDASI --}}
    @if($errors->any())
        <div class="cart-alert alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- KERANJANG KOSONG --}}
    @if($cart->items->isEmpty())

        <div class="cart-card empty-cart">

            <div class="empty-cart-icon">🛒</div>

            <h3>Keranjang Belanja Masih Kosong</h3>

            <p>
                Sepertinya kamu belum menambahkan produk apa pun.
                Yuk, temukan kebutuhan harianmu!
            </p>

            <a href="{{ route('customer.products.index') }}"
               class="btn-checkout">
                Mulai Belanja
            </a>

        </div>

    @else

        {{-- DAFTAR PRODUK --}}
        <div class="cart-card">

            <h3 class="cart-card-title">
                Produk yang Dipilih
            </h3>

            <div class="cart-table-wrapper">

                <table class="cart-table">

                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($cart->items as $item)

                            @if($item->product)

                                <tr>

                                    {{-- PRODUK --}}
                                    <td>

                                        <div class="cart-product">

                                            @if($item->product->image)

                                                <img
                                                    src="{{ asset('storage/' . $item->product->image) }}"
                                                    alt="{{ $item->product->name }}"
                                                >

                                            @else

                                                <div class="cart-product-placeholder">
                                                    📦 Produk
                                                </div>

                                            @endif

                                            <div>

                                                <div class="cart-product-name">
                                                    {{ $item->product->name }}
                                                </div>

                                                <div class="cart-product-category">
                                                    {{ $item->product->category->name ?? 'Tanpa Kategori' }}
                                                </div>

                                            </div>

                                        </div>

                                    </td>

                                    {{-- HARGA --}}
                                    <td class="cart-price">
                                        Rp{{ number_format($item->product->price, 0, ',', '.') }}
                                    </td>

                                    {{-- JUMLAH --}}
                                    <td>

                                        <form
                                            action="{{ route('customer.cart.update', $item->id) }}"
                                            method="POST"
                                            class="quantity-form"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="number"
                                                name="quantity"
                                                value="{{ $item->quantity }}"
                                                min="1"
                                                max="{{ $item->product->stock }}"
                                                class="quantity-input"
                                                required
                                            >

                                            <button type="submit"
                                                class="cart-button btn-update">
                                                Update
                                            </button>

                                        </form>

                                    </td>

                                    {{-- SUBTOTAL --}}
                                    <td class="cart-subtotal">

                                        Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}

                                    </td>

                                    {{-- HAPUS --}}
                                    <td>

                                        <form
                                            action="{{ route('customer.cart.destroy', $item->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini dari keranjang?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="cart-button btn-delete">
                                                Hapus
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @endif

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

        {{-- RINGKASAN BELANJA --}}
        <div class="cart-card">

            <div class="cart-summary">

                <div>

                    <p class="summary-label">
                        Total Pembayaran
                    </p>

                    <div class="cart-total">
                        Rp{{ number_format($total, 0, ',', '.') }}
                    </div>

                    <p class="checkout-note">
                        Total dihitung berdasarkan produk dan jumlah yang dipilih.
                    </p>

                </div>

                <a href="{{ route('customer.checkout.index') }}"
                   class="btn-checkout">
                    Lanjut ke Checkout →
                </a>

            </div>

        </div>

    @endif

    {{-- LANJUT BELANJA --}}
    <a href="{{ route('customer.products.index') }}"
       class="btn-shopping">
        ← Lanjutkan Belanja
    </a>

</div>

@endsection
