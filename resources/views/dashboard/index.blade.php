@extends('layouts.app')

@section('content')

<div class="dashboard-page">

    {{-- HEADER --}}
    <div class="dashboard-header">
        <div>
            <h1>Dashboard KursusKu</h1>
            <p>Selamat datang di sistem manajemen kursus.</p>
        </div>

        <div class="dashboard-date">
            {{ now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    {{-- WELCOME --}}
    <div class="dashboard-welcome">
        <div>
            <h2>Halo, {{ auth()->user()->name }}!</h2>
            <p>
                Selamat datang kembali. Berikut ringkasan informasi
                sistem KursusKu saat ini.
            </p>
        </div>

        <div class="dashboard-role">
            {{ ucfirst(auth()->user()->role) }}
        </div>
    </div>

    {{-- KPI UTAMA --}}
    <div class="dashboard-stats">

        <div class="dashboard-card">
            <div class="dashboard-icon purple">📚</div>
            <div>
                <p>Total Kursus</p>
                <h2>{{ $totalCourses }}</h2>
                <span>Seluruh kursus terdaftar</span>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-icon blue">👥</div>
            <div>
                <p>Total Peserta</p>
                <h2>{{ $totalParticipants }}</h2>
                <span>Peserta terdaftar</span>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-icon pink">📝</div>
            <div>
                <p>Total Enrollment</p>
                <h2>{{ $totalEnrollments }}</h2>
                <span>Jumlah pendaftaran kursus</span>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="dashboard-icon green">🟢</div>
            <div>
                <p>Kursus Dibuka</p>
                <h2>{{ $openCourses }}</h2>
                <span>Kursus dengan status open</span>
            </div>
        </div>

    </div>

    {{-- KPI TAMBAHAN --}}
    <div class="dashboard-extra-stats">

        <div class="dashboard-extra-card">
            <div class="extra-card-top">
                <div class="dashboard-icon orange">📅</div>
                <span class="extra-label">Bulan Ini</span>
            </div>
            <p>Pendaftaran Bulan Ini</p>
            <h2>{{ $enrollmentsThisMonth }}</h2>
            <span>Jumlah enrollment bulan berjalan</span>
        </div>

        <div class="dashboard-extra-card">
            <div class="extra-card-top">
                <div class="dashboard-icon cyan">🎯</div>
                <span class="extra-label">Kapasitas</span>
            </div>
            <p>Total Sisa Kuota</p>
            <h2>{{ $remainingQuota }}</h2>
            <span>Kuota kursus yang masih tersedia</span>
        </div>

        <div class="dashboard-extra-card">
            <div class="extra-card-top">
                <div class="dashboard-icon violet">📊</div>
                <span class="extra-label">Rata-rata</span>
            </div>
            <p>Rata-rata Enrollment</p>
            <h2>{{ $averageEnrollmentsPerCourse }}</h2>
            <span>Pendaftaran per kursus</span>
        </div>

    </div>

    {{-- ANALYTICS CHART --}}
    <div class="dashboard-analytics">

        <div class="analytics-header">
            <div>
                <h2>Advanced Analytics</h2>
                <p>Visualisasi data pendaftaran kursus berdasarkan database.</p>
            </div>
            <div class="analytics-indicator">
                <span></span> Data Database
            </div>
        </div>

        <div class="analytics-grid">

            {{-- GRAFIK ENROLLMENT PER COURSE --}}
            <div class="analytics-card">
                <div class="analytics-card-header">
                    <div>
                        <h3>Enrollment per Course</h3>
                        <p>Jumlah pendaftaran pada setiap kursus.</p>
                    </div>
                    <span class="chart-icon">📚</span>
                </div>

                <div class="chart-container">
                    <canvas id="enrollmentPerCourseChart"></canvas>
                </div>
            </div>

            {{-- GRAFIK ENROLLMENT TREND --}}
            <div class="analytics-card">
                <div class="analytics-card-header">
                    <div>
                        <h3>Enrollment Trend</h3>
                        <p>Perkembangan pendaftaran enam bulan terakhir.</p>
                    </div>
                    <span class="chart-icon">📈</span>
                </div>

                <div class="chart-container">
                    <canvas id="enrollmentTrendChart"></canvas>
                </div>
            </div>

        </div>
    </div>

    {{-- ENROLLMENT TERBARU --}}
    <div class="dashboard-content">

        <div class="dashboard-section-header">
            <div>
                <h2>Enrollment Terbaru</h2>
                <p>Lima data pendaftaran kursus terbaru.</p>
            </div>

            <a href="{{ route('enrollments.index') }}" class="dashboard-link">
                Lihat Semua →
            </a>
        </div>

        <div class="dashboard-table-wrapper">
            <table class="dashboard-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>Nama Kursus</th>
                        <th>Status</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($latestEnrollments as $enrollment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $enrollment->participant->name ?? '-' }}
                            </td>

                            <td>
                                {{ $enrollment->participant->email ?? '-' }}
                            </td>

                            <td>
                                {{ $enrollment->course->name ?? '-' }}
                            </td>

                            <td>
                                <span class="dashboard-status">
                                    {{ ucfirst($enrollment->status) }}
                                </span>
                            </td>

                            <td>
                                {{ $enrollment->created_at
                                    ? $enrollment->created_at->format('d/m/Y')
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="dashboard-empty">
                                Belum ada data enrollment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- AKSES CEPAT --}}
    <div class="dashboard-shortcuts">
        <h2>Akses Cepat</h2>

        <div class="dashboard-shortcut-list">
            <a href="{{ route('courses.index') }}">📚 Kelola Kursus</a>
            <a href="{{ route('enrollments.index') }}">📝 Data Enrollment</a>
            <a href="{{ route('pendaftaran.create') }}">➕ Tambah Pendaftaran</a>
            <a href="{{ route('profile.index') }}">👤 Profil Saya</a>
        </div>
    </div>

</div>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const courseLabels = @json($enrollmentPerCourseLabels);
    const courseData = @json($enrollmentPerCourseData);

    const trendLabels = @json($enrollmentTrendLabels);
    const trendData = @json($enrollmentTrendData);

    // GRAFIK 1: ENROLLMENT PER COURSE
    const courseCanvas = document.getElementById('enrollmentPerCourseChart');

    if (courseCanvas && typeof Chart !== 'undefined') {
        new Chart(courseCanvas, {
            type: 'bar',

            data: {
                labels: courseLabels,
                datasets: [{
                    label: 'Jumlah Enrollment',
                    data: courseData,
                    backgroundColor: 'rgba(99, 102, 241, 0.75)',
                    borderColor: '#818cf8',
                    borderWidth: 1,
                    borderRadius: 7,
                    maxBarThickness: 48
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        labels: {
                            color: '#d1d5db'
                        }
                    }
                },

                scales: {
                    x: {
                        ticks: {
                            color: '#9ca3af'
                        },
                        grid: {
                            display: false
                        }
                    },

                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#9ca3af'
                        },
                        grid: {
                            color: 'rgba(156, 163, 175, 0.12)'
                        }
                    }
                }
            }
        });
    }

    // GRAFIK 2: ENROLLMENT TREND
    const trendCanvas = document.getElementById('enrollmentTrendChart');

    if (trendCanvas && typeof Chart !== 'undefined') {
        new Chart(trendCanvas, {
            type: 'line',

            data: {
                labels: trendLabels,
                datasets: [{
                    label: 'Jumlah Pendaftaran',
                    data: trendData,
                    borderColor: '#818cf8',
                    backgroundColor: 'rgba(99, 102, 241, 0.15)',
                    pointBackgroundColor: '#a5b4fc',
                    pointBorderColor: '#818cf8',
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        labels: {
                            color: '#d1d5db'
                        }
                    }
                },

                scales: {
                    x: {
                        ticks: {
                            color: '#9ca3af'
                        },
                        grid: {
                            display: false
                        }
                    },

                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#9ca3af'
                        },
                        grid: {
                            color: 'rgba(156, 163, 175, 0.12)'
                        }
                    }
                }
            }
        });
    }

});
</script>

<style>
.dashboard-page {
    color: #e5e7eb;
    padding: 10px 0 30px;
}

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.dashboard-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #ffffff;
    margin-bottom: 5px;
}

.dashboard-header p,
.dashboard-section-header p {
    color: #9ca3af;
    margin: 0;
}

.dashboard-date {
    background: #1f2937;
    border: 1px solid #374151;
    border-radius: 10px;
    padding: 10px 15px;
    color: #d1d5db;
}

.dashboard-welcome {
    background: linear-gradient(120deg, #673ab7, #2962ff);
    border-radius: 16px;
    padding: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 25px;
}

.dashboard-welcome h2 {
    color: #ffffff;
    font-size: 23px;
    font-weight: 700;
    margin-bottom: 8px;
}

.dashboard-welcome p {
    color: #e0e7ff;
    margin: 0;
}

.dashboard-role {
    background: rgba(255,255,255,.2);
    color: #ffffff;
    border: 1px solid rgba(255,255,255,.35);
    padding: 9px 18px;
    border-radius: 30px;
    font-weight: 600;
}

.dashboard-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 18px;
}

.dashboard-card {
    background: #111827;
    border: 1px solid #293548;
    border-radius: 14px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
    min-width: 0;
}

.dashboard-icon {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 23px;
}

.dashboard-icon.purple { background: #3b286b; }
.dashboard-icon.blue { background: #183b68; }
.dashboard-icon.pink { background: #64264c; }
.dashboard-icon.green { background: #174c3c; }
.dashboard-icon.orange { background: #653b1c; }
.dashboard-icon.cyan { background: #164e63; }
.dashboard-icon.violet { background: #4c3475; }

.dashboard-card p,
.dashboard-extra-card p {
    color: #9ca3af;
    font-size: 14px;
    margin: 0 0 5px;
}

.dashboard-card h2,
.dashboard-extra-card h2 {
    color: #ffffff;
    font-size: 27px;
    font-weight: 700;
    margin: 0 0 5px;
}

.dashboard-card span,
.dashboard-extra-card > span {
    color: #9ca3af;
    font-size: 12px;
}

.dashboard-extra-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 28px;
}

.dashboard-extra-card {
    background: #111827;
    border: 1px solid #293548;
    border-radius: 14px;
    padding: 20px;
    min-width: 0;
}

.extra-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

.extra-label {
    color: #a5b4fc;
    background: #252b50;
    border: 1px solid #3c4275;
    border-radius: 20px;
    padding: 5px 10px;
    font-size: 11px;
}

.dashboard-analytics {
    background: #111827;
    border: 1px solid #293548;
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 25px;
}

.analytics-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 22px;
}

.analytics-header h2 {
    color: #ffffff;
    font-size: 20px;
    font-weight: 700;
    margin: 0 0 6px;
}

.analytics-header p {
    color: #9ca3af;
    margin: 0;
    font-size: 13px;
}

.analytics-indicator {
    color: #6ee7b7;
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
}

.analytics-indicator span {
    width: 8px;
    height: 8px;
    background: #10b981;
    border-radius: 50%;
}

.analytics-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
}

.analytics-card {
    background: #0d1524;
    border: 1px solid #293548;
    border-radius: 12px;
    padding: 18px;
    min-width: 0;
}

.analytics-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 15px;
}

.analytics-card-header h3 {
    color: #ffffff;
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 5px;
}

.analytics-card-header p {
    color: #9ca3af;
    font-size: 12px;
    margin: 0;
}

.chart-icon {
    font-size: 22px;
    background: #252b50;
    border-radius: 9px;
    padding: 8px;
}

.chart-container {
    position: relative;
    width: 100%;
    height: 280px;
}

.dashboard-content,
.dashboard-shortcuts {
    background: #111827;
    border: 1px solid #293548;
    border-radius: 14px;
    padding: 22px;
    margin-bottom: 25px;
}

.dashboard-section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
}

.dashboard-section-header h2,
.dashboard-shortcuts h2 {
    color: #ffffff;
    font-size: 19px;
    font-weight: 700;
    margin: 0 0 6px;
}

.dashboard-link {
    color: #a5b4fc;
    text-decoration: none;
    font-weight: 600;
}

.dashboard-link:hover {
    color: #ffffff;
}

.dashboard-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.dashboard-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;
}

.dashboard-table th {
    background: #1f2937;
    color: #c7d2fe;
    padding: 13px;
    text-align: left;
    font-size: 13px;
    white-space: nowrap;
}

.dashboard-table td {
    color: #e5e7eb;
    border-bottom: 1px solid #293548;
    padding: 14px 13px;
    font-size: 13px;
}

.dashboard-table tbody tr:hover {
    background: #1a2638;
}

.dashboard-status {
    display: inline-block;
    background: #173f35;
    color: #6ee7b7;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
}

.dashboard-empty {
    text-align: center;
    color: #9ca3af !important;
    padding: 25px !important;
}

.dashboard-shortcut-list {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: 18px;
}

.dashboard-shortcut-list a {
    display: inline-block;
    background: #1f2937;
    border: 1px solid #374151;
    color: #e5e7eb;
    text-decoration: none;
    padding: 12px 16px;
    border-radius: 9px;
    transition: .2s;
}

.dashboard-shortcut-list a:hover {
    background: #3730a3;
    color: #ffffff;
    border-color: #6366f1;
}

@media (max-width: 1000px) {
    .dashboard-stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .analytics-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 700px) {
    .dashboard-extra-stats {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .dashboard-header,
    .dashboard-welcome,
    .dashboard-section-header,
    .analytics-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .dashboard-stats {
        grid-template-columns: 1fr;
    }
}
</style>

@endsection
