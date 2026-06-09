<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetOwnerController;
use App\Http\Controllers\PetController;
use App\Http\Controllers\MedicalRecordController;
use App\Http\Controllers\BoardingServiceController;
use App\Http\Controllers\AuthController;

// Public auth routes
// GET /login intentionally returns 404 (login page removed).
Route::get('login', function () { abort(404); })->name('login');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Public routes (made public so the app opens directly to the dashboard for testing)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('owners', PetOwnerController::class);
Route::resource('pets', PetController::class);
Route::resource('medical-records', MedicalRecordController::class);
Route::resource('boarding-services', BoardingServiceController::class);

Route::get('profile', [AuthController::class, 'editProfile'])->name('profile.edit');
Route::post('profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');
Route::post('profile/photo', [AuthController::class, 'updateProfilePhoto'])->name('profile.photo');