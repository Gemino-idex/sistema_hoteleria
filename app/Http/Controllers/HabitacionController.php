<?php

namespace App\Http\Controllers;

use App\Models\Habitacion;
use Illuminate\Contracts\View\View;

class HabitacionController extends Controller
{
    public function index(): View
    {
        $ocupadas = Habitacion::ocupadas()
            ->with(['estadiaActual.huesped', 'estadiaActual.habitacion', 'estadiaActual.servicios', 'estadiaActual.pagos'])
            ->orderBy('numero')
            ->get()
            ->filter(fn (Habitacion $habitacion) => $habitacion->estadiaActual !== null);

        return view('habitaciones.index', [
            'disponibles' => Habitacion::disponibles()->count(),
            'ocupadas' => $ocupadas,
        ]);
    }
}
