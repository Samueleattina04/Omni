<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\RegistrationRequestController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Rotte pubbliche (login/registrazione)
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => redirect()->route('login.show'));

Route::get('/register', [RegisterController::class, 'show'])->name('register.show');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [LoginController::class, 'show'])->name('login.show');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.perform');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Rotte protette (solo utenti autenticati e approvati)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'approved'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| Rotte admin (solo admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'approved', 'admin'])->group(function () {
    Route::get('/admin/requests', [RegistrationRequestController::class, 'index'])->name('admin.requests.index');
    Route::post('/admin/requests/{user}/approve', [RegistrationRequestController::class, 'approve'])->name('admin.requests.approve');
    Route::post('/admin/requests/{user}/reject',  [RegistrationRequestController::class, 'reject'])->name('admin.requests.reject');
});
