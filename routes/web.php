<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\SchoolController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\SemesterController;
use App\Http\Controllers\Admin\TeacherController;

use App\Http\Controllers\Guru\GuruDashboardController;
use App\Http\Controllers\Guru\StudentController;
use App\Http\Controllers\Guru\FormativeController;
use App\Http\Controllers\Guru\SummativeController;
use App\Http\Controllers\Guru\RekapNilaiController;
use App\Http\Controllers\Guru\LearningObjectiveController;
use App\Http\Controllers\Guru\RaporController;

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;


Route::get('/', function() {
    if(Auth::check()) {
        return Auth::user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('guru.dashboard');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('schools', SchoolController::class)->except(['destroy']);
        Route::resource('classes', SchoolClassController::class)->parameters(['classes' => 'schoolClass']);
        Route::resource('subjects', SubjectController::class);
        Route::resource('semesters', SemesterController::class);
        Route::resource('teachers', TeacherController::class);
    });

Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {

        Route::get('/dashboard', [GuruDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('learning-objectives', LearningObjectiveController::class);

        Route::resource('students', StudentController::class);
        Route::post('students/import', [StudentController::class, 'import'])->name('students.import');

        Route::get('formatif', [FormativeController::class, 'index'])->name('formatif.index');
        Route::get('formatif/{subject}', [FormativeController::class, 'students'])->name('formatif.students');
        Route::post('formatif/store', [FormativeController::class, 'store'])->name('formatif.store');

        Route::get('sumatif', [SummativeController::class, 'index'])->name('sumatif.index');
        Route::get('sumatif/{subject}', [SummativeController::class, 'students'])->name('sumatif.students');
        Route::post('sumatif/store', [SummativeController::class, 'store'])->name('sumatif.store');

        Route::get('rekap-nilai', [RekapNilaiController::class, 'index'])->name('rekap.index');
        Route::get('rekap-nilai/{subject}', [RekapNilaiController::class, 'show'])->name('rekap.show');

        Route::get('rapor', [RaporController::class, 'index'])->name('rapor.index');
        Route::get('rapor/{student}', [RaporController::class, 'show'])->name('rapor.show');
    });

