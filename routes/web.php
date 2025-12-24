<?php

use App\Http\Controllers\Admin\LoginActivityController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\FacilityScanController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);

    // Forgot Password
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');

    // Reset Password
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Facilities - Admin only (harus didefinisikan sebelum route dengan parameter)
    Route::middleware('admin')->group(function () {
        Route::get('facilities/create', [FacilityController::class, 'create'])->name('facilities.create');
        Route::post('facilities', [FacilityController::class, 'store'])->name('facilities.store');
        Route::post('facilities/generate-barcode', [FacilityController::class, 'generateBarcode'])->name('facilities.generate-barcode');
        Route::get('facilities/{facility}/edit', [FacilityController::class, 'edit'])->name('facilities.edit');
        Route::put('facilities/{facility}', [FacilityController::class, 'update'])->name('facilities.update');
        Route::delete('facilities/{facility}', [FacilityController::class, 'destroy'])->name('facilities.destroy');

        // Categories
        Route::resource('categories', CategoryController::class);

        // Locations
        Route::resource('locations', LocationController::class);

        // Users
        Route::resource('users', UserController::class)->except(['show']);

        // Login Activities
        Route::get('login-activities', [LoginActivityController::class, 'index'])->name('login-activities.index');
    });

    // Facilities - All users
    Route::get('facilities', [FacilityController::class, 'index'])->name('facilities.index');
    Route::get('facilities/scanner', [FacilityScanController::class, 'index'])->name('facilities.scanner');
    Route::get('facilities/scan/{code}', [FacilityScanController::class, 'scan'])->name('facilities.scan');
    Route::get('facilities/labels/bulk', [FacilityController::class, 'printBulkLabels'])->name('facilities.bulk-labels');
    Route::get('facilities/{facility}', [FacilityController::class, 'show'])->name('facilities.show');
    Route::patch('facilities/{facility}/condition', [FacilityController::class, 'updateCondition'])->name('facilities.update-condition');
    Route::get('facilities/{facility}/label', [FacilityController::class, 'printLabel'])->name('facilities.label');
});
