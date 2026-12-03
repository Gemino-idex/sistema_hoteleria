<?php

namespace App\Http\Controllers;

use App\Models\Estadia;
use Illuminate\Contracts\View\View;

class CheckoutController extends Controller
{
    /** Estadías abiertas listas para el check-out. La salida se confirma en EstadiaController@registrarSalida. */
    public function index(): View
    {
        $estadias = Estadia::abiertas()
            ->with(['habitacion', 'huesped', 'servicios', 'pagos'])
            ->get()
            ->sortBy(fn (Estadia $estadia) => $estadia->habitacion->numero)
            ->values();

        return view('checkout.index', ['estadias' => $estadias]);
    }
}
