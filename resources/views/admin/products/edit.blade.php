@extends('layouts.app')

@section('title', 'Edit Produk - Toko Kita')

@section('content')

<div class="dashboard-card" style="max-width:750px; margin:auto;">

    <h2>Edit Produk</h2>

    <p style="color:#777; margin-bottom:25px; font-size:14px;">
        Perbarui informasi produk Toko Kita.
    </p>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kategori Produk</label>

            <select name="category_id" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Nama Produk</label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $product->name) }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Deskripsi Produk</label>

            <textarea
                name="description"
                rows="4"
            >{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Harga Produk (Rp)</label>

            <input
                type="number"
                name="price"
                value="{{ old('price', $product->price) }}"
                min="0"
                step="0.01"
                required
            >
        </div>

        <div class="form-group">
            <label>Stok Produk</label>

            <input
                type="number"
                name="stock"
                value="{{ old('stock', $product->stock) }}"
                min="0"
                required
            >
        </div>

        <div class="form-group">
            <label>Foto Produk Saat Ini</label>

            @if ($product->image)
                <div style="margin-bottom:12px;">
                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        style="width:140px; height:140px; object-fit:cover; border-radius:10px;"
                    >
                </div>
            @else
                <p style="color:#777; margin-bottom:10px;">
                    Belum ada foto produk.
                </p>
            @endif

            <label>Ganti Foto Produk (Opsional)</label>

            <input
                type="file"
                name="image"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <small style="color:#777; font-size:12px;">
                Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
            </small>
        </div>

        <div class="form-group">
            <label>Status Produk</label>

            <select name="is_active" required>
                <option value="1"
                    {{ old('is_active', $product->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0"
                    {{ old('is_active', $product->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>
        </div>

        <div style="display:flex; gap:10px; margin-top:25px;">

            <button type="submit" class="btn">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.products.index') }}"
               class="btn"
               style="background:#777;">
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection
