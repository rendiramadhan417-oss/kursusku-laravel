<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Kursus - KursusKu</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f5fb;
            color: #1e293b;
            min-height: 100vh;
        }

        .navbar {
            background: #080b18;
            padding: 18px 8%;
            color: white;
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

        .navbar a.back {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .container {
            max-width: 750px;
            margin: 45px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 8px 30px rgba(0,0,0,.06);
        }

        .heading {
            margin-bottom: 25px;
        }

        .heading h1 {
            font-size: 27px;
            margin-bottom: 9px;
            color: #111827;
        }

        .heading p {
            color: #64748b;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 14px;
        }

        input, select {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #dbe0ea;
            border-radius: 9px;
            font-size: 14px;
            outline: none;
            background: white;
        }

        input:focus, select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        }

        .help {
            color: #64748b;
            font-size: 12px;
            margin-top: 7px;
        }

        .btn {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 9px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn:hover {
            opacity: .92;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 13px 15px;
            border-radius: 9px;
            margin-bottom: 20px;
        }

        .error-text {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        @media (max-width: 600px) {
            .card {
                padding: 23px 18px;
            }

            .container {
                margin: 25px auto;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ url('/') }}" class="brand">KursusKu</a>
    <a href="{{ url('/') }}" class="back">Kembali ke Beranda</a>
</nav>

<div class="container">
    <div class="card">

        <div class="heading">
            <h1>Formulir Pendaftaran Kursus</h1>
            <p>
                Silakan lengkapi data diri dan pilih kursus yang ingin diikuti.
                Pendaftaran ini dapat dilakukan tanpa harus login.
            </p>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                Mohon periksa kembali data yang Anda masukkan.
            </div>
        @endif

        <form action="{{ route('public-registration.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label for="course_id">Pilih Kursus</label>
                <select name="course_id" id="course_id" required>
                    <option value="">-- Pilih Kursus --</option>

                    @foreach($courses as $course)
                        <option value="{{ $course->id }}"
                            {{ old('course_id') == $course->id ? 'selected' : '' }}>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>

                @error('course_id')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name') }}"
                       placeholder="Masukkan nama lengkap"
                       required>

                @error('name')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       required>

                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="phone">Nomor Telepon</label>
                <input type="text"
                       name="phone"
                       id="phone"
                       value="{{ old('phone') }}"
                       placeholder="Masukkan nomor telepon"
                       required>

                @error('phone')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="photo">Foto Peserta</label>
                <input type="file"
                       name="photo"
                       id="photo"
                       accept=".jpg,.jpeg,.png,.webp"
                       required>

                <p class="help">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</p>

                @error('photo')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn">
                Kirim Pendaftaran
            </button>

        </form>
    </div>
</div>

</body>
</html>
