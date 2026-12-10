<?php

use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// ===== Website publik =====
Route::get('/', [ServiceController::class, 'home'])->name('home');
Route::view('/tentang', 'about')->name('about');
Route::get('/layanan', [ServiceController::class, 'index'])->name('services');
Route::view('/kontak', 'contact')->name('contact');

// ===== Autentikasi manual =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== Halaman admin (dilindungi middleware auth) =====
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('articles', ArticleController::class)->except('show');
    Route::resource('services', AdminServiceController::class)->except('show');
    Route::resource('galleries', GalleryController::class)->except('show');

    Route::get('profile', [CompanyProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [CompanyProfileController::class, 'update'])->name('profile.update');

    Route::get('reports/services', [ReportController::class, 'services'])->name('reports.services');
    Route::get('reports/services/pdf', [ReportController::class, 'servicesPdf'])->name('reports.services.pdf');
});
