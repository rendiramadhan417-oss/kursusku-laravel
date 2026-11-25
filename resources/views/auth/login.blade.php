<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KursusKu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #080b18, #17133b, #25205c);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 950px;
            min-height: 540px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(0,0,0,.35);
        }

        .login-left {
            background: linear-gradient(145deg, #11152d, #29216c);
            color: white;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-left img {
            width: 150px;
            max-width: 100%;
            margin-bottom: 30px;
        }

        .login-left h1 {
            font-size: 34px;
            margin-bottom: 15px;
        }

        .login-left p {
            color: #d4d5e5;
            line-height: 1.7;
        }

        .login-right {
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h2 {
            color: #171936;
            font-size: 29px;
            margin-bottom: 8px;
        }

        .description {
            color: #777;
            margin-bottom: 28px;
        }

        .form-label {
            display: block;
            font-weight: bold;
            color: #292b45;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d7d8e2;
            border-radius: 8px;
            outline: none;
            font-size: 15px;
            margin-bottom: 20px;
        }

        .form-control:focus {
            border-color: #6252d9;
            box-shadow: 0 0 0 3px rgba(98,82,217,.12);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 65px;
        }

        .show-password {
            position: absolute;
            right: 12px;
            top: 12px;
            border: none;
            background: none;
            color: #5145cd;
            cursor: pointer;
            font-weight: bold;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            margin: 0 0 25px;
            font-size: 14px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #555;
        }

        .forgot-link {
            color: #5145cd;
            text-decoration: none;
            font-weight: bold;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            background: linear-gradient(90deg, #5145cd, #2879df);
        }

        .btn-login:hover {
            opacity: .9;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-success {
            color: #155724;
            background: #d4edda;
        }

        .alert-danger {
            color: #721c24;
            background: #f8d7da;
        }

        .error-text {
            color: #dc3545;
            font-size: 13px;
            margin-top: -15px;
            margin-bottom: 15px;
        }

        @media (max-width: 700px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .login-left {
                padding: 30px;
                text-align: center;
                align-items: center;
            }

            .login-left h1 {
                font-size: 26px;
            }

            .login-right {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- BAGIAN KIRI -->
    <div class="login-left">

        <img src="{{ asset('images/kursusku-logo.png') }}" alt="Logo KursusKu">

        <h1>Selamat Datang!</h1>

        <p>
            Masuk ke akun KursusKu untuk mengakses berbagai
            informasi kursus, mengelola pendaftaran, dan
            melanjutkan proses pembelajaran Anda.
        </p>

    </div>

    <!-- BAGIAN KANAN -->
    <div class="login-right">

        <h2>Login Akun</h2>

        <p class="description">
            Silakan masukkan username dan password Anda.
        </p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <label for="username" class="form-label">
                Username
            </label>

            <input
                type="text"
                id="username"
                name="username"
                class="form-control"
                placeholder="Masukkan username"
                value="{{ old('username') }}"
                required
                autofocus
            >

            @error('username')
                <div class="error-text">{{ $message }}</div>
            @enderror

            <label for="password" class="form-label">
                Password
            </label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >

                <button
                    type="button"
                    class="show-password"
                    onclick="togglePassword()"
                    id="toggleText"
                >
                    Lihat
                </button>
            </div>

            @error('password')
                <div class="error-text">{{ $message }}</div>
            @enderror

            <div class="form-options">

                <label class="remember">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                    >
                    Ingat Saya
                </label>

                <a
                    href="{{ route('password.request') }}"
                    class="forgot-link"
                >
                    Lupa Password?
                </a>

            </div>

            <button type="submit" class="btn-login">
                Login
            </button>

        </form>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const toggleText = document.getElementById('toggleText');

        if (password.type === 'password') {
            password.type = 'text';
            toggleText.textContent = 'Sembunyi';
        } else {
            password.type = 'password';
            toggleText.textContent = 'Lihat';
        }
    }
</script>

</body>
</html>
