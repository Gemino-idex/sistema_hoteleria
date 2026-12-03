<?php

use App\Http\Controllers\EstadiaController;
use App\Http\Controllers\HabitacionController;
use App\Http\Controllers\HuespedController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\ServicioController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', InicioController::class)->name('inicio');

    Route::get('/habitaciones', [HabitacionController::class, 'index'])->name('habitaciones');

    Route::get('/servicios', [ServicioController::class, 'index'])->name('servicios');
    Route::post('/servicios', [ServicioController::class, 'store'])->name('servicios.store');
    Route::put('/servicios/{servicio}', [ServicioController::class, 'update'])->name('servicios.update');

    Route::get('/huespedes', [HuespedController::class, 'index'])->name('huespedes');
    Route::get('/huespedes/registrar', [HuespedController::class, 'create'])->name('huespedes.registrar');
    Route::post('/huespedes', [HuespedController::class, 'store'])->name('huespedes.store');

    Route::get('/huespedes/cuentas/{estadia}', [EstadiaController::class, 'show'])->name('huespedes.cuentas');
    Route::post('/huespedes/cuentas/{estadia}/servicios', [EstadiaController::class, 'agregarServicio'])->name('huespedes.cuentas.servicios');
    Route::post('/huespedes/cuentas/{estadia}/salida', [EstadiaController::class, 'registrarSalida'])->name('huespedes.cuentas.salida');

    Route::get('/pagos-facturas', [PagoController::class, 'index'])->name('pagos-facturas');
    Route::post('/pagos', [PagoController::class, 'store'])->name('pagos.store');
    Route::get('/pagos/{pago}/comprobante', [PagoController::class, 'comprobante'])->name('pagos.comprobante');
});
