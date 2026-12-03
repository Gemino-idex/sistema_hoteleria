<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidaEnEspanol;
use App\Models\Estadia;
use App\Models\Habitacion;
use App\Models\Huesped;
use App\Models\Pago;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckinController extends Controller
{
    use ValidaEnEspanol;

    public function create(Request $request): View
    {
        // Solo huéspedes ya registrados y que no tengan una estadía abierta.
        $huespedes = Huesped::whereDoesntHave('estadias', fn ($q) => $q->whereNull('fecha_salida'))
            ->orderBy('nombre_completo')
            ->get(['id', 'nombre_completo', 'dni']);

        return view('checkin.index', [
            'huespedes' => $huespedes,
            'habitaciones' => Habitacion::disponibles()->orderBy('numero')->get(),
            'huespedSeleccionado' => $huespedes->firstWhere('id', $request->integer('huesped')),
            'habitacionSeleccionada' => $request->integer('habitacion'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarES($request, [
            'huesped_id' => ['required', 'integer', 'exists:huespedes,id'],
            'habitacion_id' => ['required', 'integer', 'exists:habitaciones,id'],
            'fecha_ingreso' => ['required', 'date', 'before_or_equal:today'],
            'monto_recibido' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'medio_pago' => ['required', 'in:'.implode(',', Pago::METODOS)],
        ], [
            'huesped_id' => 'huésped',
            'habitacion_id' => 'habitación',
            'fecha_ingreso' => 'fecha de ingreso',
            'monto_recibido' => 'monto recibido',
            'medio_pago' => 'medio de pago',
        ]);

        $resultado = DB::transaction(function () use ($datos) {
            $habitacion = Habitacion::whereKey($datos['habitacion_id'])->lockForUpdate()->first();
            $huesped = Huesped::whereKey($datos['huesped_id'])->lockForUpdate()->first();

            if (! $habitacion->estaDisponible()) {
                return 'Esa habitación ya no está disponible. Elige otra.';
            }

            if ($huesped->estadias()->whereNull('fecha_salida')->exists()) {
                return $huesped->nombre_completo.' ya tiene una estadía abierta. Registra primero su check-out.';
            }

            $estadia = Estadia::create([
                'fecha_ingreso' => $datos['fecha_ingreso'],
                'habitacion_id' => $habitacion->id,
                'huesped_id' => $huesped->id,
            ]);

            $habitacion->update(['estado' => Habitacion::OCUPADA]);

            if (($datos['monto_recibido'] ?? 0) > 0) {
                $estadia->pagos()->create([
                    'fecha' => today()->toDateString(),
                    'monto' => $datos['monto_recibido'],
                    'metodo_pago' => $datos['medio_pago'],
                ]);
            }

            $estadia->sincronizarTotales();

            return $estadia;
        });

        if (is_string($resultado)) {
            return back()->withInput()->with('error', $resultado);
        }

        return redirect()->route('huespedes.cuentas', $resultado)->with('exito', 'Check-in registrado.');
    }
}
