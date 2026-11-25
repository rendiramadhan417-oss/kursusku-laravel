@extends('layouts.app')

@section('title', 'Profil Saya - KursusKu')

@section('content')

<style>
    .profile-page {
        max-width: 1120px;
        width: calc(100% - 40px);
        margin: 30px auto;
        color: #111827;
    }

    .profile-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 24px;
    }

    .profile-eyebrow {
        color: #673ab7;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 2px;
        margin-bottom: 6px;
    }

    .profile-subtitle {
        color: #7b849b;
        font-size: 13px;
    }

    /* SUSUNAN DUA KOLOM */
    .profile-layout {
        display: grid;
        grid-template-columns: 7fr 5fr;
        gap: 18px;
        align-items: start;
    }

    .profile-left,
    .profile-right {
        min-width: 0;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #e9e7f3;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 8px 25px rgba(30, 30, 70, .05);
        margin-bottom: 18px;
    }

    .profile-card-title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 22px;
    }

    .profile-icon {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        background: #f0eaff;
        color: #673ab7;
        font-size: 20px;
        font-weight: bold;
    }

    .profile-card h5 {
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .profile-card small {
        color: #8991a5;
    }

    /* FORM */
    .profile-page .form-group {
        display: block;
        width: 100%;
        margin-bottom: 17px;
    }

    .profile-page .form-label {
        display: block;
        width: 100%;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
        color: #111827;
    }

    .profile-page .form-control {
        display: block;
        width: 100%;
        min-height: 43px;
        border: 1px solid #deddeb;
        border-radius: 8px;
        font-size: 13px;
        padding: 10px 12px;
        background: #fff;
        color: #111827;
        box-sizing: border-box;
    }

    .profile-page .form-control:focus {
        border-color: #7544c7;
        box-shadow: 0 0 0 3px rgba(103, 58, 183, .10);
        outline: none;
    }

    .btn-kursusku {
        color: white;
        border: 0;
        border-radius: 8px;
        padding: 11px 20px;
        font-size: 13px;
        font-weight: 700;
        background: linear-gradient(100deg, #673ab7, #2962ff);
        cursor: pointer;
    }

    .btn-kursusku:hover {
        color: white;
        opacity: .92;
    }

    /* INFORMASI AKUN */
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f0eff5;
        font-size: 13px;
    }

    .info-row:last-child {
        border-bottom: 0;
    }

    .info-label {
        color: #7b849b;
        flex-shrink: 0;
    }

    .info-value {
        color: #111827;
        font-weight: 600;
        text-align: right;
        overflow-wrap: anywhere;
    }

    .role-badge {
        display: inline-block;
        background: #f0eaff;
        color: #673ab7;
        border-radius: 20px;
        padding: 6px 13px;
        font-size: 12px;
        font-weight: 700;
    }

    .security-note {
        color: #7b849b;
        font-size: 13px;
        line-height: 1.7;
    }

    .profile-divider {
        border: 0;
        border-top: 1px solid #f0eff5;
        margin: 20px 0;
    }

    .profile-alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 18px;
    }

    .profile-page .text-danger {
        display: block;
        font-size: 12px;
        margin-top: 5px;
    }

    .profile-page .text-muted {
        display: block;
        font-size: 12px;
        margin-top: 6px;
        color: #8991a5;
    }

    /* RESPONSIVE */
    @media (max-width: 850px) {
        .profile-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 550px) {
        .profile-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .profile-card {
            padding: 18px;
        }

        .profile-page {
            width: calc(100% - 24px);
            margin: 20px auto;
        }
    }
</style>

<div class="profile-page">

    <!-- HEADER PROFIL -->
    <div class="profile-heading">
        <div>
            <div class="profile-eyebrow">MY PROFILE</div>

            <h3 class="fw-bold mb-1">Profil Saya</h3>

            <div class="profile-subtitle">
                Perbarui identitas dan informasi akun KursusKu Anda.
            </div>
        </div>

        <a href="{{ route('home') }}"
           class="btn btn-outline-secondary btn-sm px-3 py-2">
            ← Kembali ke Beranda
        </a>
    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success profile-alert">
            {{ session('success') }}
        </div>
    @endif

    @if(session('password_success'))
        <div class="alert alert-success profile-alert">
            {{ session('password_success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger profile-alert">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- LAYOUT UTAMA -->
    <div class="profile-layout">

        <!-- KOLOM KIRI -->
        <div class="profile-left">

            <div class="profile-card">

                <div class="profile-card-title">
                    <div class="profile-icon">A</div>

                    <div>
                        <h5>Identitas & Kontak</h5>
                        <small>Perbarui informasi pribadi akun Anda.</small>
                    </div>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="form-label">Nama Lengkap *</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control"
                            value="{{ old('name', $user->name) }}"
                            required
                        >

                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Username *</label>

                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            value="{{ old('username', $user->username) }}"
                            required
                        >

                        @error('username')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Login *</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email', $user->email) }}"
                            required
                        >

                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <small class="text-muted">
                            Email digunakan sebagai informasi akun Anda.
                        </small>
                    </div>

                    <hr class="profile-divider">

                    <button type="submit" class="btn-kursusku">
                        Simpan Perubahan
                    </button>

                </form>
            </div>

        </div>

        <!-- KOLOM KANAN -->
        <div class="profile-right">

            <!-- INFORMASI AKSES -->
            <div class="profile-card">

                <div class="profile-eyebrow">ACCOUNT ACCESS</div>

                <h5 class="mb-3">Informasi Akses</h5>

                <div class="info-row">
                    <span class="info-label">Role Akun</span>

                    <span class="role-badge">
                        {{ ucfirst($user->role) }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Username</span>

                    <span class="info-value">
                        {{ $user->username }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Email</span>

                    <span class="info-value">
                        {{ $user->email }}
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Bergabung</span>

                    <span class="info-value">
                        {{ $user->created_at ? $user->created_at->format('d/m/Y') : '-' }}
                    </span>
                </div>

            </div>

            <!-- KEAMANAN AKUN -->
            <div class="profile-card">

                <div class="profile-card-title">
                    <div class="profile-icon">🔒</div>

                    <div>
                        <div class="profile-eyebrow mb-1">SECURITY</div>
                        <h5>Keamanan Akun</h5>
                    </div>
                </div>

                <p class="security-note">
                    Lindungi akun KursusKu Anda. Gunakan password yang kuat
                    dan jangan membagikan informasi login kepada orang lain.
                </p>

                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="form-label">Password Saat Ini</label>

                        <input
                            type="password"
                            name="current_password"
                            class="form-control"
                            required
                        >

                        @error('current_password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password Baru</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required
                        >

                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Konfirmasi Password Baru
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-kursusku w-100">
                        Ganti Password
                    </button>

                </form>

            </div>

            <!-- LOGOUT -->
            <div class="profile-card">

                <h5>Keluar dari Akun</h5>

                <p class="security-note mb-3">
                    Akhiri sesi login Anda dengan aman.
                </p>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button
                        type="submit"
                        class="btn btn-outline-danger w-100">
                        Logout
                    </button>
                </form>

            </div>

        </div>

    </div>

</div>

@endsection
