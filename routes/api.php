<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\VehicleController;
use App\Http\Controllers\Api\DiagnosisController;
use App\Http\Controllers\Api\ServiceRecordController;

Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    
    Route::apiResource('vehicles', VehicleController::class)->names('api.vehicles');
    Route::post('/diagnosis', [DiagnosisController::class, 'diagnose'])->name('api.diagnosis');

    Route::get('/service-records', [ServiceRecordController::class, 'index'])->name('api.service-records.index');
    Route::get('/service-records/{vehicle_id}', [ServiceRecordController::class, 'show'])->name('api.service-records.show');
});
