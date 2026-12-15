@extends('layouts.app')

@section('title', 'Data Produk - Toko Kita')

@section('content')

<style>
    .product-page {
        padding: 10px 0 35px;
    }

    .product-header {
        background: linear-gradient(120deg, #14532d, #23834b);
        padding: 27px;
        border-radius: 16px;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .product-header h2 {
        font-size: 25px;
        margin-bottom: 7px;
    }

    .product-header p {
        color: rgba(255,255,255,.82);
        font-size: 13px;
    }

    .product-add-btn {
        background: white;
        color: #176b3a;
        padding: 12px 19px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .product-add-btn:hover {
        background: #eaf5ed;
        transform: translateY(-2px);
    }

    .product-summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .product-summary {
        background: white;
        padding: 20px;
        border-radius: 14px;
        border: 1px solid #edf0ed;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .product-summary-icon {
        width: 47px;
        height: 47px;
        border-radius: 12px;
        background: #e8f5e9;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .product-summary p {
        color: #7a847b;
        font-size: 13px;
    }

    .product-summary h3 {
        color: #25352a;
        font-size: 24px;
        margin-top: 4px;
    }

    .product-panel {
        background: white;
        padding: 24px;
        border-radius: 15px;
        border: 1px solid #edf0ed;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
    }

    .product-panel-heading {
        margin-bottom: 20px;
    }

    .product-panel-heading h3 {
        color: #176b3a;
        font-size: 17px;
    }

    .product-panel-heading p {
        color: #879087;
        font-size: 13px;
        margin-top: 5px;
    }

    .product-search {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .product-search input {
        flex: 1;
        min-width: 200px;
        margin: 0;
        border: 1px solid #dfe6df;
        border-radius: 9px;
        padding: 12px 14px;
        outline: none;
    }

    .product-search input:focus {
        border-color: #23834b;
        box-shadow: 0 0 0 3px rgba(35,131,75,.1);
    }

    .product-search-btn {
        background: #176b3a;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 12px 21px;
        font-weight: 600;
        cursor: pointer;
    }

    .product-reset-btn {
        color: #647064;
        text-decoration: none;
        font-size: 13px;
        padding: 10px;
    }

    .product-table-wrapper {
        overflow-x: auto;
    }

    .product-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
    }

    .product-table th {
        background: #f4f8f4;
        color: #697569;
        font-size: 12px;
        text-align: left;
        padding: 14px 12px;
        white-space: nowrap;
    }

    .product-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #edf0ed;
        color: #4d584e;
        font-size: 13px;
        vertical-align: middle;
    }

    .product-table tbody tr:hover {
        background: #fafcf9;
    }

    .product-image {
        width: 58px;
        height: 58px;
        border-radius: 9px;
        object-fit: cover;
        border: 1px solid #edf0ed;
        display: block;
    }

    .product-no-image {
        width: 58px;
        height: 58px;
        border-radius: 9px;
        background: #f1f4f1;
        color: #9aa39a;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        text-align: center;
    }

    .product-name {
        color: #26382b;
        font-weight: 700;
        max-width: 190px;
    }

    .product-category {
        display: inline-block;
        background: #f0f5f0;
        color: #536653;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
    }

    .product-price {
        color: #176b3a;
        font-weight: 700;
        white-space: nowrap;
    }

    .product-stock {
        font-weight: 700;
    }

    .product-stock-low {
        color: #b45309;
    }

    .product-stock-normal {
        color: #176b3a;
    }

    .product-status {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .product-active {
        background: #e4f7e9;
        color: #176b3a;
    }

    .product-inactive {
        background: #fde8e8;
        color: #b42318;
    }

    .product-actions {
        display: flex;
        gap: 7px;
        align-items: center;
    }

    .product-edit-btn,
    .product-delete-btn {
        border: none;
        padding: 8px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .product-edit-btn {
        background: #e8f1ff;
        color: #2458a6;
    }

    .product-delete-btn {
        background: #fde8e8;
        color: #b42318;
    }

    .product-edit-btn:hover {
        background: #d6e6ff;
    }

    .product-delete-btn:hover {
        background: #fbd3d3;
    }

    .product-empty {
        text-align: center;
        padding: 40px 15px !important;
        color: #879087 !important;
    }

    .product-empty div {
        font-size: 35px;
        margin-bottom: 10px;
    }

    .product-pagination {
        margin-top: 23px;
    }

    @media(max-width:600px) {
        .product-header {
            padding: 22px 18px;
        }

        .product-header h2 {
            font-size: 21px;
        }

        .product-add-btn {
            width: 100%;
            text-align: center;
        }

        .product-panel {
            padding: 17px 13px;
        }

        .product-search {
            align-items: stretch;
        }

        .product-search-btn {
            padding: 12px 16px;
        }
    }
</style>

<div class="product-page">

    {{-- Header --}}
    <div class="product-header">
        <div>
            <h2>Data Produk</h2>
            <p>Kelola produk, harga, stok, dan status produk Toko Kita.</p>
        </div>

        <a href="{{ route('admin.products.create') }}"
           class="product-add-btn">
            + Tambah Produk
        </a>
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
    <div class="product-summary-grid">

        <div class="product-summary">
            <div class="product-summary-icon">📦</div>
            <div>
                <p>Total Hasil Data</p>
                <h3>{{ $products->total() }}</h3>
            </div>
        </div>

        <div class="product-summary">
            <div class="product-summary-icon">🛍️</div>
            <div>
                <p>Produk pada Halaman Ini</p>
                <h3>{{ $products->count() }}</h3>
            </div>
        </div>

    </div>

    {{-- Daftar Produk --}}
    <div class="product-panel">

        <div class="product-panel-heading">
            <h3>Daftar Produk</h3>
            <p>Informasi produk yang terdaftar di Toko Kita.</p>
        </div>

        {{-- Pencarian --}}
        <form action="{{ route('admin.products.index') }}"
              method="GET"
              class="product-search">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama produk atau kategori..."
            >

            <button type="submit" class="product-search-btn">
                Cari Produk
            </button>

            <a href="{{ route('admin.products.index') }}"
               class="product-reset-btn">
                Reset
            </a>
        </form>

        {{-- Tabel --}}
        <div class="product-table-wrapper">

            <table class="product-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Foto</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($products as $product)

                        <tr>

                            <td>
                                {{ $products->firstItem() + $loop->index }}
                            </td>

                            <td>
                                @if ($product->image)
                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        class="product-image"
                                    >
                                @else
                                    <div class="product-no-image">
                                        No Image
                                    </div>
                                @endif
                            </td>

                            <td>
                                <div class="product-name">
                                    {{ $product->name }}
                                </div>
                            </td>

                            <td>
                                <span class="product-category">
                                    {{ $product->category->name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="product-price">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                <span class="product-stock {{ $product->stock <= 5 ? 'product-stock-low' : 'product-stock-normal' }}">
                                    {{ number_format($product->stock, 0, ',', '.') }}
                                </span>
                            </td>

                            <td>
                                @if ($product->is_active)
                                    <span class="product-status product-active">
                                        Aktif
                                    </span>
                                @else
                                    <span class="product-status product-inactive">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="product-actions">

                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                       class="product-edit-btn">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.products.destroy', $product->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus produk ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="product-delete-btn">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="product-empty">
                                <div>📦</div>
                                <strong>Belum Ada Data Produk</strong>
                                <p>Silakan tambahkan produk terlebih dahulu.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="product-pagination">
            {{ $products->links() }}
        </div>

    </div>

</div>

@endsection
