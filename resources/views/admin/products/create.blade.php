@extends('layouts.app')

@section('title', 'Tambah Produk - Toko Kita')

@section('content')

<div class="dashboard-card" style="max-width:750px; margin:auto;">

    <h2>Tambah Produk</h2>

    <p style="color:#777; margin-bottom:25px; font-size:14px;">
        Masukkan informasi produk yang akan dijual.
    </p>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        <div class="form-group">
            <label>Kategori Produk</label>

            <select name="category_id" required>
                <option value="">-- Pilih Kategori --</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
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
                value="{{ old('name') }}"
                placeholder="Contoh: Beras Premium 5 Kg"
                required
            >
        </div>

        <div class="form-group">
            <label>Deskripsi Produk</label>

            <textarea
                name="description"
                rows="4"
                placeholder="Masukkan deskripsi produk..."
            >{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Harga Produk (Rp)</label>

            <input
                type="number"
                name="price"
                value="{{ old('price') }}"
                placeholder="Contoh: 75000"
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
                value="{{ old('stock', 0) }}"
                placeholder="Masukkan jumlah stok"
                min="0"
                required
            >
        </div>

        <div class="form-group">
            <label>Foto Produk</label>

            <input
                type="file"
                name="image"
                accept=".jpg,.jpeg,.png,.webp"
            >

            <small style="color:#777; font-size:12px;">
                Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
            </small>
        </div>

        <div class="form-group">
            <label>Status Produk</label>

            <select name="is_active" required>
                <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                    Aktif
                </option>

                <option value="0" {{ old('is_active') === '0' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>
        </div>

        <div style="display:flex; gap:10px; margin-top:25px;">

            <button type="submit" class="btn">
                Simpan Produk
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
