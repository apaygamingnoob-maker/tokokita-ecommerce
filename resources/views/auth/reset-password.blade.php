@extends('layouts.app')

@section('title', 'Reset Password - Toko Kita')

@section('content')

<div class="auth-card">

    <h2>Reset Password</h2>

    <p class="subtitle">
        Silakan buat password baru untuk akun Toko Kita.
    </p>

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
        @csrf

        <input type="hidden" name="token" value="{{ $token }}">

        <div class="form-group">
            <label>Email</label>

            <input
                type="email"
                name="email"
                value="{{ old('email', $email) }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Password Baru</label>

            <input
                type="password"
                name="password"
                placeholder="Minimal 8 karakter"
                required
            >
        </div>

        <div class="form-group">
            <label>Konfirmasi Password Baru</label>

            <input
                type="password"
                name="password_confirmation"
                placeholder="Ulangi password baru"
                required
            >
        </div>

        <button type="submit" class="btn">
            Simpan Password Baru
        </button>
    </form>

</div>

@endsection
