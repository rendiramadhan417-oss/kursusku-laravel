<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - KursusKu</title>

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

        .reset-container {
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

        .reset-left {
            background: linear-gradient(145deg, #11152d, #29216c);
            color: white;
            padding: 50px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .reset-left img {
            width: 155px;
            margin-bottom: 30px;
        }

        .reset-left h1 {
            font-size: 34px;
            margin: 0 0 15px;
        }

        .reset-left p {
            color: #d4d5e5;
            line-height: 1.8;
            font-size: 15px;
        }

        .reset-right {
            padding: 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .reset-right h2 {
            color: #171936;
            font-size: 29px;
            margin: 0 0 10px;
        }

        .description {
            color: #777;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            color: #292b45;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .form-control {
            width: 100%;
            height: 47px;
            padding: 12px 14px;
            border: 1px solid #d7d8e2;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            margin-bottom: 19px;
        }

        .form-control:focus {
            border-color: #6252d9;
            box-shadow: 0 0 0 3px rgba(98,82,217,.12);
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 75px;
        }

        .show-password {
            position: absolute;
            right: 12px;
            top: 12px;
            border: none;
            background: transparent;
            color: #5145cd;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-submit {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            background: linear-gradient(90deg, #5145cd, #2879df);
            margin-top: 5px;
        }

        .btn-submit:hover {
            opacity: .9;
        }

        .back-login {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #5145cd;
            text-decoration: none;
            font-weight: bold;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        @media (max-width: 700px) {
            .reset-container {
                grid-template-columns: 1fr;
            }

            .reset-left {
                padding: 30px;
                text-align: center;
                align-items: center;
            }

            .reset-left h1 {
                font-size: 27px;
            }

            .reset-right {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="reset-container">

    <!-- BAGIAN KIRI -->
    <div class="reset-left">

        <img src="{{ asset('images/kursusku-logo.png') }}" alt="Logo KursusKu">

        <h1>Buat Password Baru</h1>

        <p>
            Atur kembali password akun KursusKu Anda.
            Gunakan password yang kuat dan mudah Anda ingat
            agar akun tetap aman.
        </p>

    </div>

    <!-- BAGIAN KANAN -->
    <div class="reset-right">

        <h2>Reset Password</h2>

        <p class="description">
            Masukkan password baru untuk akun Anda.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <label class="form-label" for="email">
                Email Akun
            </label>

            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                value="{{ old('email', $email ?? request('email')) }}"
                required
                readonly
            >

            <label class="form-label" for="password">
                Password Baru
            </label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Minimal 8 karakter"
                    required
                >

                <button
                    type="button"
                    class="show-password"
                    onclick="togglePassword('password', 'showPassword')"
                    id="showPassword">
                    Lihat
                </button>
            </div>

            <label class="form-label" for="password_confirmation">
                Konfirmasi Password
            </label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password baru"
                    required
                >

                <button
                    type="button"
                    class="show-password"
                    onclick="togglePassword('password_confirmation', 'showConfirm')"
                    id="showConfirm">
                    Lihat
                </button>
            </div>

            <button type="submit" class="btn-submit">
                Simpan Password Baru
            </button>

        </form>

        <a href="{{ route('login') }}" class="back-login">
            ← Kembali ke Login
        </a>

    </div>

</div>

<script>
    function togglePassword(inputId, buttonId) {
        const input = document.getElementById(inputId);
        const button = document.getElementById(buttonId);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = 'Sembunyi';
        } else {
            input.type = 'password';
            button.textContent = 'Lihat';
        }
    }
</script>

</body>
</html>
