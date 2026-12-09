@extends('layouts.app')

@section('title', 'Tambah Enrollment')

@section('content')
<style>
    .enrollment-create-page {
        max-width: 1050px;
        margin: 35px auto;
        padding: 0 20px;
        color: #1e293b;
    }

    .enrollment-heading {
        margin-bottom: 25px;
    }

    .enrollment-heading h2 {
        font-size: 28px;
        font-weight: 800;
        color: #111827;
        margin-bottom: 8px;
    }

    .enrollment-heading p {
        color: #64748b;
        margin: 0;
    }

    .enrollment-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 18px;
        padding: 32px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, .06);
    }

    .enrollment-card-header {
        display: flex;
        align-items: center;
        gap: 14px;
        padding-bottom: 22px;
        margin-bottom: 25px;
        border-bottom: 1px solid #edf0f5;
    }

    .enrollment-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 22px;
        background: linear-gradient(135deg, #6366f1, #3b82f6);
    }

    .enrollment-card-header h4 {
        font-size: 19px;
        font-weight: 750;
        margin: 0 0 4px;
        color: #111827;
    }

    .enrollment-card-header p {
        margin: 0;
        color: #64748b;
        font-size: 13px;
    }

    .enrollment-form-group {
        margin-bottom: 23px;
    }

    .enrollment-form-group label {
        display: block;
        font-weight: 650;
        font-size: 14px;
        margin-bottom: 9px;
        color: #334155;
    }

    .enrollment-form-group select {
        width: 100%;
        min-height: 49px;
        border: 1px solid #dbe1ea;
        border-radius: 10px;
        padding: 11px 14px;
        background-color: #fff;
        color: #334155;
        font-size: 14px;
        outline: none;
        transition: .2s;
    }

    .enrollment-form-group select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, .12);
    }

    .enrollment-info {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        padding: 15px 17px;
        margin: 25px 0;
        border: 1px solid #c7d2fe;
        border-radius: 11px;
        background: #eef2ff;
        color: #4338ca;
        font-size: 13px;
        line-height: 1.6;
    }

    .enrollment-info strong {
        color: #3730a3;
    }

    .enrollment-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding-top: 22px;
        border-top: 1px solid #edf0f5;
    }

    .enrollment-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        padding: 12px 21px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: .2s;
    }

    .enrollment-btn-save {
        color: white;
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        box-shadow: 0 5px 12px rgba(99, 102, 241, .2);
    }

    .enrollment-btn-save:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(99, 102, 241, .3);
    }

    .enrollment-btn-back {
        color: #475569;
        background: #f1f5f9;
    }

    .enrollment-btn-back:hover {
        color: #1e293b;
        background: #e2e8f0;
    }

    .enrollment-error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 7px;
    }

    @media (max-width: 600px) {
        .enrollment-card {
            padding: 20px;
        }

        .enrollment-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .enrollment-btn {
            width: 100%;
        }
    }
</style>

<div class="enrollment-create-page">

    <div class="enrollment-heading">
        <h2>Tambah Enrollment</h2>
        <p>Daftarkan peserta ke kursus yang tersedia di KursusKu.</p>
    </div>

    <div class="enrollment-card">

        <div class="enrollment-card-header">
            <div class="enrollment-icon">＋</div>
            <div>
                <h4>Formulir Enrollment</h4>
                <p>Lengkapi informasi peserta dan kursus.</p>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('enrollments.store') }}" method="POST">
            @csrf

            <div class="enrollment-form-group">
                <label for="participant_id">Nama Peserta</label>
                <select name="participant_id" id="participant_id" required>
                    <option value="">-- Pilih Peserta --</option>
                    @foreach($participants as $participant)
                        <option value="{{ $participant->id }}"
                            @selected(old('participant_id') == $participant->id)>
                            {{ $participant->name }} - {{ $participant->email }}
                        </option>
                    @endforeach
                </select>
                @error('participant_id')
                    <div class="enrollment-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="enrollment-form-group">
                <label for="course_id">Pilih Kursus</label>
                <select name="course_id" id="course_id" required>
                    <option value="">-- Pilih Kursus --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->id }}"
                            @selected(old('course_id') == $course->id)>
                            {{ $course->code }} - {{ $course->name }}
                        </option>
                    @endforeach
                </select>
                @error('course_id')
                    <div class="enrollment-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="enrollment-info">
                <span>ⓘ</span>
                <div>
                    <strong>Informasi:</strong>
                    Status pendaftaran akan otomatis diatur menjadi
                    <strong>registered</strong>.
                </div>
            </div>

            <div class="enrollment-actions">
                <a href="{{ route('enrollments.index') }}"
                   class="enrollment-btn enrollment-btn-back">
                    ← Kembali
                </a>

                <button type="submit"
                        class="enrollment-btn enrollment-btn-save">
                    ✓ Simpan Enrollment
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
