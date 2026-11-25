<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;

// ==========================================
// BERANDA
// ==========================================

Route::get('/', function () {
    return view('home');
})->name('home');


// ==========================================
// LOGIN
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');


    // ======================================
    // LUPA PASSWORD DAN RESET PASSWORD
    // ======================================

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgotForm'])
        ->name('password.request');

    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])
        ->name('password.email');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])
        ->name('password.reset');

    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])
        ->name('password.update');

});


// ==========================================
// LOGOUT
// ==========================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// HALAMAN SETELAH LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // ======================================
    // PROFIL PENGGUNA
    // ======================================

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::put('/profile/password', [ProfileController::class, 'changePassword'])
        ->name('profile.password');


    // ======================================
    // PENDAFTARAN LAMA
    // ======================================

    Route::get('/pendaftaran', function () {

        $courses = [
            1 => ['name' => 'Web Dasar'],
            2 => ['name' => 'PHP Dasar'],
            3 => ['name' => 'Laravel Dasar'],
        ];

        return view('enrollments.create', compact('courses'));

    })->name('pendaftaran.create');


    Route::post('/pendaftaran/preview', function (Request $request) {

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email'],
            'course_id' => ['required', 'integer'],
        ]);

        return back()
            ->with('success', 'Form berhasil divalidasi.')
            ->withInput();

    })->name('enrollments.preview');


    // ======================================
    // COURSE
    // ======================================

    Route::get('/courses/{course}/availability', function (int $course) {

        $availability = [
            1 => ['course' => 'Web Dasar', 'remaining' => 12],
            2 => ['course' => 'PHP Dasar', 'remaining' => 8],
            3 => ['course' => 'Laravel Dasar', 'remaining' => 4],
        ];

        abort_unless(isset($availability[$course]), 404);

        return response()->json($availability[$course]);

    })->name('courses.availability');

    Route::resource('courses', CourseController::class);


    // ======================================
    // ENROLLMENT
    // ======================================

    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store']);


    // ======================================
    // PARTICIPANT
    // ======================================

    // Route Participant ditambahkan setelah
    // ParticipantController tersedia.

});

