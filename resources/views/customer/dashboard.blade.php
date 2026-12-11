@extends('layouts.app')

@section('title', 'Dashboard Customer - Toko Kita')

@section('content')

<div class="dashboard-card">
    <h2>Selamat Datang di Toko Kita!</h2>

    <p>
        Halo,
        <strong>{{ auth()->user()->name }}</strong>!
    </p>

    <p style="margin-top: 12px;">
        Selamat berbelanja kebutuhan sehari-hari di Toko Kita.
    </p>

    <p style="margin-top: 20px; color: #777;">
        Nantinya halaman ini akan menampilkan katalog produk,
        keranjang belanja, riwayat pesanan, dan informasi akun.
    </p>
</div>

@endsection
