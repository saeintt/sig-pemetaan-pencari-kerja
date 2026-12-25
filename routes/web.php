<?php

use App\Http\Controllers\PlaceController;
use App\Http\Controllers\ChartController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DistrictController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ============ HALAMAN UNTUK PENGUNJUNG (TANPA LOGIN) ============
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/map', [PlaceController::class, 'index'])->name('map');
Route::get('/grafik', [ChartController::class, 'index'])->name('charts');

// API untuk data (bisa diakses tanpa login)
Route::get('/api/chart-data', [ChartController::class, 'getChartData']);
Route::get('/api/district/{name}', [PlaceController::class, 'getDistrictDetail']);

// ============ API UNTUK BATAS KECAMATAN (DISTRICTS) ============
Route::get('/api/districts', [DistrictController::class, 'index']);
Route::post('/api/districts', [DistrictController::class, 'store']);
Route::put('/api/districts/{id}', [DistrictController::class, 'update']);
Route::delete('/api/districts/{id}', [DistrictController::class, 'destroy']);

// ============ HALAMAN LOGIN ADMIN ============
Route::get('/admin/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/admin/login', function () {
    $credentials = request()->only('email', 'password');
    
    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        
        if ($user->role !== 'admin') {
            Auth::logout();
            return back()->with('error', 'Akses ditolak! Hanya admin yang bisa login.');
        }
        
        request()->session()->regenerate();
        return redirect('/admin/edit');
    }
    
    return back()->with('error', 'Email atau password salah!');
})->name('login.submit');

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/');
})->name('logout');
 Route::get('/export/all', [AdminController::class, 'exportAll'])->name('export.all');
    Route::get('/export/district/{district}', [AdminController::class, 'exportByDistrict'])->name('export.district');
// ============ HALAMAN YANG HANYA BISA DIAKSES ADMIN ============
Route::middleware(['admin.only'])->group(function () {
    Route::get('/admin/edit', [AdminController::class, 'index'])->name('admin.edit');
    Route::post('/admin/update', [AdminController::class, 'update'])->name('admin.update');
    Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.store');
    Route::delete('/admin/destroy/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
    Route::delete('/admin/destroy-district', [AdminController::class, 'destroyDistrict'])->name('admin.destroyDistrict');
    

});