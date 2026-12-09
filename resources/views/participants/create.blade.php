@extends('layouts.app')

@section('content')

<div class="participant-form-page">

    <div class="participant-form-header">
        <div>
            <h1>Tambah Participant</h1>
            <p>Masukkan data peserta baru KursusKu.</p>
        </div>

        <a href="{{ route('participants.index') }}" class="btn-back">
            Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="form-alert">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="participant-form-card">

        <form action="{{ route('participants.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    required
                >
            </div>

            <div class="form-group">
                <label>Nomor Telepon</label>
                <input
                    type="text"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Masukkan nomor telepon"
                    required
                >
            </div>

            <div class="form-group">
                <label>Foto Participant</label>
                <input
                    type="file"
                    name="photo"
                    accept=".jpg,.jpeg,.png,.webp"
                >
                <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
            </div>

            <div class="form-actions">
                <a href="{{ route('participants.index') }}" class="btn-cancel">
                    Batal
                </a>

                <button type="submit" class="btn-save">
                    Simpan Participant
                </button>
            </div>

        </form>

    </div>

</div>

<style>
    .participant-form-page {
        padding: 30px;
        color: #fff;
    }

    .participant-form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .participant-form-header h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .participant-form-header p {
        color: #9ca3af;
        margin: 0;
    }

    .btn-back {
        padding: 10px 18px;
        border-radius: 7px;
        background: #374151;
        color: white !important;
        text-decoration: none !important;
    }

    .participant-form-card {
        max-width: 850px;
        padding: 28px;
        background: #111827;
        border: 1px solid #263044;
        border-radius: 13px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-group label {
        display: block;
        color: #e5e7eb;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .form-group input {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #374151;
        border-radius: 7px;
        background: #080b18;
        color: #fff;
        outline: none;
        box-sizing: border-box;
    }

    .form-group input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 2px rgba(99,102,241,.15);
    }

    .form-group input[type="file"] {
        padding: 10px;
    }

    .form-group small {
        display: block;
        margin-top: 8px;
        color: #9ca3af;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 30px;
    }

    .btn-cancel,
    .btn-save {
        padding: 11px 20px;
        border: none;
        border-radius: 7px;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
    }

    .btn-cancel {
        background: #374151;
        color: white !important;
    }

    .btn-save {
        background: linear-gradient(90deg, #673ab7, #2962ff);
        color: white;
    }

    .form-alert {
        max-width: 850px;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 8px;
        background: #451a1a;
        border: 1px solid #991b1b;
        color: #fecaca;
    }

    @media (max-width: 600px) {
        .participant-form-page {
            padding: 15px;
        }

        .participant-form-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .participant-form-card {
            padding: 18px;
        }
    }
</style>

@endsection
