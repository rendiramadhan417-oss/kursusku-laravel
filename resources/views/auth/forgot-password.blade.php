<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - KursusKu</title>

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
            padding: 25px;
        }

        .forgot-container {
            width: 100%;
            max-width: 950px;
            min-height: 500px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: #ffffff;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(0,0,0,.35);
        }

        .forgot-left {
            background: linear-gradient(145deg, #11152d, #29216c);
            color: white;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .forgot-left img {
            width: 155px;
            margin-bottom: 30px;
        }

        .forgot-left h1 {
            font-size: 34px;
            margin: 0 0 15px;
        }

        .forgot-left p {
            color: #d4d5e5;
            line-height: 1.8;
            font-size: 15px;
        }

        .forgot-right {
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .forgot-right h2 {
            color: #171936;
            font-size: 29px;
            margin: 0 0 12px;
        }

        .description {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .form-label {
            display: block;
            color: #292b45;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .form-control {
            width: 100%;
            height: 48px;
            padding: 12px 15px;
            border: 1px solid #d7d8e2;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            margin-bottom: 20px;
        }

        .form-control:focus {
            border-color: #6252d9;
            box-shadow: 0 0 0 3px rgba(98,82,217,.12);
        }

        .btn-submit {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(90deg, #5145cd, #2879df);
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: .2s;
        }

        .btn-submit:hover {
            opacity: .9;
            transform: translateY(-1px);
        }

        .back-login {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #5145cd;
            text-decoration: none;
            font-weight: bold;
        }

        .back-login:hover {
            color: #2879df;
        }

        .alert {
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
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

        @media (max-width: 700px) {
            .forgot-container {
                grid-template-columns: 1fr;
            }

            .forgot-left {
                padding: 30px;
                text-align: center;
                align-items: center;
            }

            .forgot-left h1 {
                font-size: 27px;
            }

            .forgot-right {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="forgot-container">

    <div class="forgot-left">
        <img src="{{ asset('images/kursusku-logo.png') }}" alt="Logo KursusKu">

        <h1>Lupa Password?</h1>

        <p>
            Jangan khawatir jika Anda lupa password akun.
            Masukkan email yang telah terdaftar di KursusKu.
            Kami akan membantu Anda mengatur ulang password
            agar dapat masuk kembali ke akun.
        </p>
    </div>

    <div class="forgot-right">

        <h2>Reset Password</h2>

        <p class="description">
            Masukkan alamat email akun Anda untuk mendapatkan
            tautan pengaturan ulang password.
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

        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <label for="email" class="form-label">
                Email Akun
            </label>

            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email terdaftar"
                value="{{ old('email') }}"
                required
                autofocus
            >

            <button type="submit" class="btn-submit">
                Kirim Tautan Reset Password
            </button>
        </form>

        <a href="{{ route('login') }}" class="back-login">
            ← Kembali ke Login
        </a>

    </div>

</div>

</body>
</html>
