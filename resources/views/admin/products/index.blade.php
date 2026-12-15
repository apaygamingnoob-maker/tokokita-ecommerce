@extends('layouts.app')

@section('title', 'Data Produk - Toko Kita')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:25px;">
    <div>
        <h2 style="color:#176b3a; margin-bottom:6px;">Data Produk</h2>
        <p style="color:#777; font-size:14px;">
            Kelola produk yang tersedia di Toko Kita.
        </p>
    </div>

    <a href="{{ route('admin.products.create') }}"
       class="btn"
       style="width:auto; padding:12px 20px;">
        + Tambah Produk
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
    <div class="alert alert-error">{{ session('error') }}</div>
@endif

<div class="dashboard-card">

    <form action="{{ route('admin.products.index') }}"
          method="GET"
          style="display:flex; gap:10px; margin-bottom:22px;">

        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Cari nama produk atau kategori..."
        >

        <button type="submit"
                class="btn"
                style="width:auto; padding:12px 22px;">
            Cari
        </button>

        <a href="{{ route('admin.products.index') }}"
           style="padding:12px; color:#176b3a; text-decoration:none;">
            Reset
        </a>
    </form>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:850px;">

            <thead>
                <tr style="background:#f1f7f2; text-align:left;">
                    <th style="padding:14px;">No</th>
                    <th style="padding:14px;">Foto</th>
                    <th style="padding:14px;">Nama Produk</th>
                    <th style="padding:14px;">Kategori</th>
                    <th style="padding:14px;">Harga</th>
                    <th style="padding:14px;">Stok</th>
                    <th style="padding:14px;">Status</th>
                    <th style="padding:14px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($products as $product)
                    <tr style="border-bottom:1px solid #eee;">

                        <td style="padding:14px;">
                            {{ $products->firstItem() + $loop->index }}
                        </td>

                        <td style="padding:14px;">
                            @if ($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    style="width:60px; height:60px; object-fit:cover; border-radius:8px;"
                                >
                            @else
                                <div style="width:60px; height:60px; background:#f1f1f1; border-radius:8px; display:flex; align-items:center; justify-content:center; color:#999; font-size:11px;">
                                    No Image
                                </div>
                            @endif
                        </td>

                        <td style="padding:14px; font-weight:bold;">
                            {{ $product->name }}
                        </td>

                        <td style="padding:14px;">
                            {{ $product->category->name }}
                        </td>

                        <td style="padding:14px;">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </td>

                        <td style="padding:14px;">
                            {{ $product->stock }}
                        </td>

                        <td style="padding:14px;">
                            @if ($product->is_active)
                                <span style="background:#e4f7e9; color:#176b3a; padding:6px 10px; border-radius:20px; font-size:12px;">
                                    Aktif
                                </span>
                            @else
                                <span style="background:#fde8e8; color:#b42318; padding:6px 10px; border-radius:20px; font-size:12px;">
                                    Tidak Aktif
                                </span>
                            @endif
                        </td>

                        <td style="padding:14px;">
                            <div style="display:flex; gap:8px;">

                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                   style="background:#e8f1ff; color:#2458a6; padding:8px 12px; border-radius:6px; text-decoration:none;">
                                    Edit
                                </a>

                                <form action="{{ route('admin.products.destroy', $product->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            style="background:#fde8e8; color:#b42318; border:0; padding:8px 12px; border-radius:6px; cursor:pointer;">
                                        Hapus
                                    </button>

                                </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="8"
                            style="padding:25px; text-align:center; color:#777;">
                            Belum ada data produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div style="margin-top:22px;">
        {{ $products->links() }}
    </div>

</div>

@endsection
