@extends('layouts.app')

@section('title', 'Belanja - Toko Kita')

@section('content')

<style>
    .catalog-header {
        background: linear-gradient(120deg, #176b3a, #278b50);
        padding: 35px;
        border-radius: 16px;
        color: white;
        margin-bottom: 28px;
    }

    .catalog-header h2 {
        font-size: 27px;
        margin-bottom: 10px;
    }

    .catalog-header p {
        color: #e2f4e7;
        font-size: 14px;
        line-height: 1.7;
    }

    .catalog-count {
        display: inline-block;
        margin-top: 17px;
        background: rgba(255,255,255,.16);
        padding: 8px 13px;
        border-radius: 20px;
        font-size: 12px;
    }

    .filter-card {
        background: white;
        padding: 20px;
        border-radius: 13px;
        border: 1px solid #edf0ed;
        margin-bottom: 28px;
        box-shadow: 0 4px 16px rgba(0,0,0,.035);
    }

    .filter-form {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-form input,
    .filter-form select {
        flex: 1;
        min-width: 180px;
        padding: 13px;
        border: 1px solid #e0e5e1;
        border-radius: 8px;
    }

    .search-btn {
        background: #176b3a;
        color: white;
        border: none;
        padding: 13px 23px;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        transition: .25s;
    }

    .search-btn:hover {
        background: #10552d;
    }

    .reset-btn {
        color: #176b3a;
        text-decoration: none;
        padding: 12px;
        font-size: 14px;
        font-weight: bold;
    }

    .catalog-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        gap: 10px;
    }

    .catalog-heading h3 {
        color: #176b3a;
        font-size: 20px;
    }

    .catalog-heading p {
        color: #888;
        font-size: 13px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(210px, 1fr));
        gap: 20px;
    }

    .product-card {
        background: white;
        border: 1px solid #edf0ed;
        border-radius: 13px;
        overflow: hidden;
        transition: .25s ease;
        display: flex;
        flex-direction: column;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 9px 25px rgba(0,0,0,.08);
        border-color: #c9dfcf;
    }

    .product-image {
        width: 100%;
        height: 180px;
        background: #f2f6f2;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: .35s;
    }

    .product-card:hover .product-image img {
        transform: scale(1.05);
    }

    .no-image {
        color: #999;
        font-size: 13px;
    }

    .product-info {
        padding: 16px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .product-category {
        color: #176b3a;
        background: #e8f5ec;
        display: inline-block;
        width: fit-content;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        margin-bottom: 10px;
    }

    .product-name {
        font-size: 16px;
        color: #26352b;
        margin-bottom: 9px;
        line-height: 1.4;
    }

    .product-description {
        color: #888;
        font-size: 12px;
        line-height: 1.6;
        margin-bottom: 10px;
    }

    .product-price {
        font-size: 19px;
        color: #176b3a;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .product-stock {
        font-size: 12px;
        margin-bottom: 15px;
    }

    .stock-available {
        color: #176b3a;
    }

    .stock-low {
        color: #d97706;
    }

    .stock-empty {
        color: #b42318;
    }

    .cart-btn {
        display: block;
        width: 100%;
        margin-top: auto;
        background: #176b3a;
        color: white;
        padding: 11px;
        border: none;
        border-radius: 8px;
        text-align: center;
        font-size: 13px;
        font-weight: bold;
        cursor: pointer;
        transition: .25s;
    }

    .cart-btn:hover {
        background: #10552d;
    }

    .disabled-btn {
        width: 100%;
        margin-top: auto;
        background: #e8e8e8;
        color: #888;
        padding: 11px;
        border: none;
        border-radius: 8px;
        cursor: not-allowed;
    }

    .empty-products {
        grid-column: 1 / -1;
        background: white;
        border-radius: 13px;
        padding: 45px 20px;
        text-align: center;
        border: 1px solid #edf0ed;
    }

    .empty-products h3 {
        color: #555;
        margin-bottom: 10px;
    }

    .empty-products p {
        color: #999;
        font-size: 14px;
    }

    .pagination-wrapper {
        margin-top: 30px;
    }

    @media (max-width: 600px) {
        .catalog-header {
            padding: 27px 22px;
        }

        .catalog-header h2 {
            font-size: 23px;
        }

        .filter-form {
            flex-direction: column;
            align-items: stretch;
        }

        .filter-form input,
        .filter-form select,
        .search-btn {
            width: 100%;
        }

        .reset-btn {
            text-align: center;
        }

        .product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .product-image {
            height: 135px;
        }

        .product-info {
            padding: 12px;
        }

        .product-name {
            font-size: 14px;
        }

        .product-price {
            font-size: 16px;
        }

        .catalog-heading h3 {
            font-size: 17px;
        }
    }
</style>

{{-- HEADER KATALOG --}}
<div class="catalog-header">

    <h2>Belanja Kebutuhan Sehari-hari</h2>

    <p>
        Temukan berbagai kebutuhan rumah tangga dengan mudah.
        Pilih produk favoritmu dan belanja sekarang di Toko Kita.
    </p>

    <span class="catalog-count">
        🛍️ {{ $products->total() }} produk ditemukan
    </span>

</div>

{{-- PENCARIAN DAN FILTER --}}
<div class="filter-card">

    <form action="{{ route('customer.products.index') }}"
          method="GET"
          class="filter-form">

        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Cari nama produk..."
        >

        <select name="category">

            <option value="">Semua Kategori</option>

            @foreach ($categories as $category)

                <option value="{{ $category->id }}"
                    {{ $categoryId == $category->id ? 'selected' : '' }}>

                    {{ $category->name }}

                </option>

            @endforeach

        </select>

        <button type="submit" class="search-btn">
            🔍 Cari Produk
        </button>

        <a href="{{ route('customer.products.index') }}"
           class="reset-btn">
            Reset
        </a>

    </form>

</div>

{{-- JUDUL DAFTAR PRODUK --}}
<div class="catalog-heading">

    <h3>Daftar Produk</h3>

    <p>
        Halaman {{ $products->currentPage() }}
        dari {{ $products->lastPage() }}
    </p>

</div>

{{-- DAFTAR PRODUK --}}
<div class="product-grid">

    @forelse ($products as $product)

        <div class="product-card">

            {{-- GAMBAR --}}
            <div class="product-image">

                @if ($product->image)

                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        loading="lazy"
                    >

                @else

                    <div class="no-image">
                        📦 Tidak ada foto
                    </div>

                @endif

            </div>

            {{-- INFORMASI --}}
            <div class="product-info">

                <span class="product-category">
                    {{ $product->category->name ?? 'Tanpa Kategori' }}
                </span>

                <h3 class="product-name">
                    {{ $product->name }}
                </h3>

                <div class="product-price">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </div>

                @if ($product->stock > 10)

                    <p class="product-stock stock-available">
                        ● Stok tersedia: {{ $product->stock }}
                    </p>

                @elseif ($product->stock > 0)

                    <p class="product-stock stock-low">
                        ● Stok terbatas: {{ $product->stock }}
                    </p>

                @else

                    <p class="product-stock stock-empty">
                        ● Stok habis
                    </p>

                @endif

                @if ($product->description)

                    <p class="product-description">
                        {{ \Illuminate\Support\Str::limit($product->description, 65) }}
                    </p>

                @endif

                {{-- TAMBAH KERANJANG --}}
                @if ($product->stock > 0 && $product->is_active)

                    <form action="{{ route('customer.cart.store', $product->id) }}"
                          method="POST">

                        @csrf

                        <input type="hidden" name="quantity" value="1">

                        <button type="submit" class="cart-btn">
                            + Tambah ke Keranjang
                        </button>

                    </form>

                @else

                    <button type="button" disabled class="disabled-btn">
                        Stok Habis
                    </button>

                @endif

            </div>

        </div>

    @empty

        <div class="empty-products">

            <div style="font-size:45px; margin-bottom:15px;">
                🔍
            </div>

            <h3>Produk Tidak Ditemukan</h3>

            <p>
                Belum ada produk yang sesuai dengan pencarian kamu.
                Coba gunakan kata kunci atau kategori lain.
            </p>

        </div>

    @endforelse

</div>

{{-- PAGINATION --}}
<div class="pagination-wrapper">
    {{ $products->links() }}
</div>

@endsection
