<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CaseController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourtController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HrController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\SystemController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// الصفحة الافتراضية: تسجيل الدخول أولاً، أو الداشبورد إذا كان هناك دور محدد في الجلسة
Route::get('/', function () {
    return session()->has('user_role')
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// مسارات تسجيل الدخول والخروج
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// مسارات النظام المحمية باختيار الدور
Route::middleware('role.selected')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('contacts')->name('contacts.')->group(function () {
        Route::get('/', [ContactController::class, 'index'])->name('index');
        Route::post('/', [ContactController::class, 'storeContact'])->name('store');
        Route::post('/promotions', [ContactController::class, 'storePromotion'])->name('promotions.store');
        Route::post('/meetings', [ContactController::class, 'storeMeeting'])->name('meetings.store');
    });

    Route::prefix('clients')->name('clients.')->group(function () {
        Route::get('/', [ClientController::class, 'index'])->name('index');
        Route::post('/', [ClientController::class, 'store'])->name('store');
    });

    Route::prefix('cases')->name('cases.')->group(function () {
        Route::get('/', [CaseController::class, 'index'])->name('index');
        Route::post('/', [CaseController::class, 'store'])->name('store');
    });

    Route::prefix('courts')->name('courts.')->group(function () {
        Route::get('/', [CourtController::class, 'index'])->name('index');
        Route::post('/', [CourtController::class, 'store'])->name('store');
    });

    Route::prefix('tasks')->name('tasks.')->group(function () {
        Route::get('/', [TaskController::class, 'index'])->name('index');
        Route::post('/', [TaskController::class, 'store'])->name('store');
    });

    Route::prefix('hr')->name('hr.')->group(function () {
        Route::get('/', [HrController::class, 'index'])->name('index');
        Route::post('/', [HrController::class, 'store'])->name('store');
    });

    Route::prefix('leaves')->name('leaves.')->group(function () {
        Route::get('/', [LeaveController::class, 'index'])->name('index');
        Route::post('/', [LeaveController::class, 'store'])->name('store');
        Route::post('/request', [LeaveController::class, 'requestLeave'])->name('request');
    });

    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('index');
        Route::post('/', [PermissionController::class, 'store'])->name('store');
    });

    Route::prefix('consultations')->name('consultations.')->group(function () {
        Route::get('/', [ConsultationController::class, 'index'])->name('index');
        Route::post('/', [ConsultationController::class, 'store'])->name('store');
    });

    Route::prefix('system')->name('system.')->group(function () {
        Route::get('/', [SystemController::class, 'index'])->name('index');
        Route::post('/', [SystemController::class, 'update'])->name('update');
    });
});