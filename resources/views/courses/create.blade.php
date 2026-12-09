@extends('layouts.app')

@section('title', 'Tambah Kursus - KursusKu')

@section('content')

<style>
    .course-create-page {
        max-width: 1050px;
        margin: 25px auto;
        padding: 0 15px;
        color: #1e293b;
    }

    .create-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
        flex-wrap: wrap;
    }

    .create-heading h2 {
        font-size: 27px;
        font-weight: 800;
        margin: 0 0 7px;
        color: #111827;
    }

    .create-heading p {
        color: #64748b;
        margin: 0;
        font-size: 14px;
    }

    .create-back {
        display: inline-block;
        padding: 11px 18px;
        border-radius: 9px;
        background: #eef2ff;
        color: #4338ca;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    .create-back:hover {
        background: #e0e7ff;
        color: #312e81;
    }

    .create-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(15,23,42,.06);
    }

    .create-card-header {
        padding: 23px 28px;
        background: linear-gradient(110deg, #080b18, #312e81, #4338ca);
        color: white;
    }

    .create-card-header h4 {
        font-size: 18px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .create-card-header p {
        color: #c7d2fe;
        font-size: 13px;
        margin: 0;
    }

    .create-card-body {
        padding: 30px;
    }

    .create-form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
    }

    .create-field {
        margin-bottom: 4px;
    }

    .create-field.full {
        grid-column: 1 / -1;
    }

    .create-field label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 9px;
    }

    .create-field input,
    .create-field select,
    .create-field textarea {
        display: block;
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #dbe1ec;
        border-radius: 9px;
        background: #fff;
        color: #1e293b;
        font-size: 14px;
        outline: none;
        transition: .2s;
        box-sizing: border-box;
    }

    .create-field input:focus,
    .create-field select:focus,
    .create-field textarea:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,.12);
    }

    .create-field textarea {
        min-height: 115px;
        resize: vertical;
    }

    .create-error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .create-alert {
        background: #fee2e2;
        color: #b91c1c;
        border-radius: 9px;
        padding: 13px 16px;
        margin-bottom: 22px;
        font-size: 13px;
    }

    .create-divider {
        border: 0;
        border-top: 1px solid #e5e7eb;
        margin: 28px 0 22px;
    }

    .create-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .create-cancel,
    .create-submit {
        padding: 12px 22px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .create-cancel {
        background: #f1f5f9;
        color: #475569;
        border: none;
    }

    .create-submit {
        background: linear-gradient(135deg, #6366f1, #4338ca);
        color: white;
        border: none;
    }

    .create-submit:hover {
        background: #3730a3;
        color: white;
    }

    @media(max-width: 650px) {
        .create-form-grid {
            grid-template-columns: 1fr;
        }

        .create-field.full {
            grid-column: auto;
        }

        .create-card-body {
            padding: 20px;
        }

        .create-heading h2 {
            font-size: 23px;
        }
    }
</style>

<div class="course-create-page">

    <div class="create-heading">
        <div>
            <h2>Tambah Kursus</h2>
            <p>Tambahkan program kursus baru ke dalam sistem KursusKu.</p>
        </div>

        <a href="{{ route('courses.index') }}" class="create-back">
            ← Kembali ke Daftar Kursus
        </a>
    </div>

    <div class="create-card">

        <div class="create-card-header">
            <h4>Formulir Data Kursus</h4>
            <p>Lengkapi informasi kursus dengan benar.</p>
        </div>

        <div class="create-card-body">

            @if($errors->any())
                <div class="create-alert">
                    <strong>Data belum berhasil disimpan.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('courses.store') }}" method="POST">
                @csrf

                <div class="create-form-grid">

                    <div class="create-field">
                        <label for="code">Kode Kursus *</label>
                        <input
                            type="text"
                            id="code"
                            name="code"
                            value="{{ old('code') }}"
                            placeholder="Contoh: KRS001"
                            maxlength="20"
                            required
                        >
                        @error('code')
                            <div class="create-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="create-field">
                        <label for="name">Nama Kursus *</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            placeholder="Masukkan nama kursus"
                            maxlength="120"
                            required
                        >
                        @error('name')
                            <div class="create-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="create-field full">
                        <label for="description">Deskripsi Kursus</label>
                        <textarea
                            id="description"
                            name="description"
                            placeholder="Tuliskan deskripsi singkat mengenai kursus..."
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <div class="create-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="create-field">
                        <label for="fee">Biaya Kursus (Rp) *</label>
                        <input
                            type="number"
                            id="fee"
                            name="fee"
                            value="{{ old('fee', 0) }}"
                            min="0"
                            placeholder="Contoh: 500000"
                            required
                        >
                        @error('fee')
                            <div class="create-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="create-field">
                        <label for="quota">Kuota Peserta *</label>
                        <input
                            type="number"
                            id="quota"
                            name="quota"
                            value="{{ old('quota', 20) }}"
                            min="1"
                            placeholder="Masukkan kuota peserta"
                            required
                        >
                        @error('quota')
                            <div class="create-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="create-field">
                        <label for="start_date">Tanggal Mulai *</label>
                        <input
                            type="date"
                            id="start_date"
                            name="start_date"
                            value="{{ old('start_date') }}"
                            required
                        >
                        @error('start_date')
                            <div class="create-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="create-field">
                        <label for="status">Status Kursus *</label>
                        <select id="status" name="status" required>
                            <option value="draft" {{ old('status', 'draft') == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>
                            <option value="open" {{ old('status') == 'open' ? 'selected' : '' }}>
                                Open - Pendaftaran Dibuka
                            </option>
                            <option value="closed" {{ old('status') == 'closed' ? 'selected' : '' }}>
                                Closed - Pendaftaran Ditutup
                            </option>
                        </select>
                        @error('status')
                            <div class="create-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="create-divider">

                <div class="create-actions">
                    <a href="{{ route('courses.index') }}" class="create-cancel">
                        Batal
                    </a>

                    <button type="submit" class="create-submit">
                        + Simpan Kursus
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
