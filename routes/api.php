<?php

use App\Enums\RoleEnum;
use App\Http\Controllers\Api\Admin\AppointmentController;
use App\Http\Controllers\Api\Admin\DoctorController;
use App\Http\Controllers\Api\Admin\MedicalServiceController;
use App\Http\Controllers\Api\Admin\PatientController;
use App\Http\Controllers\Api\Admin\SpecializationController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\patient\AppointmentController as PatientAppointmentController;
use App\Http\Controllers\Api\Patient\Auth\AuthController as AuthAuthController;
use App\Http\Controllers\Doctor\AppointmentController as DoctorAppointmentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::post('/login', [AuthController::class, 'login']);

Route::post('register', [AuthAuthController::class, 'register']);


Route::middleware('auth:api-admin')->prefix('admin')->group(function () {
    Route::apiResource('doctors', DoctorController::class);
    Route::apiResource('specializations', SpecializationController::class);
    Route::apiResource('patients', PatientController::class);
    Route::apiResource('medical-services', MedicalServiceController::class);
    Route::apiResource('appointments', AppointmentController::class);

});


Route::middleware('auth:api-patient')->prefix('patient')->group(function () {
    Route::post('appointments', [PatientAppointmentController::class, 'book']);
});


Route::middleware(['auth:api-doctor', 'role:' . RoleEnum::DOCTOR->value])->prefix('doctor')->group(function () {
    Route::get('appointments', [DoctorAppointmentController::class, 'index']);
    Route::patch('appointments/{id}/status', [DoctorAppointmentController::class, 'changeStatus']);
});
