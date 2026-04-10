<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\VehicleController;
use App\Http\Controllers\Web\DiagnosisController;
use App\Http\Controllers\Web\ServiceRecordController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Redirect root to dashboard
Route::get('/', fn () => redirect()->route('dashboard'));

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Vehicles
    Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
    Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
    Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
    Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');

    // Diagnosis
    Route::get('/diagnosis', [DiagnosisController::class, 'create'])->name('diagnosis.create');
    Route::post('/diagnosis', [DiagnosisController::class, 'store'])->name('diagnosis.store');
    Route::get('/diagnosis/{id}/result', [DiagnosisController::class, 'result'])->name('diagnosis.result');

    // Service Records
    Route::get('/service-records', [ServiceRecordController::class, 'index'])->name('service-records.index');
    Route::get('/service-records/{serviceRecord}', [ServiceRecordController::class, 'show'])->name('service-records.show');
    Route::patch('/service-records/{id}/status', [ServiceRecordController::class, 'updateStatus'])->name('service-records.update-status');
    Route::patch('/service-records/{id}/validate', [ServiceRecordController::class, 'submitValidation'])->name('service-records.validate');
});
