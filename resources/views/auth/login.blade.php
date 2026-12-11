@extends('layouts.app')

@section('title', 'Login - Toko Kita')

@section('content')

<div class="auth-card">

    <h2>Selamat Datang!</h2>
    <p class="subtitle">Silakan login ke akun Toko Kita</p>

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

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email"
                required
                autofocus
            >
        </div>

        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Masukkan password"
                required
            >
        </div>

        <div style="text-align: right; margin-bottom: 18px;">
        <a href="{{ route('password.request') }}"
        style="color: #176b3a; font-size: 13px; text-decoration: none;">
            Lupa Password?
        </a>
    </div>

        <div class="form-group">
            <label style="font-weight: normal;">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    style="width: auto;"
                >
                Ingat saya
            </label>
        </div>

        <button type="submit" class="btn">
            Login
        </button>
    </form>

    <div class="auth-link">
        Belum punya akun?
        <a href="{{ route('register') }}">Daftar sekarang</a>
    </div>

</div>

@endsection
