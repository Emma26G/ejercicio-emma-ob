<?php

use App\Http\Controllers\SolicitudInsumoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('solicitudes-insumos.index')
        : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/solicitudes-insumos', [SolicitudInsumoController::class, 'index'])->name('solicitudes-insumos.index');
    Route::get('/solicitudes-insumos/create', [SolicitudInsumoController::class, 'create'])->name('solicitudes-insumos.create');
    Route::post('/solicitudes-insumos', [SolicitudInsumoController::class, 'store'])->name('solicitudes-insumos.store');
    Route::get('/solicitudes-insumos/{solicitud}', [SolicitudInsumoController::class, 'show'])->name('solicitudes-insumos.show');
    Route::patch('/solicitudes-insumos/{solicitud}/autorizar', [SolicitudInsumoController::class, 'authorizeSolicitud'])->name('solicitudes-insumos.authorize');
    Route::patch('/solicitudes-insumos/{solicitud}/cancelar', [SolicitudInsumoController::class, 'cancel'])->name('solicitudes-insumos.cancel');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
