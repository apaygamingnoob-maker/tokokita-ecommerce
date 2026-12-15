@extends('layouts.app')

@section('title', 'Tambah Kategori - Toko Kita')

@section('content')

<div class="dashboard-card" style="max-width:650px; margin:auto;">

    <h2>Tambah Kategori</h2>

    <p style="color:#777; margin-bottom:25px; font-size:14px;">
        Tambahkan kategori baru untuk mengelompokkan produk.
    </p>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Kategori</label>

            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Contoh: Beras"
                required
            >
        </div>

        <div class="form-group">
            <label>Deskripsi</label>

            <textarea
                name="description"
                rows="4"
                placeholder="Masukkan deskripsi kategori..."
            >{{ old('description') }}</textarea>
        </div>

        <div style="display:flex; gap:10px; margin-top:25px;">

            <button type="submit" class="btn">
                Simpan Kategori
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
