<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// (opcional) prueba rápida
Route::get('/ping', fn () => 'pong');

// Página inicial
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Zona autenticada
Route::middleware(['auth'])->group(function () {

    // ===== Doctores =====
    // Forzamos parámetro {id} numérico para evitar problemas de model binding
    Route::resource('doctors', DoctorController::class)
        ->parameters(['doctors' => 'id'])
        ->where(['id' => '[0-9]+']);
    Route::get('doctors-trashed', [DoctorController::class, 'trashed'])->name('doctors.trashed');
    Route::patch('doctors/{id}/restore', [DoctorController::class, 'restore'])
        ->whereNumber('id')->name('doctors.restore');

    // ===== Pacientes =====
    Route::resource('patients', PatientController::class)
        ->parameters(['patients' => 'id'])
        ->where(['id' => '[0-9]+']);
    Route::get('patients-trashed', [PatientController::class, 'trashed'])->name('patients.trashed');
    Route::patch('patients/{id}/restore', [PatientController::class, 'restore'])
        ->whereNumber('id')->name('patients.restore');

    // ===== Citas =====
    Route::resource('appointments', AppointmentController::class)
        ->parameters(['appointments' => 'id'])
        ->where(['id' => '[0-9]+']);
    Route::get('appointments-trashed', [AppointmentController::class, 'trashed'])->name('appointments.trashed');
    Route::patch('appointments/{id}/restore', [AppointmentController::class, 'restore'])
        ->whereNumber('id')->name('appointments.restore');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Rutas de autenticación (Breeze/Jetstream/Fortify)
require __DIR__.'/auth.php';

// (opcional) fallback para loguear 404s
// Route::fallback(function () {
//     logger('404 -> '.request()->method().' '.request()->path());
//     abort(404);
// });
