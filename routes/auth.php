<?php

use Illuminate\Support\Facades\Route;

// User Controllers
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\VerifyEmailController;

// Admin Controllers
use App\Http\Controllers\Auth\AdminAuthenticatedSessionController;
use App\Http\Controllers\Auth\AdminRegisteredUserController;
use App\Http\Controllers\Auth\AdminPasswordResetLinkController;
use App\Http\Controllers\Auth\AdminPasswordResetController;
use App\Http\Controllers\Auth\AdminNewPasswordController;
use App\Http\Controllers\Auth\AdminEmailVerificationNotificationController;
use App\Http\Controllers\Auth\AdminEmailVerificationPromptController;
use App\Http\Controllers\Auth\AdminVerifyEmailController;
use App\Http\Controllers\Auth\AdminConfirmablePasswordController;

// Resource Controllers
use App\Http\Controllers\Auth\PenggunaController;


/*
|--------------------------------------------------------------------------
| Auth Routes - User
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('user/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('user/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});


/*
|--------------------------------------------------------------------------
| Auth Routes - Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('guest:admin')->group(function () {
    Route::get('login', [AdminAuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AdminAuthenticatedSessionController::class, 'store']);

    Route::get('register', [AdminRegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [AdminRegisteredUserController::class, 'store']);

    Route::get('forgot-password', [AdminPasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [AdminPasswordResetLinkController::class, 'store'])->name('password.email');

    Route::get('reset-password/{token}', [AdminNewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [AdminNewPasswordController::class, 'store'])->name('password.store');
});

Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('dashboards', function () {
        return view('admin.dashboard');
    })->name('dashboards');   // <--- ini penting

    // Sidebar menu
    Route::get('pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::resource('pengguna', PenggunaController::class)->except(['index']);

    Route::post('logout', [AdminAuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Email Verification
    Route::get('verify-email', [AdminEmailVerificationPromptController::class, '__invoke'])->name('verification.notice');
    Route::get('verify-email/{id}/{hash}', [AdminVerifyEmailController::class, '__invoke'])
        ->middleware(['signed'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [AdminEmailVerificationNotificationController::class, 'store'])->name('verification.send');

    // Confirm Password
    Route::get('confirm-password', [AdminConfirmablePasswordController::class, 'show'])->name('password.confirm');
    Route::post('confirm-password', [AdminConfirmablePasswordController::class, 'store']);
});


/*
|--------------------------------------------------------------------------
| Role-Based Access Routes (Using Middleware 'jabatan')
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'jabatan:Admin'])->group(function () {
    Route::get('/admin/dashboard', fn() => 'Halo Admin');
});

Route::middleware(['auth', 'jabatan:Manager'])->group(function () {
    Route::get('/manager/dashboard', fn() => 'Halo Manager');
});

Route::middleware(['auth', 'jabatan:Staff,Manager'])->group(function () {
    Route::get('/staff/dashboard', fn() => 'Halo Staff/Manager');
});
