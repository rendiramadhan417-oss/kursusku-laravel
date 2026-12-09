<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

use App\Models\Participant;
use App\Models\Course;
use App\Models\Enrollment;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\AuditLogController;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
})->name('home');


/*
|--------------------------------------------------------------------------
| PENDAFTARAN KURSUS PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/daftar-kursus', [
    PublicRegistrationController::class,
    'create'
])->name('public-registration.create');

Route::post('/daftar-kursus', [
    PublicRegistrationController::class,
    'store'
])->name('public-registration.store');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login'
    ])->name('login.process');

    Route::get('/forgot-password', [
        PasswordResetController::class,
        'showForgotForm'
    ])->name('password.request');

    Route::post('/forgot-password', [
        PasswordResetController::class,
        'sendResetLink'
    ])->name('password.email');

    Route::get('/reset-password/{token}', [
        PasswordResetController::class,
        'showResetForm'
    ])->name('password.reset');

    Route::post('/reset-password', [
        PasswordResetController::class,
        'resetPassword'
    ])->name('password.update');

});


/*
|--------------------------------------------------------------------------
| ROUTE YANG MEMERLUKAN LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [
        AuthController::class,
        'logout'
    ])->name('logout');


    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [
        ProfileController::class,
        'index'
    ])->name('profile.index');

    Route::put('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::put('/profile/password', [
        ProfileController::class,
        'changePassword'
    ])->name('profile.password');


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN DAN OPERATOR + ANALYTICS
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,operator')->group(function () {

        Route::get('/dashboard', function () {

            // KPI UTAMA
            $totalCourses = Course::count();

            $totalParticipants = Participant::count();

            $totalEnrollments = Enrollment::count();

            $openCourses = Course::where('status', 'open')->count();


            // KPI TAMBAHAN 1: ENROLLMENT BULAN INI
            $enrollmentsThisMonth = Enrollment::whereMonth(
                'created_at',
                now()->month
            )->whereYear(
                'created_at',
                now()->year
            )->count();


            // KPI TAMBAHAN 2: TOTAL SISA KUOTA KURSUS
            $coursesWithEnrollments = Course::withCount('enrollments')
                ->get(['id', 'quota']);

            $remainingQuota = $coursesWithEnrollments->sum(function ($course) {
                return max(0, (int) $course->quota - (int) $course->enrollments_count);
            });


            // KPI TAMBAHAN 3: RATA-RATA ENROLLMENT PER KURSUS
            $averageEnrollmentsPerCourse = round(
                $totalEnrollments / max($totalCourses, 1),
                1
            );


            // ENROLLMENT TERBARU
            $latestEnrollments = Enrollment::with([
                'participant',
                'course'
            ])
                ->latest()
                ->take(5)
                ->get();


            // GRAFIK 1: ENROLLMENT PER COURSE
            $courseAnalytics = Course::withCount('enrollments')
                ->orderBy('name')
                ->get();

            $enrollmentPerCourseLabels = $courseAnalytics
                ->pluck('name')
                ->values();

            $enrollmentPerCourseData = $courseAnalytics
                ->pluck('enrollments_count')
                ->values();


            // GRAFIK 2: ENROLLMENT TREND 6 BULAN TERAKHIR
            $trendStart = now()->subMonths(5)->startOfMonth();

            $enrollmentsForTrend = Enrollment::where(
                'created_at',
                '>=',
                $trendStart
            )->get(['created_at']);

            $trendGrouped = $enrollmentsForTrend->groupBy(function ($enrollment) {
                return $enrollment->created_at->format('Y-m');
            });

            $enrollmentTrendLabels = [];
            $enrollmentTrendData = [];

            for ($i = 5; $i >= 0; $i--) {

                $month = now()->startOfMonth()->subMonths($i);

                $monthKey = $month->format('Y-m');

                $enrollmentTrendLabels[] = $month->translatedFormat('M Y');

                $enrollmentTrendData[] = $trendGrouped
                    ->get($monthKey, collect())
                    ->count();
            }


            return view('dashboard.index', compact(
                'totalCourses',
                'totalParticipants',
                'totalEnrollments',
                'openCourses',
                'latestEnrollments',
                'enrollmentsThisMonth',
                'remainingQuota',
                'averageEnrollmentsPerCourse',
                'enrollmentPerCourseLabels',
                'enrollmentPerCourseData',
                'enrollmentTrendLabels',
                'enrollmentTrendData'
            ));

        })->name('dashboard');

    });


    /*
    |--------------------------------------------------------------------------
    | AUDIT LOG - KHUSUS ADMIN
    |--------------------------------------------------------------------------
    */

    Route::get('/audit-logs', [
        AuditLogController::class,
        'index'
    ])
        ->middleware('role:admin')
        ->name('audit-logs.index');


    /*
    |--------------------------------------------------------------------------
    | ROUTE ADMIN DAN OPERATOR
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,operator')->group(function () {

        // PENDAFTARAN KURSUS
        Route::get('/pendaftaran', [
            EnrollmentController::class,
            'create'
        ])->name('pendaftaran.create');

        Route::post('/pendaftaran', [
            EnrollmentController::class,
            'store'
        ])->name('pendaftaran.store');

        Route::post('/pendaftaran/preview', [
            EnrollmentController::class,
            'preview'
        ])->name('enrollments.preview');


        // CEK KETERSEDIAAN KURSUS
        Route::get('/courses/{course}/availability', function (Course $course) {

            $jumlahPeserta = $course->enrollments()->count();

            $sisaKuota = max(0, $course->quota - $jumlahPeserta);

            return response()->json([
                'course' => $course->name,
                'quota' => $course->quota,
                'jumlah_peserta' => $jumlahPeserta,
                'sisa_kuota' => $sisaKuota,
                'tersedia' => $sisaKuota > 0,
            ]);

        })->name('courses.availability');


        // EXPORT COURSE CSV DAN PDF
        Route::get('/courses/export/csv', [
            CourseController::class,
            'exportCsv'
        ])->name('courses.export.csv');

        Route::get('/courses/export/pdf', [
            CourseController::class,
            'exportPdf'
        ])->name('courses.export.pdf');


        // DATA COURSE
        Route::resource('courses', CourseController::class)
            ->except(['destroy']);


        // EXPORT PARTICIPANT CSV DAN PDF
        Route::get('/participants/export/csv', [
            ParticipantController::class,
            'exportCsv'
        ])->name('participants.export.csv');

        Route::get('/participants/export/pdf', [
            ParticipantController::class,
            'exportPdf'
        ])->name('participants.export.pdf');


        // DATA PARTICIPANT
        Route::resource('participants', ParticipantController::class)
            ->except(['destroy']);


        // EXPORT ENROLLMENT CSV DAN PDF
        Route::get('/enrollments/export/csv', [
            EnrollmentController::class,
            'exportCsv'
        ])->name('enrollments.export.csv');

        Route::get('/enrollments/export/pdf', [
            EnrollmentController::class,
            'exportPdf'
        ])->name('enrollments.export.pdf');


        // DATA ENROLLMENT
        Route::resource('enrollments', EnrollmentController::class)
            ->except(['destroy']);

    });


    /*
    |--------------------------------------------------------------------------
    | HAPUS DATA KHUSUS ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::delete('/courses/{course}', [
            CourseController::class,
            'destroy'
        ])->name('courses.destroy');

        Route::delete('/participants/{participant}', [
            ParticipantController::class,
            'destroy'
        ])->name('participants.destroy');

        Route::delete('/enrollments/{enrollment}', [
            EnrollmentController::class,
            'destroy'
        ])->name('enrollments.destroy');

    });

});
