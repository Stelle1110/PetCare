<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetOwnerController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\BoardingServiceController;
use App\Http\Controllers\AuthController;

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require login)
Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('owners', PetOwnerController::class);
    Route::resource('pets', PetController::class);
    Route::resource('medical-records', MedicalRecordController::class);
    Route::resource('boarding-services', BoardingServiceController::class);

    Route::get('profile', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::post('profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::post('profile/photo', [AuthController::class, 'updateProfilePhoto'])->name('profile.photo');
});