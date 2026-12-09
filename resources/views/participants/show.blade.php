@extends('layouts.app')

@section('content')

<div class="participant-detail-page">

    <div class="detail-header">
        <div>
            <h1>Detail Participant</h1>
            <p>Informasi lengkap peserta KursusKu.</p>
        </div>

        <a href="{{ route('participants.index') }}" class="btn-back">
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="detail-alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="detail-card">

        <div class="detail-profile">

            @if($participant->photo)
                <img
                    src="{{ asset('storage/' . $participant->photo) }}"
                    alt="Foto {{ $participant->name }}"
                    class="detail-photo"
                >
            @else
                <div class="detail-no-photo">
                    {{ strtoupper(substr($participant->name, 0, 1)) }}
                </div>
            @endif

            <div>
                <h2>{{ $participant->name }}</h2>
                <span class="detail-badge">Participant KursusKu</span>
            </div>

        </div>

        <div class="detail-divider"></div>

        <h3>Informasi Peserta</h3>

        <div class="detail-information">

            <div class="detail-item">
                <span>Nama Lengkap</span>
                <strong>{{ $participant->name }}</strong>
            </div>

            <div class="detail-item">
                <span>Email</span>
                <strong>{{ $participant->email }}</strong>
            </div>

            <div class="detail-item">
                <span>Nomor Telepon</span>
                <strong>{{ $participant->phone }}</strong>
            </div>

            <div class="detail-item">
                <span>Tanggal Terdaftar</span>
                <strong>
                    {{ $participant->created_at?->format('d F Y, H:i') ?? '-' }}
                </strong>
            </div>

        </div>

        <div class="detail-divider"></div>

        <h3>Riwayat Pendaftaran Kursus</h3>

        @if($participant->enrollments->count() > 0)

            <div class="detail-table-wrapper">
                <table class="detail-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kursus</th>
                            <th>Kode Kursus</th>
                            <th>Status</th>
                            <th>Tanggal Pendaftaran</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($participant->enrollments as $index => $enrollment)
                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    {{ $enrollment->course?->name ?? 'Kursus tidak ditemukan' }}
                                </td>

                                <td>
                                    {{ $enrollment->course?->code ?? '-' }}
                                </td>

                                <td>
                                    <span class="detail-status">
                                        {{ ucfirst($enrollment->status ?? 'registered') }}
                                    </span>
                                </td>

                                <td>
                                    {{ $enrollment->created_at?->format('d-m-Y') ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else

            <div class="detail-empty">
                Peserta ini belum memiliki riwayat pendaftaran kursus.
            </div>

        @endif

        <div class="detail-actions">

            <a href="{{ route('participants.edit', $participant->id) }}"
               class="btn-edit">
                Edit Participant
            </a>

            <a href="{{ route('participants.index') }}"
               class="btn-back-bottom">
                Kembali ke Daftar
            </a>

        </div>

    </div>

</div>

<style>
    .participant-detail-page {
        padding: 30px;
        color: #ffffff;
    }

    .detail-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 25px;
    }

    .detail-header h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .detail-header p {
        color: #9ca3af;
        margin: 0;
    }

    .btn-back,
    .btn-back-bottom {
        background: #374151;
        color: #ffffff !important;
        padding: 10px 18px;
        border-radius: 7px;
        text-decoration: none !important;
    }

    .detail-card {
        background: #111827;
        border: 1px solid #263044;
        border-radius: 13px;
        padding: 28px;
    }

    .detail-profile {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .detail-photo,
    .detail-no-photo {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #6366f1;
    }

    .detail-no-photo {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #4f46e5;
        font-size: 35px;
        font-weight: 700;
    }

    .detail-profile h2 {
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .detail-badge {
        display: inline-block;
        padding: 6px 12px;
        background: #312e81;
        color: #c7d2fe;
        border-radius: 20px;
        font-size: 12px;
    }

    .detail-divider {
        border-top: 1px solid #263044;
        margin: 28px 0;
    }

    .detail-card h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .detail-information {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .detail-item {
        background: #080b18;
        border: 1px solid #263044;
        border-radius: 8px;
        padding: 16px;
        min-width: 0;
    }

    .detail-item span {
        display: block;
        color: #9ca3af;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .detail-item strong {
        display: block;
        color: #ffffff;
        font-size: 14px;
        overflow-wrap: anywhere;
    }

    .detail-table-wrapper {
        overflow-x: auto;
    }

    .detail-table {
        width: 100%;
        min-width: 650px;
        border-collapse: collapse;
    }

    .detail-table th {
        background: #1f2937;
        color: #c7d2fe;
        text-align: left;
        padding: 13px;
        font-size: 13px;
    }

    .detail-table td {
        padding: 13px;
        border-bottom: 1px solid #263044;
        color: #d1d5db;
        font-size: 13px;
    }

    .detail-status {
        display: inline-block;
        padding: 5px 10px;
        background: #164e3a;
        color: #a7f3d0;
        border-radius: 15px;
        font-size: 12px;
    }

    .detail-empty {
        padding: 22px;
        text-align: center;
        color: #9ca3af;
        background: #080b18;
        border-radius: 8px;
    }

    .detail-actions {
        display: flex;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 30px;
    }

    .btn-edit {
        background: linear-gradient(90deg, #673ab7, #2962ff);
        color: #ffffff !important;
        padding: 11px 20px;
        border-radius: 7px;
        text-decoration: none !important;
    }

    .detail-alert {
        padding: 13px 16px;
        margin-bottom: 20px;
        background: #123c32;
        border: 1px solid #16845e;
        color: #a7f3d0;
        border-radius: 8px;
    }

    @media (max-width: 650px) {
        .participant-detail-page {
            padding: 15px;
        }

        .detail-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .detail-information {
            grid-template-columns: 1fr;
        }

        .detail-card {
            padding: 18px;
        }
    }
</style>

@endsection
