@extends('layouts.app')

@section('title', 'Register - Toko Kita')

@section('content')

<div class="auth-card">

    <h2>Buat Akun Baru</h2>
    <p class="subtitle">Daftar untuk mulai berbelanja di Toko Kita</p>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                required
            >
        </div>

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email"
                required
            >
        </div>

        <div class="form-group">
            <label>Nomor Telepon</label>
            <input
                type="text"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="Masukkan nomor telepon"
            >
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea
                name="address"
                rows="3"
                placeholder="Masukkan alamat lengkap"
            >{{ old('address') }}</textarea>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Minimal 8 karakter"
                required
            >
        </div>

        <div class="form-group">
            <label>Konfirmasi Password</label>
            <input
                type="password"
                name="password_confirmation"
                placeholder="Ulangi password"
                required
            >
        </div>

        <button type="submit" class="btn">
            Daftar Sekarang
        </button>
    </form>

    <div class="auth-link">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login di sini</a>
    </div>

</div>

@endsection
