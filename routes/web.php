<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\SpecialtyController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Rotas principais do sistema de agendamento médico convertidas do React.js
| para Laravel Blade. Incluem home, médicos, pacientes, especialidades e consultas.
|
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Appointments
Route::prefix('appointments')->name('appointments.')->group(function () {
    Route::get('/', [AppointmentController::class, 'index'])->name('index');
    Route::get('/create', [AppointmentController::class, 'create'])->name('create');
    Route::post('/store', [AppointmentController::class, 'store'])->name('store');
    Route::get('/edit/{appointment}', [AppointmentController::class, 'edit'])->name('edit');
    Route::put('/update/{appointment}', [AppointmentController::class, 'update'])->name('update');
    Route::get('/delete/{appointment}', [AppointmentController::class, 'delete'])->name('delete');
    Route::delete('/destroy/{appointment}', [AppointmentController::class, 'destroy'])->name('destroy');
    Route::get('/{appointment}', [AppointmentController::class, 'show'])->name('show');
    Route::get('/{appointment}/confirm', [AppointmentController::class, 'confirm'])->name('confirm');
    Route::get('/{appointment}/cancel', [AppointmentController::class, 'cancel'])->name('cancel');
    Route::get('/calendar', [AppointmentController::class, 'calendar'])->name('calendar');
});

// Doctors
Route::prefix('doctors')->name('doctors.')->group(function () {
    Route::get('/', [DoctorController::class, 'index'])->name('index');
    Route::get('/create', [DoctorController::class, 'create'])->name('create');
    Route::post('/store', [DoctorController::class, 'store'])->name('store');
    Route::get('/edit/{doctor}', [DoctorController::class, 'edit'])->name('edit');
    Route::put('/update/{doctor}', [DoctorController::class, 'update'])->name('update');
    Route::get('/delete/{doctor}', [DoctorController::class, 'delete'])->name('delete');
    Route::delete('/destroy/{doctor}', [DoctorController::class, 'destroy'])->name('destroy');
    Route::get('/details/{doctor}', [DoctorController::class, 'show'])->name('show');
});

// Patients (plural e padronizado)
Route::prefix('patients')->name('patients.')->group(function () {
    Route::get('/', [PatientController::class, 'index'])->name('index');
    Route::get('/create', [PatientController::class, 'create'])->name('create');
    Route::post('/store', [PatientController::class, 'store'])->name('store');
    Route::get('/edit/{patient}', [PatientController::class, 'edit'])->name('edit');
    Route::put('/update/{patient}', [PatientController::class, 'update'])->name('update');
    Route::get('/delete/{patient}', [PatientController::class, 'confirmDelete'])->name('delete');
    Route::delete('/destroy/{patient}', [PatientController::class, 'destroy'])->name('destroy');
    Route::get('/details/{patient}', [PatientController::class, 'show'])->name('show');
    Route::get('/history/{patient}', [PatientController::class, 'history'])->name('history');
    Route::get('/upload-profile/{patient}', [PatientController::class, 'uploadProfilePicture'])->name('uploadProfile');
    Route::post('/upload-profile/{patient}', [PatientController::class, 'updateProfilePicture'])->name('storeProfile');
});

// Specialties
Route::prefix('specialties')->name('specialties.')->group(function () {
    Route::get('/', [SpecialtyController::class, 'index'])->name('index');
    Route::get('/create', [SpecialtyController::class, 'create'])->name('create');
    Route::post('/store', [SpecialtyController::class, 'store'])->name('store');
    Route::get('/edit/{specialty}', [SpecialtyController::class, 'edit'])->name('edit');
    Route::put('/update/{specialty}', [SpecialtyController::class, 'update'])->name('update');
    Route::get('/delete/{specialty}', [SpecialtyController::class, 'delete'])->name('delete');
    Route::delete('/destroy/{specialty}', [SpecialtyController::class, 'destroy'])->name('destroy');
    Route::get('/details/{specialty}', [SpecialtyController::class, 'show'])->name('show');
});
