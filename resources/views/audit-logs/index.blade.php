@extends('layouts.app')

@section('content')

<div class="audit-container">

    <div class="audit-header">
        <div>
            <h1>Audit Log Aktivitas</h1>
            <p>Riwayat aktivitas Admin dan Operator dalam sistem KursusKu.</p>
        </div>
        <div class="audit-icon">📋</div>
    </div>

    {{-- STATISTIK --}}
    <div class="audit-stats">

        <div class="audit-card">
            <span>Total Aktivitas</span>
            <h2>{{ number_format($totalLogs) }}</h2>
            <small>Seluruh aktivitas sistem</small>
        </div>

        <div class="audit-card">
            <span>CREATE</span>
            <h2>{{ number_format($totalCreate) }}</h2>
            <small>Penambahan data</small>
        </div>

        <div class="audit-card">
            <span>UPDATE</span>
            <h2>{{ number_format($totalUpdate) }}</h2>
            <small>Perubahan data</small>
        </div>

        <div class="audit-card">
            <span>DELETE</span>
            <h2>{{ number_format($totalDelete) }}</h2>
            <small>Penghapusan data</small>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="audit-filter">

        <form action="{{ route('audit-logs.index') }}" method="GET">

            <div class="filter-group">
                <label>Pencarian</label>
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari nama, deskripsi, ID, atau IP..."
                >
            </div>

            <div class="filter-group">
                <label>Modul</label>
                <select name="module">
                    <option value="">Semua Modul</option>
                    <option value="Course" @selected($module === 'Course')>
                        Course
                    </option>
                    <option value="Participant" @selected($module === 'Participant')>
                        Participant
                    </option>
                    <option value="Enrollment" @selected($module === 'Enrollment')>
                        Enrollment
                    </option>
                </select>
            </div>

            <div class="filter-group">
                <label>Aktivitas</label>
                <select name="action">
                    <option value="">Semua Aktivitas</option>
                    <option value="CREATE" @selected($action === 'CREATE')>
                        CREATE
                    </option>
                    <option value="UPDATE" @selected($action === 'UPDATE')>
                        UPDATE
                    </option>
                    <option value="DELETE" @selected($action === 'DELETE')>
                        DELETE
                    </option>
                </select>
            </div>

            <div class="filter-buttons">
                <button type="submit" class="btn-filter">
                    Terapkan Filter
                </button>

                <a href="{{ route('audit-logs.index') }}" class="btn-reset">
                    Reset
                </a>
            </div>

        </form>

    </div>

    {{-- TABEL AUDIT LOG --}}
    <div class="audit-table-card">

        <div class="table-heading">
            <div>
                <h3>Riwayat Aktivitas</h3>
                <p>Catatan aktivitas yang dilakukan dalam aplikasi.</p>
            </div>

            <span class="total-badge">
                {{ $logs->total() }} Data
            </span>
        </div>

        <div class="table-responsive">

            <table class="audit-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>Modul</th>
                        <th>Record ID</th>
                        <th>Deskripsi</th>
                        <th>Waktu</th>
                        <th>IP Address</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($logs as $index => $log)

                        <tr>
                            <td>
                                {{ $logs->firstItem() + $index }}
                            </td>

                            <td class="user-name">
                                {{ $log->user_name }}
                            </td>

                            <td>
                                <span class="role-badge">
                                    {{ ucfirst($log->role ?? '-') }}
                                </span>
                            </td>

                            <td>
                                <span class="action-badge action-{{ strtolower($log->action) }}">
                                    {{ $log->action }}
                                </span>
                            </td>

                            <td>
                                <span class="module-badge">
                                    {{ $log->module }}
                                </span>
                            </td>

                            <td>
                                #{{ $log->record_id ?? '-' }}
                            </td>

                            <td class="description">
                                {{ $log->description ?? '-' }}
                            </td>

                            <td class="time-column">
                                {{ $log->activity_time
                                    ? $log->activity_time->format('d/m/Y H:i:s')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $log->ip_address ?? '-' }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="empty-data">
                                <div>📭</div>
                                <strong>Belum ada aktivitas</strong>
                                <p>Data aktivitas akan muncul setelah pengguna melakukan kegiatan.</p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="audit-pagination">
            {{ $logs->links() }}
        </div>

    </div>

</div>

<style>
.audit-container {
    color: #f8fafc;
    padding: 25px;
}

.audit-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
}

.audit-header h1 {
    font-size: 27px;
    font-weight: 700;
    margin-bottom: 7px;
}

.audit-header p,
.table-heading p {
    color: #94a3b8;
    margin: 0;
}

.audit-icon {
    font-size: 35px;
    background: #1e293b;
    padding: 13px 18px;
    border-radius: 14px;
}

.audit-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 25px;
}

.audit-card {
    background: #111827;
    border: 1px solid #263247;
    border-radius: 14px;
    padding: 22px;
}

.audit-card span {
    color: #94a3b8;
    font-size: 13px;
}

.audit-card h2 {
    font-size: 28px;
    margin: 10px 0 5px;
    color: #fff;
}

.audit-card small {
    color: #94a3b8;
}

.audit-filter,
.audit-table-card {
    background: #111827;
    border: 1px solid #263247;
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 22px;
}

.audit-filter form {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr auto;
    gap: 15px;
    align-items: end;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.filter-group label {
    font-size: 13px;
    color: #cbd5e1;
}

.filter-group input,
.filter-group select {
    width: 100%;
    padding: 11px 13px;
    background: #080b18;
    color: #fff;
    border: 1px solid #374151;
    border-radius: 8px;
    outline: none;
}

.filter-group input:focus,
.filter-group select:focus {
    border-color: #6366f1;
}

.filter-buttons {
    display: flex;
    gap: 8px;
}

.btn-filter,
.btn-reset {
    padding: 11px 15px;
    border: none;
    border-radius: 8px;
    color: white;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
    white-space: nowrap;
}

.btn-filter {
    background: linear-gradient(135deg, #673ab7, #2962ff);
}

.btn-reset {
    background: #374151;
}

.table-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.table-heading h3 {
    margin: 0 0 6px;
    font-size: 18px;
}

.total-badge {
    background: #25204b;
    color: #c4b5fd;
    padding: 7px 13px;
    border-radius: 20px;
    font-size: 12px;
}

.table-responsive {
    width: 100%;
    overflow-x: auto;
}

.audit-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1100px;
}

.audit-table th {
    background: #080b18;
    color: #a5b4fc;
    text-align: left;
    padding: 14px 12px;
    font-size: 12px;
    white-space: nowrap;
}

.audit-table td {
    padding: 14px 12px;
    border-bottom: 1px solid #263247;
    color: #d1d5db;
    font-size: 12px;
}

.audit-table tbody tr:hover {
    background: #182235;
}

.user-name {
    color: #fff !important;
    font-weight: 600;
}

.role-badge,
.module-badge,
.action-badge {
    display: inline-block;
    padding: 5px 9px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
}

.role-badge {
    background: #25204b;
    color: #c4b5fd;
}

.module-badge {
    background: #172c48;
    color: #93c5fd;
}

.action-create {
    background: #123b32;
    color: #6ee7b7;
}

.action-update {
    background: #3b2e16;
    color: #fcd34d;
}

.action-delete {
    background: #451e29;
    color: #fda4af;
}

.description {
    min-width: 180px;
    max-width: 260px;
}

.time-column {
    white-space: nowrap;
}

.empty-data {
    text-align: center !important;
    padding: 45px !important;
}

.empty-data div {
    font-size: 30px;
    margin-bottom: 10px;
}

.empty-data strong {
    color: #fff;
}

.empty-data p {
    color: #94a3b8;
    margin-top: 6px;
}

.audit-pagination {
    margin-top: 20px;
}

.audit-pagination nav div p,
.audit-pagination nav span,
.audit-pagination nav a {
    color: #cbd5e1 !important;
}

@media (max-width: 1000px) {
    .audit-stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .audit-filter form {
        grid-template-columns: 1fr 1fr;
    }
}

@media (max-width: 600px) {
    .audit-container {
        padding: 12px;
    }

    .audit-stats {
        grid-template-columns: 1fr;
    }

    .audit-filter form {
        grid-template-columns: 1fr;
    }

    .audit-header h1 {
        font-size: 22px;
    }
}
</style>

@endsection
