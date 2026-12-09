@extends('layouts.app')

@section('title', 'Edit Enrollment - KursusKu')

@section('content')

<div class="enrollment-edit-page">

    <div class="edit-heading">
        <div>
            <h2>Edit Enrollment</h2>
            <p>Perbarui status pendaftaran peserta kursus.</p>
        </div>

        <a href="{{ route('enrollments.index') }}" class="back-btn">
            Kembali
        </a>
    </div>

    <div class="edit-card">

        <div class="edit-card-heading">
            <h4>Informasi Pendaftaran</h4>
            <p>Periksa informasi peserta sebelum mengubah status.</p>
        </div>

        <div class="info-group">
            <label>Nama Peserta</label>
            <div class="info-value">
                {{ $enrollment->participant->name ?? '-' }}
            </div>
        </div>

        <div class="info-group">
            <label>Email Peserta</label>
            <div class="info-value">
                {{ $enrollment->participant->email ?? '-' }}
            </div>
        </div>

        <div class="info-group">
            <label>Nama Kursus</label>
            <div class="info-value">
                {{ $enrollment->course->name ?? '-' }}
            </div>
        </div>

        <div class="info-group">
            <label>Tanggal Mulai Kursus</label>
            <div class="info-value">
                {{ $enrollment->course?->start_date
                    ? \Carbon\Carbon::parse($enrollment->course->start_date)->format('d-m-Y')
                    : '-' }}
            </div>
        </div>

        <form action="{{ route('enrollments.update', $enrollment->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="info-group">
                <label for="status">Status Pendaftaran</label>

                <select name="status" id="status" required>
                    <option value="registered"
                        @selected(old('status', $enrollment->status) == 'registered')>
                        Registered
                    </option>

                    <option value="confirmed"
                        @selected(old('status', $enrollment->status) == 'confirmed')>
                        Confirmed
                    </option>

                    <option value="cancelled"
                        @selected(old('status', $enrollment->status) == 'cancelled')>
                        Cancelled
                    </option>
                </select>

                @error('status')
                    <small class="error-message">{{ $message }}</small>
                @enderror
            </div>

            <div class="edit-actions">
                <a href="{{ route('enrollments.index') }}" class="cancel-btn">
                    Batal
                </a>

                <button type="submit" class="save-btn">
                    Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

<style>
.enrollment-edit-page {
    padding: 30px;
    color: #ffffff;
}

.edit-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.edit-heading h2 {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 7px;
}

.edit-heading p {
    color: #9ca3af;
    margin: 0;
}

.back-btn,
.cancel-btn {
    background: #374151;
    color: white !important;
    padding: 11px 18px;
    border-radius: 8px;
    text-decoration: none !important;
    font-weight: 600;
}

.edit-card {
    max-width: 750px;
    background: #111827;
    border: 1px solid #263044;
    border-radius: 13px;
    padding: 25px;
}

.edit-card-heading {
    margin-bottom: 25px;
}

.edit-card-heading h4 {
    font-size: 19px;
    font-weight: 700;
    margin-bottom: 7px;
}

.edit-card-heading p {
    color: #9ca3af;
    font-size: 13px;
}

.info-group {
    margin-bottom: 20px;
}

.info-group label {
    display: block;
    color: #c7d2fe;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
}

.info-value,
.info-group select {
    width: 100%;
    padding: 12px;
    background: #080b18;
    color: #ffffff;
    border: 1px solid #374151;
    border-radius: 7px;
}

.info-group select:focus {
    outline: none;
    border-color: #6366f1;
}

.info-group select option {
    background: #111827;
    color: white;
}

.error-message {
    display: block;
    color: #fca5a5;
    margin-top: 7px;
}

.edit-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
}

.save-btn {
    background: linear-gradient(90deg, #673ab7, #2962ff);
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
}

@media (max-width: 600px) {
    .enrollment-edit-page {
        padding: 15px;
    }

    .edit-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .edit-actions {
        flex-direction: column;
    }

    .edit-actions a,
    .edit-actions button {
        text-align: center;
        width: 100%;
    }
}
</style>

@endsection
