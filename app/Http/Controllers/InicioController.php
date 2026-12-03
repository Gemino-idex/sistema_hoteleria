<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use App\Models\Pago;
use Illuminate\Contracts\View\View;

class InicioController extends Controller
{
    public function __invoke(): View
    {
        $habitaciones = Habitacion::with('estadiaActual.huesped')->orderBy('numero')->get();

        $ingresosMes = Pago::whereBetween('fecha', [
            today()->startOfMonth()->toDateString(),
            today()->endOfMonth()->toDateString(),
        ])->sum('monto');

        return view('inicio', [
            'habitaciones' => $habitaciones,
            'total' => $habitaciones->count(),
            'disponibles' => $habitaciones->where('estado', Habitacion::DISPONIBLE)->count(),
            'ocupadas' => $habitaciones->where('estado', Habitacion::OCUPADA)->count(),
            'ingresosMes' => (float) $ingresosMes,
        ]);
    }
}
