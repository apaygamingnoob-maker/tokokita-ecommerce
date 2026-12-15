@extends('layouts.app')

@section('title', 'Edit Kategori - Toko Kita')

@section('content')

<div class="dashboard-card" style="max-width:650px; margin:auto;">

    <h2>Edit Kategori</h2>

    <p style="color:#777; margin-bottom:25px; font-size:14px;">
        Perbarui informasi kategori produk.
    </p>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.categories.update', $category->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama Kategori</label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $category->name) }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Deskripsi</label>

            <textarea
                name="description"
                rows="4"
                placeholder="Masukkan deskripsi kategori..."
            >{{ old('description', $category->description) }}</textarea>
        </div>

        <div style="display:flex; gap:10px; margin-top:25px;">

            <button type="submit" class="btn">
                Simpan Perubahan
            </button>

            <a href="{{ route('admin.categories.index') }}"
               class="btn"
               style="background:#777;">
                Kembali
            </a>

        </div>

    </form>

</div>

@endsection
