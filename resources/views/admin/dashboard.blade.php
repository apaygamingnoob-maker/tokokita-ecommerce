@extends('layouts.app')

@section('title', 'Dashboard Admin - Toko Kita')

@section('content')

<div class="dashboard-card">
    <h2>Dashboard Administrator</h2>

    <p>
        Selamat datang,
        <strong>{{ auth()->user()->name }}</strong>!
    </p>

    <p style="margin-top: 12px;">
        Anda berhasil masuk sebagai administrator Toko Kita.
    </p>

    <p style="margin-top: 20px; color: #777;">
        Halaman ini nantinya digunakan untuk mengelola produk,
        kategori, pesanan, dan data pelanggan.
    </p>
</div>

@endsection
