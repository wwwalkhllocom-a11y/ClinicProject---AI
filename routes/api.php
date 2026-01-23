<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AiQueryController;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\TreatmentRecord;
use App\Models\Surgery;
use App\Models\Payment;

// User endpoint
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Protected API routes
Route::middleware('auth:sanctum')->group(function () {
    // Patients
    Route::get('/patients', function () {
        return Patient::all();
    });
    
    Route::get('/patients/{id}', function ($id) {
        return Patient::findOrFail($id);
    });
    
    Route::post('/patients', function (Request $request) {
        return Patient::create($request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:patients',
            'phone' => 'required|string',
        ]));
    });
    
    // Appointments
    Route::get('/appointments', function () {
        return Appointment::all();
    });
    
    Route::get('/appointments/{id}', function ($id) {
        return Appointment::findOrFail($id);
    });
    
    // Treatment Records
    Route::get('/treatment-records', function () {
        return TreatmentRecord::all();
    });
    
    // Surgeries
    Route::get('/surgeries', function () {
        return Surgery::all();
    });
    
    // Payments
    Route::get('/payments', function () {
        return Payment::all();
    });
    
    // AI Query (if controller exists)
    Route::post('/ai-query', [AiQueryController::class, 'query'])->name('ai.query');
});
