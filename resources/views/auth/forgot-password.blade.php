@extends('layouts.app')

@section('title', 'Lupa Password - Toko Kita')

@section('content')

<div class="auth-card">

    <h2>Lupa Password?</h2>

    <p class="subtitle">
        Masukkan email akun kamu untuk menerima link reset password.
    </p>

    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('password.email') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Email</label>

            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Masukkan email akun"
                required
            >
        </div>

        <button type="submit" class="btn">
            Kirim Link Reset Password
        </button>
    </form>

    <div class="auth-link">
        <a href="{{ route('login') }}">Kembali ke Login</a>
    </div>

</div>

@endsection
