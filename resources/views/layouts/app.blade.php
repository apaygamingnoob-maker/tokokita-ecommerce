<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Kita')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #f4f7f4;
            color: #26352b;
        }

        .navbar {
            background: #176b3a;
            color: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            color: white;
            text-decoration: none;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 45px auto;
        }

        .auth-card {
            background: white;
            width: 100%;
            max-width: 440px;
            margin: 35px auto;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0,0,0,.07);
        }

        .auth-card h2 {
            margin-bottom: 10px;
            color: #176b3a;
            text-align: center;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 17px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        input:focus, textarea:focus {
            border-color: #176b3a;
        }

        .btn {
            display: inline-block;
            width: 100%;
            padding: 13px;
            background: #176b3a;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
        }

        .btn:hover {
            background: #10552d;
        }

        .auth-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .auth-link a {
            color: #176b3a;
            font-weight: bold;
            text-decoration: none;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            background: #e4f7e9;
            color: #176b3a;
        }

        .alert-error {
            background: #fde8e8;
            color: #b42318;
        }

        .dashboard-card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 25px rgba(0,0,0,.05);
        }

        .dashboard-card h2 {
            color: #176b3a;
            margin-bottom: 12px;
        }

        .logout-form {
            display: inline;
        }

        .btn-logout {
            background: #fff;
            color: #176b3a;
            border: none;
            border-radius: 7px;
            padding: 9px 15px;
            cursor: pointer;
            font-weight: bold;
        }

        .error-text {
            color: #b42318;
            font-size: 12px;
            margin-top: 5px;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 15px 5%;
            }

            .auth-card {
                padding: 25px 20px;
            }

            .container {
                margin-top: 25px;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="/" class="brand">TOKO KITA</a>

        @auth
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        @endauth
    </nav>

    <main class="container">
        @yield('content')
    </main>

</body>
</html>
