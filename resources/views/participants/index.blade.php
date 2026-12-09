@extends('layouts.app')

@section('content')

<div class="participant-page">

    {{-- HEADER --}}
    <div class="participant-header">
        <div>
            <h1>Data Participant</h1>
            <p>Kelola seluruh data peserta yang terdaftar di KursusKu.</p>
        </div>

        <a href="{{ route('participants.create') }}" class="participant-add-btn">
            + Tambah Participant
        </a>
    </div>

    {{-- PESAN BERHASIL --}}
    @if(session('success'))
        <div class="participant-alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- PESAN GAGAL --}}
    @if(session('error'))
        <div class="participant-alert participant-alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- PESAN VALIDASI --}}
    @if($errors->any())
        <div class="participant-alert participant-alert-error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="participant-card">

        {{-- HEADER CARD --}}
        <div class="participant-card-header">
            <div>
                <h3>Daftar Participant</h3>
                <p>Jumlah data: {{ $participants->total() }} peserta</p>
            </div>
        </div>

        {{-- TOMBOL EXPORT --}}
        <div class="participant-export-buttons">

            <a href="{{ route('participants.export.csv', request()->query()) }}"
               class="participant-export-btn csv">
                ↓ Export CSV
            </a>

            <a href="{{ route('participants.export.pdf', request()->query()) }}"
               class="participant-export-btn pdf">
                ↓ Export PDF
            </a>

        </div>

        {{-- PENCARIAN --}}
        <form action="{{ route('participants.index') }}"
              method="GET"
              class="participant-search">

            <input
                type="text"
                name="search"
                value="{{ $search ?? request('search') }}"
                placeholder="Cari nama, email, atau telepon..."
            >

            <button type="submit">Cari</button>

            @if(request('search'))
                <a href="{{ route('participants.index') }}">Reset</a>
            @endif

        </form>

        {{-- TABEL PARTICIPANT --}}
        <div class="participant-table-wrapper">

            <table class="participant-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Participant</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Tanggal Bergabung</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($participants as $index => $participant)

                        <tr>

                            <td>
                                {{ $participants->firstItem() + $index }}
                            </td>

                            <td>
                                @if($participant->photo)
                                    <img
                                        src="{{ asset('storage/' . $participant->photo) }}"
                                        alt="Foto {{ $participant->name }}"
                                        class="participant-photo"
                                    >
                                @else
                                    <div class="participant-no-photo">
                                        {{ strtoupper(substr($participant->name, 0, 1)) }}
                                    </div>
                                @endif
                            </td>

                            <td class="participant-name">
                                {{ $participant->name }}
                            </td>

                            <td>{{ $participant->email }}</td>

                            <td>{{ $participant->phone }}</td>

                            <td>
                                {{ $participant->created_at?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td>
                                <div class="participant-actions">

                                    <a
                                        href="{{ route('participants.show', $participant->id) }}"
                                        class="participant-action detail">
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('participants.edit', $participant->id) }}"
                                        class="participant-action edit">
                                        Edit
                                    </a>

                                    {{-- HAPUS KHUSUS ADMIN --}}
                                    @if(auth()->user()->role === 'admin')
                                        <form
                                            action="{{ route('participants.destroy', $participant->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus participant ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="participant-action delete">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="participant-empty">
                                Belum ada data participant.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        <div class="participant-pagination">
            {{ $participants->withQueryString()->links() }}
        </div>

    </div>

</div>

<style>
    .participant-page {
        padding: 30px;
        color: #ffffff;
    }

    .participant-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .participant-header h1 {
        color: #ffffff !important;
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .participant-header p,
    .participant-card-header p {
        color: #9ca3af !important;
        margin: 0;
    }

    .participant-add-btn {
        background: linear-gradient(90deg, #673ab7, #2962ff);
        color: white !important;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none !important;
        font-weight: 600;
        white-space: nowrap;
    }

    .participant-add-btn:hover {
        opacity: 0.9;
    }

    .participant-card {
        background: #111827;
        border: 1px solid #263044;
        border-radius: 13px;
        padding: 22px;
        overflow: hidden;
    }

    .participant-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 18px;
    }

    .participant-card-header h3 {
        color: #ffffff !important;
        font-size: 19px;
        margin-bottom: 6px;
        font-weight: 700;
    }

    /* EXPORT CSV DAN PDF */
    .participant-export-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .participant-export-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 17px;
        border-radius: 7px;
        color: #ffffff !important;
        text-decoration: none !important;
        font-size: 13px;
        font-weight: 700;
        transition: .2s;
    }

    .participant-export-btn.csv {
        background: linear-gradient(90deg, #673ab7, #2962ff);
        border: 1px solid #818cf8;
    }

    .participant-export-btn.pdf {
        background: #991b1b;
        border: 1px solid #f87171;
    }

    .participant-export-btn:hover {
        opacity: .9;
        transform: translateY(-2px);
    }

    /* PENCARIAN */
    .participant-search {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .participant-search input {
        background: #080b18 !important;
        color: white !important;
        border: 1px solid #374151 !important;
        border-radius: 7px;
        padding: 10px 13px;
        min-width: 230px;
    }

    .participant-search input::placeholder {
        color: #9ca3af !important;
    }

    .participant-search button {
        border: none;
        border-radius: 7px;
        padding: 10px 17px;
        color: white !important;
        background: #4f46e5;
        cursor: pointer;
    }

    .participant-search a {
        color: #a5b4fc !important;
        text-decoration: none;
        padding: 10px;
    }

    /* TABEL */
    .participant-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .participant-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 850px;
    }

    .participant-table th {
        background: #1f2937 !important;
        color: #c7d2fe !important;
        font-size: 13px;
        padding: 15px 12px;
        text-align: left;
        white-space: nowrap;
    }

    .participant-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #263044;
        color: #d1d5db !important;
        font-size: 13px;
    }

    .participant-table tbody tr:hover {
        background: #1a2335 !important;
    }

    .participant-photo,
    .participant-no-photo {
        width: 43px;
        height: 43px;
        border-radius: 50%;
        object-fit: cover;
    }

    .participant-no-photo {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #4f46e5;
        color: white !important;
        font-weight: 700;
        font-size: 17px;
    }

    .participant-name {
        color: #ffffff !important;
        font-weight: 600;
    }

    /* AKSI */
    .participant-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }

    .participant-actions form {
        margin: 0;
    }

    .participant-action {
        display: inline-block;
        padding: 7px 10px;
        border: none;
        border-radius: 5px;
        color: white !important;
        text-decoration: none !important;
        font-size: 12px;
        cursor: pointer;
    }

    .participant-action.detail {
        background: #2563eb;
    }

    .participant-action.edit {
        background: #7c3aed;
    }

    .participant-action.delete {
        background: #dc2626;
    }

    .participant-action:hover {
        opacity: 0.85;
    }

    .participant-empty {
        text-align: center;
        padding: 35px !important;
        color: #9ca3af !important;
    }

    /* ALERT */
    .participant-alert {
        background: #123c32;
        border: 1px solid #16845e;
        color: #a7f3d0 !important;
        border-radius: 8px;
        padding: 13px 16px;
        margin-bottom: 20px;
    }

    .participant-alert-error {
        background: #451a1a;
        border-color: #991b1b;
        color: #fecaca !important;
    }

    .participant-alert ul {
        margin: 0;
        padding-left: 20px;
    }

    /* PAGINATION */
    .participant-pagination {
        margin-top: 20px;
    }

    .participant-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .participant-pagination .page-link {
        background: #1f2937 !important;
        color: #ffffff !important;
        border-color: #374151 !important;
    }

    .participant-pagination .page-item.active .page-link {
        background: #4f46e5 !important;
        border-color: #6366f1 !important;
    }

    @media (max-width: 768px) {
        .participant-page {
            padding: 15px;
        }

        .participant-header,
        .participant-card-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .participant-search {
            width: 100%;
        }

        .participant-search input {
            min-width: 0;
            flex: 1;
        }

        .participant-export-buttons {
            flex-direction: column;
        }

        .participant-export-btn {
            width: 100%;
        }
    }
</style>

@endsection
