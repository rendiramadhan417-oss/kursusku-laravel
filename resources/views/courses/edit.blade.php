@extends('layouts.app')

@section('title', 'Edit Kursus - KursusKu')

@section('content')

<style>
    .course-edit-page {
        max-width: 1050px;
        margin: 25px auto;
        padding: 0 15px;
        color: #1e293b;
    }

    .edit-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .edit-heading h2 {
        font-size: 27px;
        font-weight: 800;
        margin: 0 0 7px;
        color: #111827;
    }

    .edit-heading p {
        font-size: 14px;
        color: #64748b;
        margin: 0;
    }

    .edit-back {
        padding: 11px 18px;
        border-radius: 9px;
        background: #eef2ff;
        color: #4338ca;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    .edit-back:hover {
        background: #e0e7ff;
        color: #312e81;
    }

    .edit-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(15,23,42,.06);
    }

    .edit-card-header {
        padding: 23px 28px;
        color: white;
        background: linear-gradient(110deg, #080b18, #312e81, #4338ca);
    }

    .edit-card-header h4 {
        font-size: 18px;
        font-weight: 800;
        margin: 0 0 5px;
    }

    .edit-card-header p {
        color: #c7d2fe;
        font-size: 13px;
        margin: 0;
    }

    .edit-card-body {
        padding: 30px;
    }

    .edit-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 22px;
    }

    .edit-field {
        margin-bottom: 4px;
    }

    .edit-field.full {
        grid-column: 1 / -1;
    }

    .edit-field label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 9px;
    }

    .edit-field input,
    .edit-field select,
    .edit-field textarea {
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
    }

    .edit-field input:focus,
    .edit-field select:focus,
    .edit-field textarea:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,.12);
    }

    .edit-field textarea {
        min-height: 115px;
        resize: vertical;
    }

    .edit-error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .edit-alert {
        background: #fee2e2;
        color: #b91c1c;
        border-radius: 9px;
        padding: 13px 16px;
        margin-bottom: 22px;
        font-size: 13px;
    }

    .edit-divider {
        border: 0;
        border-top: 1px solid #e5e7eb;
        margin: 28px 0 22px;
    }

    .edit-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .edit-cancel,
    .edit-submit {
        padding: 12px 22px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .edit-cancel {
        background: #f1f5f9;
        color: #475569;
        border: none;
    }

    .edit-submit {
        background: linear-gradient(135deg, #6366f1, #4338ca);
        color: white;
        border: none;
    }

    .edit-submit:hover {
        background: #3730a3;
    }

    @media(max-width: 650px) {
        .edit-grid {
            grid-template-columns: 1fr;
        }

        .edit-field.full {
            grid-column: auto;
        }

        .edit-card-body {
            padding: 20px;
        }

        .edit-heading h2 {
            font-size: 23px;
        }
    }
</style>

<div class="course-edit-page">

    <div class="edit-heading">
        <div>
            <h2>Edit Kursus</h2>
            <p>Perbarui informasi kursus yang sudah terdaftar.</p>
        </div>

        <a href="{{ route('courses.index') }}" class="edit-back">
            ← Kembali ke Daftar Kursus
        </a>
    </div>

    <div class="edit-card">

        <div class="edit-card-header">
            <h4>Formulir Perubahan Data Kursus</h4>
            <p>Silakan periksa dan ubah informasi kursus.</p>
        </div>

        <div class="edit-card-body">

            @if($errors->any())
                <div class="edit-alert">
                    <strong>Data belum berhasil diperbarui.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('courses.update', $course) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="edit-grid">

                    <div class="edit-field">
                        <label for="code">Kode Kursus *</label>
                        <input
                            type="text"
                            id="code"
                            name="code"
                            value="{{ old('code', $course->code) }}"
                            maxlength="20"
                            required
                        >
                        @error('code')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="edit-field">
                        <label for="name">Nama Kursus *</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $course->name) }}"
                            maxlength="120"
                            required
                        >
                        @error('name')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="edit-field full">
                        <label for="description">Deskripsi Kursus</label>
                        <textarea
                            id="description"
                            name="description"
                            placeholder="Tuliskan deskripsi kursus..."
                        >{{ old('description', $course->description) }}</textarea>
                        @error('description')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="edit-field">
                        <label for="fee">Biaya Kursus (Rp) *</label>
                        <input
                            type="number"
                            id="fee"
                            name="fee"
                            value="{{ old('fee', $course->fee) }}"
                            min="0"
                            required
                        >
                        @error('fee')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="edit-field">
                        <label for="quota">Kuota Peserta *</label>
                        <input
                            type="number"
                            id="quota"
                            name="quota"
                            value="{{ old('quota', $course->quota) }}"
                            min="1"
                            required
                        >
                        @error('quota')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="edit-field">
                        <label for="start_date">Tanggal Mulai *</label>
                        <input
                            type="date"
                            id="start_date"
                            name="start_date"
                            value="{{ old('start_date', $course->start_date?->format('Y-m-d')) }}"
                            required
                        >
                        @error('start_date')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="edit-field">
                        <label for="status">Status Kursus *</label>
                        <select id="status" name="status" required>
                            <option value="draft" {{ old('status', $course->status) == 'draft' ? 'selected' : '' }}>
                                Draft
                            </option>
                            <option value="open" {{ old('status', $course->status) == 'open' ? 'selected' : '' }}>
                                Open - Pendaftaran Dibuka
                            </option>
                            <option value="closed" {{ old('status', $course->status) == 'closed' ? 'selected' : '' }}>
                                Closed - Pendaftaran Ditutup
                            </option>
                        </select>
                        @error('status')
                            <div class="edit-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <hr class="edit-divider">

                <div class="edit-actions">
                    <a href="{{ route('courses.index') }}" class="edit-cancel">
                        Batal
                    </a>

                    <button type="submit" class="edit-submit">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
