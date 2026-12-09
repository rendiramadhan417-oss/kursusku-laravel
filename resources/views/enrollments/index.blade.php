@extends('layouts.app')

@section('title', 'Laporan Enrollment - KursusKu')

@section('content')

<div class="enrollment-list-page">

    {{-- HEADER --}}
    <div class="enrollment-list-heading">
        <div>
            <h2>Laporan Enrollment</h2>
            <p>Kelola dan pantau seluruh pendaftaran peserta kursus.</p>
        </div>

        <div class="enrollment-header-actions">
            <a href="{{ route('enrollments.export.csv', request()->query()) }}"
               class="enrollment-export-btn enrollment-csv-btn">
                ↓ Export CSV
            </a>

            <a href="{{ route('enrollments.export.pdf', request()->query()) }}"
               class="enrollment-export-btn enrollment-pdf-btn">
                ↓ Export PDF
            </a>

            <a href="{{ route('enrollments.create') }}"
               class="enrollment-add-btn">
                + Tambah Enrollment
            </a>
        </div>
    </div>

    {{-- PESAN BERHASIL --}}
    @if(session('success'))
        <div class="enrollment-alert enrollment-alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- PESAN GAGAL --}}
    @if(session('error'))
        <div class="enrollment-alert enrollment-alert-error">
            {{ session('error') }}
        </div>
    @endif

    {{-- PESAN VALIDASI --}}
    @if($errors->any())
        <div class="enrollment-alert enrollment-alert-error">
            <strong>Pendaftaran gagal:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTER DAN PENCARIAN --}}
    <form action="{{ route('enrollments.index') }}"
          method="GET"
          class="enrollment-filter-card">

        <div class="enrollment-filter-grid">

            <div class="enrollment-filter-group">
                <label for="search">Cari Peserta</label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    placeholder="Nama atau email peserta..."
                    value="{{ $search ?? request('search') }}"
                >
            </div>

            <div class="enrollment-filter-group">
                <label for="course_id">Filter Kursus</label>
                <select name="course_id" id="course_id">
                    <option value="">Semua Kursus</option>

                    @foreach($courses as $course)
                        <option value="{{ $course->id }}"
                            @selected(($courseId ?? request('course_id')) == $course->id)>
                            {{ $course->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="enrollment-filter-group">
                <label for="status">Status</label>
                <select name="status" id="status">
                    <option value="">Semua Status</option>

                    <option value="registered"
                        @selected(($status ?? request('status')) == 'registered')>
                        Registered
                    </option>

                    <option value="confirmed"
                        @selected(($status ?? request('status')) == 'confirmed')>
                        Confirmed
                    </option>

                    <option value="cancelled"
                        @selected(($status ?? request('status')) == 'cancelled')>
                        Cancelled
                    </option>
                </select>
            </div>

            <div class="enrollment-filter-actions">
                <button type="submit" class="enrollment-search-btn">
                    Cari
                </button>

                <a href="{{ route('enrollments.index') }}"
                   class="enrollment-reset-btn">
                    Reset
                </a>
            </div>

        </div>
    </form>

    {{-- STATISTIK --}}
    <div class="enrollment-stat-card">
        <div class="enrollment-stat-label">
            Total Seluruh Pendaftaran
        </div>

        <div class="enrollment-stat-number">
            {{ $totalEnrollment }}
        </div>

        <div class="enrollment-stat-description">
            Jumlah seluruh data enrollment yang tersimpan.
        </div>
    </div>

    {{-- TABEL ENROLLMENT --}}
    <div class="enrollment-table-card">

        <div class="enrollment-table-header">
            <div>
                <h4>Data Pendaftaran Peserta</h4>
                <p>
                    Menampilkan {{ $enrollments->count() }}
                    data pada halaman ini.
                </p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="enrollment-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peserta</th>
                        <th>Email Peserta</th>
                        <th>Nama Kursus</th>
                        <th>Tanggal Mulai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($enrollments as $index => $enrollment)

                        <tr>
                            <td>
                                <span class="enrollment-number">
                                    {{ $enrollments->firstItem() + $index }}
                                </span>
                            </td>

                            <td>
                                <span class="enrollment-person-name">
                                    {{ $enrollment->participant->name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="enrollment-email">
                                    {{ $enrollment->participant->email ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="enrollment-course-name">
                                    {{ $enrollment->course->name ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="enrollment-date">
                                    {{ $enrollment->course?->start_date
                                        ? \Carbon\Carbon::parse($enrollment->course->start_date)->format('d-m-Y')
                                        : '-' }}
                                </span>
                            </td>

                            <td>
                                <span class="enrollment-status
                                    {{ $enrollment->status === 'confirmed' ? 'status-confirmed' : '' }}
                                    {{ $enrollment->status === 'cancelled' ? 'status-cancelled' : '' }}">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="enrollment-action-group">

                                    <a href="{{ route('enrollments.edit', $enrollment->id) }}"
                                       class="enrollment-edit-btn">
                                        Edit
                                    </a>

                                    @if(auth()->user()->role === 'admin')
                                        <form
                                            action="{{ route('enrollments.destroy', $enrollment->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus enrollment ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="enrollment-delete-btn">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="enrollment-empty">
                                <span class="enrollment-empty-icon">📋</span>
                                <p>Tidak ada data enrollment yang ditemukan.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- FOOTER DAN PAGINATION --}}
        <div class="enrollment-table-footer">
            <span>
                Menampilkan {{ $enrollments->count() }}
                data dari {{ $enrollments->total() }} hasil pencarian.
            </span>

            <div class="enrollment-pagination">
                {{ $enrollments->links() }}
            </div>
        </div>

    </div>

</div>

<style>

    .enrollment-list-page {
        padding: 30px;
        color: #ffffff;
    }

    /* HEADER */

    .enrollment-list-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .enrollment-list-heading h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .enrollment-list-heading p {
        color: #9ca3af;
        margin: 0;
    }

    .enrollment-header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 9px;
        flex-wrap: wrap;
    }

    .enrollment-add-btn,
    .enrollment-export-btn {
        display: inline-block;
        color: white !important;
        padding: 12px 16px;
        border-radius: 8px;
        text-decoration: none !important;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        transition: .3s;
    }

    .enrollment-add-btn {
        background: linear-gradient(90deg, #673ab7, #2962ff);
    }

    .enrollment-csv-btn {
        background: #166534;
        border: 1px solid #22c55e;
    }

    .enrollment-pdf-btn {
        background: #991b1b;
        border: 1px solid #ef4444;
    }

    .enrollment-add-btn:hover,
    .enrollment-export-btn:hover {
        opacity: .85;
        transform: translateY(-1px);
    }

    /* ALERT */

    .enrollment-alert {
        padding: 14px 17px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .enrollment-alert-success {
        background: #123c32;
        border: 1px solid #16845e;
        color: #a7f3d0;
    }

    .enrollment-alert-error {
        background: #451a1a;
        border: 1px solid #991b1b;
        color: #fecaca;
    }

    .enrollment-alert ul {
        margin: 8px 0 0;
        padding-left: 20px;
    }

    /* FILTER */

    .enrollment-filter-card {
        background: #111827;
        border: 1px solid #263044;
        padding: 22px;
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .enrollment-filter-grid {
        display: grid;
        grid-template-columns: 2fr 1.4fr 1fr 1.2fr;
        gap: 15px;
        align-items: end;
    }

    .enrollment-filter-group label {
        display: block;
        color: #c7d2fe;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .enrollment-filter-group input,
    .enrollment-filter-group select {
        width: 100%;
        padding: 11px 12px;
        background: #080b18;
        color: #ffffff;
        border: 1px solid #374151;
        border-radius: 7px;
        outline: none;
    }

    .enrollment-filter-group input:focus,
    .enrollment-filter-group select:focus {
        border-color: #6366f1;
    }

    .enrollment-filter-group select option {
        background: #111827;
        color: white;
    }

    .enrollment-filter-actions {
        display: flex;
        gap: 8px;
    }

    .enrollment-search-btn,
    .enrollment-reset-btn {
        flex: 1;
        text-align: center;
        padding: 11px 15px;
        border: none;
        border-radius: 7px;
        color: white !important;
        font-weight: 600;
        text-decoration: none !important;
        cursor: pointer;
    }

    .enrollment-search-btn {
        background: #4f46e5;
    }

    .enrollment-reset-btn {
        background: #374151;
    }

    /* STATISTIK */

    .enrollment-stat-card {
        background: linear-gradient(120deg, #312e81, #3730a3, #1d4ed8);
        border-radius: 12px;
        padding: 22px 25px;
        margin-bottom: 22px;
        max-width: 350px;
    }

    .enrollment-stat-label {
        color: #e0e7ff;
        font-size: 14px;
        font-weight: 600;
    }

    .enrollment-stat-number {
        color: white;
        font-size: 35px;
        font-weight: 800;
        margin-top: 8px;
    }

    .enrollment-stat-description {
        color: #c7d2fe;
        font-size: 12px;
        margin-top: 5px;
    }

    /* TABEL */

    .enrollment-table-card {
        background: #111827;
        border: 1px solid #263044;
        border-radius: 13px;
        padding: 22px;
        overflow: hidden;
    }

    .enrollment-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .enrollment-table-header h4 {
        font-size: 19px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .enrollment-table-header p {
        color: #9ca3af;
        font-size: 13px;
        margin: 0;
    }

    .enrollment-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1050px;
    }

    .enrollment-table th {
        background: #1f2937;
        color: #c7d2fe;
        padding: 15px 13px;
        font-size: 13px;
        text-align: left;
        white-space: nowrap;
    }

    .enrollment-table td {
        padding: 15px 13px;
        border-bottom: 1px solid #263044;
        color: #d1d5db;
        font-size: 13px;
    }

    .enrollment-table tbody tr:hover {
        background: #1a2335;
    }

    .enrollment-number {
        background: #312e81;
        color: #c7d2fe;
        padding: 6px 10px;
        border-radius: 6px;
        font-weight: 700;
    }

    .enrollment-person-name {
        color: #ffffff;
        font-weight: 600;
    }

    .enrollment-email {
        color: #9ca3af;
    }

    .enrollment-course-name {
        color: #a5b4fc;
        font-weight: 600;
    }

    .enrollment-date {
        color: #d1d5db;
    }

    .enrollment-status {
        display: inline-block;
        background: #123c32;
        color: #6ee7b7;
        border: 1px solid #16845e;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .enrollment-status.status-confirmed {
        background: #172554;
        color: #93c5fd;
        border-color: #2563eb;
    }

    .enrollment-status.status-cancelled {
        background: #451a1a;
        color: #fecaca;
        border-color: #991b1b;
    }

    /* TOMBOL AKSI */

    .enrollment-action-group {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .enrollment-edit-btn,
    .enrollment-delete-btn {
        display: inline-block;
        padding: 8px 12px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none !important;
        color: #ffffff !important;
        cursor: pointer;
        white-space: nowrap;
    }

    .enrollment-edit-btn {
        background: linear-gradient(90deg, #673ab7, #2962ff);
    }

    .enrollment-delete-btn {
        background: #991b1b;
    }

    .enrollment-edit-btn:hover {
        opacity: 0.85;
    }

    .enrollment-delete-btn:hover {
        background: #b91c1c;
    }

    .enrollment-empty {
        text-align: center;
        padding: 45px 15px !important;
        color: #9ca3af !important;
    }

    .enrollment-empty-icon {
        display: block;
        font-size: 30px;
        margin-bottom: 10px;
    }

    .enrollment-empty p {
        margin: 0;
    }

    /* FOOTER */

    .enrollment-table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 20px;
        color: #9ca3af;
        font-size: 13px;
    }

    .enrollment-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .enrollment-pagination p {
        margin: 0;
    }

    /* RESPONSIVE */

    @media (max-width: 992px) {
        .enrollment-filter-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 850px) {
        .enrollment-list-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .enrollment-header-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 600px) {
        .enrollment-list-page {
            padding: 15px;
        }

        .enrollment-filter-grid {
            grid-template-columns: 1fr;
        }

        .enrollment-table-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }

</style>

@endsection
