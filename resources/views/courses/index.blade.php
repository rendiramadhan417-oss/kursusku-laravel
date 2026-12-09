@extends('layouts.app')

@section('title', 'Daftar Kursus - KursusKu')

@section('content')

@php
    $totalCourses = \App\Models\Course::count();
    $openCourses = \App\Models\Course::where('status', 'open')->count();
    $closedCourses = \App\Models\Course::where('status', 'closed')->count();
@endphp

<style>
    .course-page {
        width: 100%;
        color: #f9fafb !important;
    }

    .course-page * {
        box-sizing: border-box;
    }

    .course-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 28px;
    }

    .course-heading h2 {
        color: #ffffff !important;
        font-size: 30px;
        font-weight: 800;
        margin: 0 0 8px;
    }

    .course-heading p {
        color: #cbd5e1 !important;
        font-size: 14px;
        margin: 0;
    }

    .course-add-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 13px 20px;
        border-radius: 9px;
        background: linear-gradient(100deg, #673ab7, #2962ff);
        color: #ffffff !important;
        text-decoration: none !important;
        font-size: 13px;
        font-weight: 700;
        border: none;
    }

    .course-add-btn:hover {
        color: #ffffff !important;
        transform: translateY(-2px);
    }

    .course-summary {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .summary-card {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 23px;
        background: #111827;
        border: 1px solid #374151;
        border-radius: 14px;
    }

    .summary-card span {
        display: block;
        color: #cbd5e1 !important;
        font-size: 13px;
    }

    .summary-card h3 {
        color: #ffffff !important;
        font-size: 27px;
        font-weight: 800;
        margin: 7px 0 0;
    }

    .summary-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 22px;
    }

    .summary-icon.purple {
        background: #312e81;
        color: #ddd6fe !important;
    }

    .summary-icon.blue {
        background: #1e3a8a;
        color: #bfdbfe !important;
    }

    .summary-icon.violet {
        background: #581c87;
        color: #e9d5ff !important;
    }

    .course-panel {
        background: #111827;
        border: 1px solid #374151;
        border-radius: 15px;
        padding: 24px;
        overflow: hidden;
    }

    .course-panel-header {
        padding: 18px 22px;
        margin-bottom: 22px;
        background: linear-gradient(100deg, #080b18, #312e81, #4338ca);
        border-radius: 8px;
    }

    .course-panel-header h5 {
        color: #ffffff !important;
        font-size: 18px;
        font-weight: 800;
        margin: 0;
    }

    .course-panel-header p {
        color: #e0e7ff !important;
        font-size: 13px;
        margin: 6px 0 0;
    }

    /* Tombol Export */
    .course-export-buttons {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .course-export-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        transition: .2s;
    }

    .csv-btn {
        background: linear-gradient(100deg, #673ab7, #2962ff);
        color: #ffffff !important;
        border: 1px solid #818cf8;
    }

    .pdf-btn {
        background: #991b1b;
        color: #ffffff !important;
        border: 1px solid #f87171;
    }

    .course-export-btn:hover {
        transform: translateY(-2px);
        color: #ffffff !important;
        opacity: .9;
    }

    /* Pencarian */
    .course-filter {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .course-search {
        flex: 1;
        min-width: 220px;
    }

    .course-search input,
    .course-select {
        width: 100%;
        min-height: 44px;
        padding: 11px 14px;
        background: #080f1f !important;
        color: #ffffff !important;
        border: 1px solid #4b5563 !important;
        border-radius: 9px;
        font-size: 13px;
    }

    .course-search input::placeholder {
        color: #9ca3af !important;
    }

    .course-select option {
        background: #111827 !important;
        color: #ffffff !important;
    }

    .course-filter-btn,
    .course-reset-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 44px;
        padding: 11px 19px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none !important;
        cursor: pointer;
    }

    .course-filter-btn {
        background: linear-gradient(100deg, #673ab7, #2962ff);
        color: #ffffff !important;
        border: none;
    }

    .course-reset-btn {
        background: #374151;
        color: #ffffff !important;
        border: 1px solid #6b7280;
    }

    /* Tabel kursus */
    .course-table-wrapper {
        width: 100%;
        overflow-x: auto;
        border: 1px solid #4b5563;
        border-radius: 10px;
    }

    .course-table {
        width: 100%;
        min-width: 950px;
        border-collapse: collapse;
        margin: 0;
    }

    .course-table thead {
        background: #252f46 !important;
    }

    .course-table thead th {
        padding: 16px 13px;
        color: #ffffff !important;
        background: #252f46 !important;
        font-size: 12px;
        font-weight: 800;
        text-align: left;
        white-space: nowrap;
        border-bottom: 1px solid #64748b !important;
    }

    .course-table tbody tr {
        background: #111827 !important;
    }

    .course-table tbody tr:nth-child(even) {
        background: #172033 !important;
    }

    .course-table tbody tr:hover {
        background: #26334d !important;
    }

    .course-table tbody td {
        padding: 16px 13px;
        color: #f3f4f6 !important;
        font-size: 13px;
        border-bottom: 1px solid #374151 !important;
        vertical-align: middle;
    }

    .course-code {
        display: inline-block;
        padding: 7px 10px;
        background: #312e81 !important;
        color: #e0e7ff !important;
        border: 1px solid #6366f1;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 800;
    }

    .course-name {
        color: #ffffff !important;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .course-description {
        color: #cbd5e1 !important;
        font-size: 11px;
    }

    /* Status kursus */
    .course-status {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-open {
        background: #14532d !important;
        color: #bbf7d0 !important;
        border: 1px solid #22c55e;
    }

    .status-closed {
        background: #7f1d1d !important;
        color: #fecaca !important;
        border: 1px solid #ef4444;
    }

    .status-draft {
        background: #713f12 !important;
        color: #fef08a !important;
        border: 1px solid #eab308;
    }

    /* Tombol aksi */
    .course-actions {
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .course-actions form {
        margin: 0;
    }

    .course-edit-btn,
    .course-delete-btn {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none !important;
        cursor: pointer;
        transition: .2s;
    }

    .course-edit-btn {
        background: #1e40af !important;
        color: #ffffff !important;
        border: 1px solid #60a5fa;
    }

    .course-edit-btn:hover {
        background: #2563eb !important;
        color: #ffffff !important;
    }

    .course-delete-btn {
        background: #991b1b !important;
        color: #ffffff !important;
        border: 1px solid #f87171;
    }

    .course-delete-btn:hover {
        background: #dc2626 !important;
        color: #ffffff !important;
    }

    /* Data kosong */
    .course-empty {
        text-align: center !important;
        padding: 50px 20px !important;
        color: #e5e7eb !important;
    }

    .course-empty strong {
        display: block;
        color: #ffffff !important;
        font-size: 16px;
    }

    .course-empty p {
        color: #cbd5e1 !important;
    }

    .empty-icon {
        color: #a5b4fc !important;
        font-size: 35px;
        margin-bottom: 10px;
    }

    .course-table-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-top: 20px;
        color: #cbd5e1 !important;
        font-size: 12px;
    }

    .course-pagination .page-link {
        background: #1f2937 !important;
        color: #ffffff !important;
        border-color: #4b5563 !important;
    }

    .course-pagination .page-item.active .page-link {
        background: #4f46e5 !important;
        color: #ffffff !important;
        border-color: #6366f1 !important;
    }

    .course-alert {
        padding: 14px 18px;
        margin-bottom: 22px;
        color: #bbf7d0 !important;
        background: #14532d;
        border: 1px solid #22c55e;
        border-radius: 10px;
    }

    @media(max-width: 768px) {
        .course-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .course-heading h2 {
            font-size: 24px;
        }

        .course-summary {
            grid-template-columns: 1fr;
        }

        .course-panel {
            padding: 15px;
        }

        .course-filter {
            align-items: stretch;
            flex-direction: column;
        }

        .course-search {
            width: 100%;
        }

        .course-filter-btn,
        .course-reset-btn {
            width: 100%;
        }

        .course-export-buttons {
            align-items: stretch;
            flex-direction: column;
        }

        .course-export-btn {
            width: 100%;
        }

        .course-table-footer {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="course-page">

    {{-- HEADER --}}
    <div class="course-header">
        <div class="course-heading">
            <h2>Daftar Kursus</h2>
            <p>Kelola seluruh program kursus yang tersedia di KursusKu.</p>
        </div>

        <a href="{{ route('courses.create') }}" class="course-add-btn">
            + Tambah Kursus
        </a>
    </div>

    {{-- PESAN --}}
    @if(session('success'))
        <div class="course-alert">
            {{ session('success') }}
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="course-summary">

        <div class="summary-card">
            <div class="summary-icon purple">▣</div>
            <div>
                <span>Total Kursus</span>
                <h3>{{ $totalCourses }}</h3>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon blue">✓</div>
            <div>
                <span>Kursus Dibuka</span>
                <h3>{{ $openCourses }}</h3>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon violet">▤</div>
            <div>
                <span>Kursus Ditutup</span>
                <h3>{{ $closedCourses }}</h3>
            </div>
        </div>

    </div>

    {{-- PANEL DATA --}}
    <div class="course-panel">

        <div class="course-panel-header">
            <h5>Data Kursus</h5>
            <p>Daftar program kursus yang tersedia di KursusKu.</p>
        </div>

        {{-- EXPORT CSV DAN PDF --}}
        <div class="course-export-buttons">

            <a href="{{ route('courses.export.csv', request()->query()) }}"
               class="course-export-btn csv-btn">
                ↓ Export CSV
            </a>

            <a href="{{ route('courses.export.pdf', request()->query()) }}"
               class="course-export-btn pdf-btn">
                ↓ Export PDF
            </a>

        </div>

        {{-- FILTER PENCARIAN --}}
        <form action="{{ route('courses.index') }}"
              method="GET"
              class="course-filter">

            <div class="course-search">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari kode atau nama kursus..."
                >
            </div>

            <select name="status" class="course-select">
                <option value="">Semua Status</option>
                <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>
                    Open
                </option>
                <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>
                    Closed
                </option>
                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                    Draft
                </option>
            </select>

            <button type="submit" class="course-filter-btn">
                Cari
            </button>

            <a href="{{ route('courses.index') }}" class="course-reset-btn">
                Reset
            </a>

        </form>

        {{-- TABEL KURSUS --}}
        <div class="course-table-wrapper">

            <table class="course-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Kursus</th>
                        <th>Biaya</th>
                        <th>Kuota</th>
                        <th>Tanggal Mulai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($courses as $course)

                        <tr>

                            <td>
                                {{ $loop->iteration + ($courses->firstItem() ?? 0) - 1 }}
                            </td>

                            <td>
                                <span class="course-code">
                                    {{ $course->code }}
                                </span>
                            </td>

                            <td>
                                <div class="course-name">
                                    {{ $course->name }}
                                </div>

                                @if($course->description)
                                    <div class="course-description">
                                        {{ $course->description }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                Rp {{ number_format($course->fee, 0, ',', '.') }}
                            </td>

                            <td>
                                {{ $course->quota }} Peserta
                            </td>

                            <td>
                                {{ \Carbon\Carbon::parse($course->start_date)->format('d-m-Y') }}
                            </td>

                            <td>
                                @if($course->status == 'open')
                                    <span class="course-status status-open">
                                        Open
                                    </span>
                                @elseif($course->status == 'closed')
                                    <span class="course-status status-closed">
                                        Closed
                                    </span>
                                @else
                                    <span class="course-status status-draft">
                                        Draft
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="course-actions">

                                    <a
                                        href="{{ route('courses.edit', $course) }}"
                                        class="course-edit-btn"
                                    >
                                        Edit
                                    </a>

                                    @if(auth()->user()->role === 'admin')

                                        <form
                                            action="{{ route('courses.destroy', $course) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kursus ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="course-delete-btn">
                                                Hapus
                                            </button>
                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="course-empty">
                                <div class="empty-icon">▤</div>

                                <strong>Belum Ada Data Kursus</strong>

                                <p>Data kursus yang dicari tidak ditemukan.</p>

                                <a href="{{ route('courses.create') }}"
                                   class="course-add-btn">
                                    + Tambah Kursus
                                </a>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- FOOTER DAN PAGINATION --}}
        <div class="course-table-footer">

            <span>
                Menampilkan {{ $courses->count() }}
                data dari {{ $courses->total() }} total kursus.
            </span>

            <div class="course-pagination">
                {{ $courses->withQueryString()->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
