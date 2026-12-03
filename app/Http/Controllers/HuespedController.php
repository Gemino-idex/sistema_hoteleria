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

class HuespedController extends Controller
{
    use ValidaEnEspanol;

    public function index(): View
    {
        return view('huespedes.index', [
            'huespedes' => Huesped::with('estadiaActual.habitacion')
                ->withCount('estadias')
                ->orderBy('nombre_completo')
                ->paginate(15),
        ]);
    }

    public function create(Request $request): View
    {
        return view('huespedes.registrar', [
            'habitaciones' => Habitacion::disponibles()->orderBy('numero')->get(),
            'seleccionada' => $request->integer('habitacion'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarES($request, [
            'habitacion_id' => ['required', 'integer', 'exists:habitaciones,id'],
            'nombre_completo' => ['required', 'string', 'max:255'],
            'documento' => ['required', 'regex:/^(\d{8}|\d{11})$/'],
            'telefono' => ['nullable', 'string', 'max:20'],
            'fecha_ingreso' => ['required', 'date', 'before_or_equal:today'],
            'monto_recibido' => ['nullable', 'numeric', 'min:0', 'max:99999.99'],
            'medio_pago' => ['required', 'in:'.implode(',', Pago::METODOS)],
        ], [
            'habitacion_id' => 'habitación',
            'nombre_completo' => 'nombre completo',
            'documento' => 'DNI o RUC',
            'telefono' => 'teléfono',
            'fecha_ingreso' => 'fecha de ingreso',
            'monto_recibido' => 'monto recibido',
            'medio_pago' => 'medio de pago',
        ], [
            'documento.regex' => 'El DNI debe tener 8 dígitos o el RUC 11 dígitos (solo números).',
        ]);

        $estadia = DB::transaction(function () use ($datos) {
            // Bloqueamos la fila para que dos usuarios no ocupen la misma habitación a la vez.
            $habitacion = Habitacion::whereKey($datos['habitacion_id'])->lockForUpdate()->first();

            if (! $habitacion->estaDisponible()) {
                return null;
            }

            $huesped = Huesped::updateOrCreate(
                ['dni' => $datos['documento']],
                ['nombre_completo' => $datos['nombre_completo'], 'telefono' => $datos['telefono'] ?? null]
            );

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

        if ($estadia === null) {
            return back()->withInput()->with('error', 'Esa habitación ya no está disponible. Elige otra.');
        }

        return redirect()->route('huespedes.cuentas', $estadia)->with('exito', 'Ingreso registrado.');
    }
}
