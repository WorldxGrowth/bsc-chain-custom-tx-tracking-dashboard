<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Page
Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Protected Dashboard Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

use App\Http\Controllers\WalletController;

Route::middleware('auth')->group(function () {
    Route::get('/wallets', [WalletController::class, 'index'])->name('wallets');
});

use App\Http\Controllers\SettingsController;

Route::middleware('auth')->group(function () {
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings/alert-emails', [SettingsController::class, 'storeEmail'])->name('settings.alert.email.store');
    Route::post('/settings/alert-emails/{id}/toggle', [SettingsController::class, 'toggleEmail'])->name('settings.alert.email.toggle');
    Route::delete('/settings/alert-emails/{id}', [SettingsController::class, 'deleteEmail'])->name('settings.alert.email.delete');
});


use App\Http\Controllers\ActivityController;

Route::middleware('auth')->group(function () {
    Route::get('/activity', [ActivityController::class, 'index'])->name('activity');
    Route::get('/activity/export', [ActivityController::class, 'export'])->name('activity.export');
});


use App\Http\Controllers\SpinnerController;

Route::middleware('auth')->group(function () {
    Route::get('/spinner', [SpinnerController::class, 'index'])->name('spinner');
    Route::post('/spinner/play', [SpinnerController::class, 'play'])->name('spinner.play');
});

