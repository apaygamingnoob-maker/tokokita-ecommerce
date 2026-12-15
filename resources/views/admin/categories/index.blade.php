@extends('layouts.app')

@section('title', 'Data Kategori - Toko Kita')

@section('content')

<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:15px; margin-bottom:25px;">
    <div>
        <h2 style="color:#176b3a; margin-bottom:6px;">Data Kategori</h2>
        <p style="color:#777; font-size:14px;">
            Kelola kategori produk Toko Kita.
        </p>
    </div>

    <a href="{{ route('admin.categories.create') }}"
       class="btn"
       style="width:auto; padding:12px 20px;">
        + Tambah Kategori
    </a>
</div>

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

<div class="dashboard-card">

    <form action="{{ route('admin.categories.index') }}"
          method="GET"
          style="display:flex; gap:10px; margin-bottom:22px;">

        <input
            type="text"
            name="search"
            value="{{ $search }}"
            placeholder="Cari nama kategori..."
        >

        <button type="submit"
                class="btn"
                style="width:auto; padding:12px 22px;">
            Cari
        </button>

        <a href="{{ route('admin.categories.index') }}"
           style="padding:12px; color:#176b3a; text-decoration:none;">
            Reset
        </a>
    </form>

    <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; min-width:650px;">

            <thead>
                <tr style="background:#f1f7f2; text-align:left;">
                    <th style="padding:14px;">No</th>
                    <th style="padding:14px;">Nama Kategori</th>
                    <th style="padding:14px;">Slug</th>
                    <th style="padding:14px;">Jumlah Produk</th>
                    <th style="padding:14px;">Deskripsi</th>
                    <th style="padding:14px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($categories as $category)
                    <tr style="border-bottom:1px solid #eee;">

                        <td style="padding:14px;">
                            {{ $categories->firstItem() + $loop->index }}
                        </td>

                        <td style="padding:14px; font-weight:bold;">
                            {{ $category->name }}
                        </td>

                        <td style="padding:14px;">
                            {{ $category->slug }}
                        </td>

                        <td style="padding:14px;">
                            {{ $category->products_count }}
                        </td>

                        <td style="padding:14px;">
                            {{ $category->description ?: '-' }}
                        </td>

                        <td style="padding:14px;">
                            <div style="display:flex; gap:8px;">

                                <a href="{{ route('admin.categories.edit', $category->id) }}"
                                   style="background:#e8f1ff; color:#2458a6; padding:8px 12px; border-radius:6px; text-decoration:none;">
                                    Edit
                                </a>

                                <form action="{{ route('admin.categories.destroy', $category->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                        <td colspan="6"
                            style="padding:25px; text-align:center; color:#777;">
                            Belum ada data kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div style="margin-top:22px;">
        {{ $categories->links() }}
    </div>

</div>

@endsection
