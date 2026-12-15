
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Toko Kita')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        :root {
            --primary: #176b3a;
            --primary-dark: #10552d;
            --primary-light: #e8f5ec;
            --text: #26352b;
            --muted: #777;
            --background: #f4f7f4;
            --white: #ffffff;
            --border: #e5eae6;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--background);
            color: var(--text);
        }

        /* NAVBAR */

        .navbar {
            background: var(--primary);
            color: white;
            padding: 16px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            box-shadow: 0 3px 12px rgba(0,0,0,.10);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .brand {
            font-size: 24px;
            font-weight: 800;
            color: white;
            text-decoration: none;
            letter-spacing: .5px;
            white-space: nowrap;
        }

        .brand span {
            color: #b9edc8;
        }

        .nav-menu {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 7px;
            flex-wrap: wrap;
        }

        .nav-link {
            color: white;
            text-decoration: none;
            font-size: 14px;
            padding: 10px 13px;
            border-radius: 7px;
            transition: .25s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(255,255,255,.16);
            color: white;
        }

        .user-name {
            color: #d9f1df;
            font-size: 13px;
            padding: 0 8px;
        }

        .logout-form {
            display: inline;
        }

        .btn-logout {
            background: white;
            color: var(--primary);
            border: none;
            border-radius: 7px;
            padding: 10px 16px;
            cursor: pointer;
            font-weight: bold;
            transition: .25s ease;
        }

        .btn-logout:hover {
            background: #e4f7e9;
            transform: translateY(-2px);
        }

        .btn-auth {
            background: white;
            color: var(--primary);
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            transition: .25s ease;
        }

        .btn-auth:hover {
            background: #e4f7e9;
            transform: translateY(-2px);
        }

        /* MAIN CONTENT */

        main.container {
            width: 90%;
            max-width: 1200px;
            margin: 35px auto;
            flex: 1;
        }

        /* CARD */

        .dashboard-card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 5px 22px rgba(0,0,0,.045);
            border: 1px solid #edf0ed;
        }

        .dashboard-card h2 {
            color: var(--primary);
            margin-bottom: 12px;
        }

        /* AUTH */

        .auth-card {
            background: white;
            width: 100%;
            max-width: 440px;
            margin: 35px auto;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,.07);
        }

        .auth-card h2 {
            margin-bottom: 10px;
            color: var(--primary);
            text-align: center;
        }

        .subtitle {
            text-align: center;
            color: var(--muted);
            margin-bottom: 25px;
            font-size: 14px;
            line-height: 1.6;
        }

        /* FORM */

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px 13px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            background: white;
            color: var(--text);
            transition: .2s ease;
        }

        input:focus,
        textarea:focus,
        select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(23,107,58,.09);
        }

        textarea {
            resize: vertical;
        }

        .btn {
            display: inline-block;
            width: 100%;
            padding: 13px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            transition: .25s ease;
        }

        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
        }

        .auth-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .auth-link a {
            color: var(--primary);
            font-weight: bold;
            text-decoration: none;
        }

        .auth-link a:hover {
            text-decoration: underline;
        }

        /* ALERT */

        .alert {
            padding: 13px 16px;
            border-radius: 9px;
            margin-bottom: 18px;
            font-size: 14px;
            line-height: 1.5;
        }

        .alert-success {
            background: #e4f7e9;
            color: #176b3a;
            border: 1px solid #c8ebd2;
        }

        .alert-error {
            background: #fde8e8;
            color: #b42318;
            border: 1px solid #f5caca;
        }

        .error-text {
            color: #b42318;
            font-size: 12px;
            margin-top: 5px;
        }

        /* FOOTER */

        .footer {
            background: #124d2c;
            color: white;
            padding: 22px 5%;
            text-align: center;
            margin-top: auto;
        }

        .footer p {
            font-size: 13px;
            color: #d9e9dd;
            line-height: 1.6;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 5%;
                align-items: flex-start;
            }

            .brand {
                font-size: 22px;
            }

            .nav-menu {
                width: 100%;
                justify-content: flex-start;
                gap: 5px;
            }

            .nav-link {
                font-size: 13px;
                padding: 9px 10px;
            }

            .user-name {
                width: 100%;
                padding: 7px 5px;
            }

            main.container {
                width: 92%;
                margin: 25px auto;
            }

            .dashboard-card {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .navbar {
                gap: 12px;
            }

            .nav-menu {
                gap: 5px;
            }

            .nav-link {
                font-size: 12px;
                padding: 8px;
            }

            .btn-logout,
            .btn-auth {
                padding: 9px 12px;
                font-size: 12px;
            }

            .auth-card {
                padding: 25px 20px;
                margin: 20px auto;
            }

            main.container {
                width: 94%;
                margin: 20px auto;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar">

        <a href="/" class="brand">
            TOKO <span>KITA.</span>
        </a>

        <div class="nav-menu">

            @auth

                @if (auth()->user()->role === 'admin')

                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('admin.categories.index') }}"
                       class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        Kategori
                    </a>

                    <a href="{{ route('admin.products.index') }}"
                       class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        Produk
                    </a>

                    <a href="{{ route('admin.orders.index') }}"
                       class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        Pesanan
                    </a>

                    <a href="{{ route('admin.payments.index') }}"
                       class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}">
                        Pembayaran
                    </a>

                @else

                    <a href="{{ route('customer.dashboard') }}"
                       class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                        Beranda
                    </a>

                    <a href="{{ route('customer.products.index') }}"
                       class="nav-link {{ request()->routeIs('customer.products.*') ? 'active' : '' }}">
                        Belanja
                    </a>

                    <a href="{{ route('customer.cart.index') }}"
                       class="nav-link {{ request()->routeIs('customer.cart.*') ? 'active' : '' }}">
                        Keranjang
                    </a>

                    <a href="{{ route('customer.orders.index') }}"
                       class="nav-link {{ request()->routeIs('customer.orders.*') ? 'active' : '' }}">
                        Riwayat Pesanan
                    </a>

                @endif

                <span class="user-name">
                    Halo, {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf

                    <button type="submit" class="btn-logout">
                        Logout
                    </button>
                </form>

            @else

                <a href="{{ route('login') }}" class="nav-link">
                    Login
                </a>

                <a href="{{ route('register') }}" class="btn-auth">
                    Daftar Sekarang
                </a>

            @endauth

        </div>

    </nav>

    {{-- KONTEN HALAMAN --}}
    <main class="container">

        @yield('content')

    </main>

    {{-- FOOTER --}}
    <footer class="footer">
        <p>
            &copy; {{ date('Y') }} <strong>Toko Kita</strong>.
            Belanja kebutuhan sehari-hari jadi lebih mudah.
        </p>
    </footer>

</body>
</html>
