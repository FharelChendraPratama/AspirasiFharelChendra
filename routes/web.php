<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\admin\SiswaController;
use App\Http\Controllers\Siswa\InputAspirasiController;
/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('siswa', SiswaController::class);
    Route::resource('users', \App\Http\Controllers\admin\UserController::class);
    Route::resource('kategori', \App\Http\Controllers\admin\KategoriController::class);

    // Route untuk aspirasi status
    Route::get('/aspirasi-status', [\App\Http\Controllers\admin\AspirasiStatusController::class, 'index'])->name('aspirasi-status.index');
    Route::put('/aspirasi-status/{aspirasi}', [\App\Http\Controllers\admin\AspirasiStatusController::class, 'update'])->name('aspirasi-status.update');
    // Di routes/web.php atau admin routes
Route::get('/aspirasi-status/{id}/detail', [\App\Http\Controllers\admin\AspirasiStatusController::class, 'show'])->name('admin.aspirasi-status.show');
});
/*
|--------------------------------------------------------------------------
| SISWA
|--------------------------------------------------------------------------
*/
Route::middleware('siswa')->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'siswa'])->name('dashboard');
    Route::resource('input-aspirasi', \App\Http\Controllers\siswa\InputAspirasiController::class);
    Route::resource('aspirasi', \App\Http\Controllers\siswa\AspirasiController::class);
});


