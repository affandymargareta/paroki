<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminGemaController;
use App\Http\Controllers\Admin\AdminIntensiMisaController;
use App\Http\Controllers\Admin\AdminPrasaranaController;
use App\Http\Controllers\Admin\AdminRuangRapatController;
use App\Http\Controllers\Admin\AdminJadwalController;

use App\Http\Controllers\User\GemaController;
use App\Http\Controllers\User\IntensiMisaController;
use App\Http\Controllers\User\PrasaranaController;
use App\Http\Controllers\User\RuangRapatController;
use App\Http\Controllers\User\JadwalController;
use App\Http\Controllers\FrontEnd\HomeController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/rapat', [HomeController::class, 'Rapat'])->name('rapat');
Route::post('/rapat/store', [HomeController::class, 'rapatstore'])->name('rapat.store');

Route::get('/intensi', [HomeController::class, 'Intensi'])->name('intensi');
Route::post('/intensi/store', [HomeController::class, 'intensistore'])->name('intensi.store');

Route::get('/prasarana', [HomeController::class, 'Prasarana'])->name('prasarana');
Route::post('/prasarana/store', [HomeController::class, 'prasaranastore'])->name('prasarana.store');

Route::get('/gema', [HomeController::class, 'Gema'])->name('gema');
Route::post('/gema/store', [HomeController::class, 'gemastore'])->name('gema.store');

Route::get('/jadwal', [HomeController::class, 'Jadwal'])->name('jadwal');
Route::post('/jadwal/store', [HomeController::class, 'jadwalstore'])->name('jadwal.store');


// =============================================
// 📌 Admin Routes (Authenticated Admin Only)
// =============================================

Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::resource('egema', AdminGemaController::class);
    Route::resource('intensi', AdminIntensiMisaController::class);
    Route::resource('prasarana', AdminPrasaranaController::class);
    Route::resource('rapat', AdminRuangRapatController::class);
    Route::resource('jadwal', AdminJadwalController::class);
});

// =============================================
// 👤 User Routes (Authenticated Regular Users)
// =============================================

Route::prefix('user')->name('user.')->middleware('auth')->group(function () {
    Route::resource('egema', GemaController::class);
    Route::resource('intensi', IntensiMisaController::class);
    Route::resource('prasarana', PrasaranaController::class);
    Route::resource('rapat', RuangRapatController::class);
    Route::resource('jadwal', JadwalController::class);
});

require __DIR__.'/auth.php';
