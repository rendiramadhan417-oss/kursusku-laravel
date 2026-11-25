@extends('layouts.app')

@section('title', 'Daftar Kursus - KursusKu')

@section('content')
<div class="course-page">

    {{-- Header halaman --}}
    <div class="course-header">
        <div class="course-heading">
            <span class="course-label">MANAJEMEN KURSUS</span>
            <h2>Daftar Kursus</h2>
            <p>Kelola dan pantau seluruh program kursus KursusKu.</p>
        </div>

        <a href="{{ route('courses.create') }}" class="course-add-btn">
            <span>+</span> Tambah Kursus
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="course-alert">
            <strong>Berhasil!</strong> {{ session('success') }}
        </div>
    @endif

    {{-- Ringkasan --}}
    <div class="course-summary">
        <div class="summary-card">
            <div class="summary-icon purple">▤</div>
            <div>
                <span>Total Kursus</span>
                <h3>{{ $courses->total() }}</h3>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon blue">◉</div>
            <div>
                <span>Kursus Ditampilkan</span>
                <h3>{{ $courses->count() }}</h3>
            </div>
        </div>

        <div class="summary-card">
            <div class="summary-icon violet">⌕</div>
            <div>
                <span>Jumlah Per Halaman</span>
                <h3>10</h3>
            </div>
        </div>
    </div>

    {{-- Filter dan pencarian --}}
    <div class="course-panel">
        <div class="course-panel-header">
            <div>
                <h5>Data Kursus</h5>
                <p>Daftar seluruh kursus yang tersedia.</p>
            </div>
        </div>

        <form action="{{ route('courses.index') }}" method="GET" class="course-filter">
            <div class="course-search">
                <span>⌕</span>
                <input
                    type="text"
                    name="q"
                    value="{{ $search ?? request('q') }}"
                    placeholder="Cari kode atau nama kursus..."
                >
            </div>

            <select name="status" class="course-select">
                <option value="">Semua Status</option>
                <option value="open" {{ ($status ?? request('status')) == 'open' ? 'selected' : '' }}>
                    Dibuka
                </option>
                <option value="closed" {{ ($status ?? request('status')) == 'closed' ? 'selected' : '' }}>
                    Ditutup
                </option>
                <option value="draft" {{ ($status ?? request('status')) == 'draft' ? 'selected' : '' }}>
                    Draft
                </option>
            </select>

            <button type="submit" class="course-filter-btn">
                Cari Data
            </button>

            <a href="{{ route('courses.index') }}" class="course-reset-btn">
                Reset
            </a>
        </form>

        {{-- Tabel kursus --}}
        <div class="course-table-wrapper">
            <table class="course-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode Kursus</th>
                        <th>Nama Kursus</th>
                        <th>Biaya</th>
                        <th>Kuota</th>
                        <th>Tanggal Mulai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $index => $course)
                        <tr>
                            <td>{{ $courses->firstItem() + $index }}</td>

                            <td>
                                <span class="course-code">
                                    {{ $course->code }}
                                </span>
                            </td>

                            <td>
                                <div class="course-name">
                                    {{ $course->name }}
                                </div>
                                <small class="course-description">
                                    Program KursusKu
                                </small>
                            </td>

                            <td>
                                <strong>
                                    Rp{{ number_format($course->fee, 0, ',', '.') }}
                                </strong>
                            </td>

                            <td>{{ $course->quota }} Peserta</td>

                            <td>
                                {{ $course->start_date
                                    ? \Carbon\Carbon::parse($course->start_date)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if($course->status == 'open')
                                    <span class="course-status status-open">Dibuka</span>
                                @elseif($course->status == 'closed')
                                    <span class="course-status status-closed">Ditutup</span>
                                @else
                                    <span class="course-status status-draft">Draft</span>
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

                                    <form
                                        action="{{ route('courses.destroy', $course) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus kursus ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="course-delete-btn">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="course-empty">
                                <div class="empty-icon">▤</div>
                                <strong>Belum Ada Data Kursus</strong>
                                <p>Silakan tambahkan kursus atau ubah filter pencarian.</p>
                                <a href="{{ route('courses.create') }}" class="course-add-btn">
                                    + Tambah Kursus
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer tabel --}}
        <div class="course-table-footer">
            <span>
                Menampilkan
                {{ $courses->firstItem() ?? 0 }}–{{ $courses->lastItem() ?? 0 }}
                dari {{ $courses->total() }} kursus
            </span>

            <div class="course-pagination">
                {{ $courses->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

</div>
@endsection
