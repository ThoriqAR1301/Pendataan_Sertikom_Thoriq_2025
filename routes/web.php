<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\TahunAjarController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('auth.login');
})->name('login.form');

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    Route::resources([
        'jurusan'    => JurusanController::class,
        'tahun-ajar' => TahunAjarController::class,
        'kelas'      => KelasController::class,
        'siswa'      => SiswaController::class,
        'users'      => UserController::class,
    ]);

    Route::match(['get','post'], '/siswa/{id}', [SiswaController::class, 'show'])->name('siswa.show');
});

Route::get('/logout', function() { return redirect()->route('dashboard'); })->name('logout');

require __DIR__.'/auth.php';