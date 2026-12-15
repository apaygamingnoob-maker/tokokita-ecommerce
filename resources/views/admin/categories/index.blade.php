@extends('layouts.app')

@section('title', 'Data Kategori - Toko Kita')

@section('content')

<style>
    .category-page {
        padding: 10px 0 35px;
    }

    .category-header {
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

    .category-header h2 {
        font-size: 25px;
        margin-bottom: 7px;
    }

    .category-header p {
        color: rgba(255,255,255,.82);
        font-size: 13px;
    }

    .category-add-btn {
        background: white;
        color: #176b3a;
        padding: 12px 19px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .category-add-btn:hover {
        background: #eaf5ed;
        transform: translateY(-2px);
    }

    .category-summary {
        background: white;
        padding: 20px 23px;
        border-radius: 14px;
        border: 1px solid #edf0ed;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
    }

    .category-summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #e8f5e9;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 23px;
    }

    .category-summary p {
        color: #7a847b;
        font-size: 13px;
    }

    .category-summary h3 {
        color: #25352a;
        font-size: 24px;
        margin-top: 4px;
    }

    .category-panel {
        background: white;
        padding: 24px;
        border-radius: 15px;
        border: 1px solid #edf0ed;
        box-shadow: 0 4px 15px rgba(0,0,0,.035);
    }

    .category-panel-heading {
        margin-bottom: 20px;
    }

    .category-panel-heading h3 {
        color: #176b3a;
        font-size: 17px;
    }

    .category-panel-heading p {
        color: #879087;
        font-size: 13px;
        margin-top: 5px;
    }

    .category-search {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .category-search input {
        flex: 1;
        min-width: 200px;
        margin: 0;
        border: 1px solid #dfe6df;
        border-radius: 9px;
        padding: 12px 14px;
        outline: none;
    }

    .category-search input:focus {
        border-color: #23834b;
        box-shadow: 0 0 0 3px rgba(35,131,75,.1);
    }

    .category-search-btn {
        background: #176b3a;
        color: white;
        border: none;
        border-radius: 9px;
        padding: 12px 21px;
        font-weight: 600;
        cursor: pointer;
    }

    .category-reset-btn {
        color: #647064;
        text-decoration: none;
        font-size: 13px;
        padding: 10px;
    }

    .category-table-wrapper {
        overflow-x: auto;
    }

    .category-table {
        width: 100%;
        min-width: 760px;
        border-collapse: collapse;
    }

    .category-table th {
        background: #f4f8f4;
        color: #697569;
        font-size: 12px;
        text-align: left;
        padding: 14px 12px;
        white-space: nowrap;
    }

    .category-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf0ed;
        color: #4d584e;
        font-size: 13px;
        vertical-align: middle;
    }

    .category-table tbody tr:hover {
        background: #fafcf9;
    }

    .category-name {
        color: #26382b;
        font-weight: 700;
    }

    .category-slug {
        color: #879087;
        font-size: 12px;
    }

    .product-count {
        display: inline-block;
        background: #e8f5e9;
        color: #176b3a;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .category-description {
        max-width: 220px;
        line-height: 1.5;
    }

    .category-actions {
        display: flex;
        gap: 7px;
        align-items: center;
    }

    .category-edit-btn,
    .category-delete-btn {
        border: none;
        padding: 8px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .category-edit-btn {
        background: #e8f1ff;
        color: #2458a6;
    }

    .category-delete-btn {
        background: #fde8e8;
        color: #b42318;
    }

    .category-edit-btn:hover {
        background: #d6e6ff;
    }

    .category-delete-btn:hover {
        background: #fbd3d3;
    }

    .category-empty {
        text-align: center;
        padding: 40px 15px !important;
        color: #879087 !important;
    }

    .category-empty div {
        font-size: 35px;
        margin-bottom: 10px;
    }

    .category-pagination {
        margin-top: 23px;
    }

    @media(max-width:600px) {
        .category-header {
            padding: 22px 18px;
        }

        .category-header h2 {
            font-size: 21px;
        }

        .category-add-btn {
            width: 100%;
            text-align: center;
        }

        .category-panel {
            padding: 17px 13px;
        }

        .category-search {
            align-items: stretch;
        }

        .category-search-btn {
            padding: 12px 16px;
        }
    }
</style>

<div class="category-page">

    {{-- Header --}}
    <div class="category-header">
        <div>
            <h2>Data Kategori</h2>
            <p>Kelola dan atur kategori produk Toko Kita.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="category-add-btn">
            + Tambah Kategori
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
    <div class="category-summary">
        <div class="category-summary-icon">📂</div>

        <div>
            <p>Total Kategori Terdaftar</p>
            <h3>{{ $categories->total() }}</h3>
        </div>
    </div>

    {{-- Tabel Kategori --}}
    <div class="category-panel">

        <div class="category-panel-heading">
            <h3>Daftar Kategori Produk</h3>
            <p>Informasi kategori yang tersedia di Toko Kita.</p>
        </div>

        {{-- Pencarian --}}
        <form action="{{ route('admin.categories.index') }}"
              method="GET"
              class="category-search">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama kategori..."
            >

            <button type="submit" class="category-search-btn">
                Cari Kategori
            </button>

            <a href="{{ route('admin.categories.index') }}"
               class="category-reset-btn">
                Reset
            </a>
        </form>

        {{-- Tabel --}}
        <div class="category-table-wrapper">

            <table class="category-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Jumlah Produk</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($categories as $category)

                        <tr>

                            <td>
                                {{ $categories->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <span class="category-name">
                                    {{ $category->name }}
                                </span>
                            </td>

                            <td>
                                <span class="category-slug">
                                    {{ $category->slug }}
                                </span>
                            </td>

                            <td>
                                <span class="product-count">
                                    {{ $category->products_count }} Produk
                                </span>
                            </td>

                            <td>
                                <div class="category-description">
                                    {{ $category->description ?: '-' }}
                                </div>
                            </td>

                            <td>
                                <div class="category-actions">

                                    <a href="{{ route('admin.categories.edit', $category->id) }}"
                                       class="category-edit-btn">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.categories.destroy', $category->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="category-delete-btn">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="category-empty">
                                <div>📂</div>
                                <strong>Belum Ada Data Kategori</strong>
                                <p>Silakan tambahkan kategori produk terlebih dahulu.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="category-pagination">
            {{ $categories->links() }}
        </div>

    </div>

</div>

@endsection
