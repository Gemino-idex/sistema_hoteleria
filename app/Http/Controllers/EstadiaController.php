<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidaEnEspanol;
use App\Models\Estadia;
use App\Models\Habitacion;
use App\Models\Servicio;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstadiaController extends Controller
{
    use ValidaEnEspanol;

    /** Cuenta de la habitación: consumos, pagos y saldo. */
    public function show(Estadia $estadia): View
    {
        $estadia->load(['habitacion', 'huesped', 'servicios', 'pagos']);

        if ($estadia->estaAbierta()) {
            $estadia->sincronizarTotales();
        }

        $movimientos = collect([[
            'fecha' => $estadia->fecha_ingreso,
            'concepto' => 'Noche de habitación (S/ '.number_format((float) $estadia->habitacion->precio_noche, 2).' por noche)',
            'cantidad' => $estadia->noches(),
            'importe' => $estadia->consumoHabitacion(),
            'es_pago' => false,
        ]]);

        foreach ($estadia->servicios as $servicio) {
            $movimientos->push([
                'fecha' => Carbon::parse($servicio->pivot->fecha_consumo),
                'concepto' => $servicio->nombre_servicio,
                'cantidad' => $servicio->pivot->cantidad,
                'importe' => round((float) $servicio->precio * $servicio->pivot->cantidad, 2),
                'es_pago' => false,
            ]);
        }

        foreach ($estadia->pagos as $pago) {
            $movimientos->push([
                'fecha' => $pago->fecha,
                'concepto' => 'Pago · '.$pago->metodo_pago,
                'cantidad' => null,
                'importe' => (float) $pago->monto,
                'es_pago' => true,
            ]);
        }

        return view('huespedes.cuentas', [
            'estadia' => $estadia,
            'movimientos' => $movimientos,
            'servicios' => Servicio::orderBy('nombre_servicio')->get(),
            'consumo' => $estadia->consumoTotal(),
            'pagado' => $estadia->pagado(),
            'saldo' => $estadia->saldo(),
        ]);
    }

    public function agregarServicio(Request $request, Estadia $estadia): RedirectResponse
    {
        if (! $estadia->estaAbierta()) {
            return back()->with('error', 'La estadía ya está cerrada; no se pueden agregar servicios.');
        }

        $datos = $this->validarES($request, [
            'servicio_id' => ['required', 'integer', 'exists:servicios,id'],
            'cantidad' => ['required', 'integer', 'min:1', 'max:99'],
        ], ['servicio_id' => 'servicio', 'cantidad' => 'cantidad']);

        // La clave primaria (estadia_id, servicio_id) permite una sola fila por servicio:
        // si ya se consumió, se suma la cantidad y se actualiza la fecha de consumo.
        $existente = $estadia->servicios()->where('servicios.id', $datos['servicio_id'])->first();

        if ($existente) {
            $estadia->servicios()->updateExistingPivot($datos['servicio_id'], [
                'cantidad' => $existente->pivot->cantidad + $datos['cantidad'],
                'fecha_consumo' => today()->toDateString(),
            ]);
        } else {
            $estadia->servicios()->attach($datos['servicio_id'], [
                'cantidad' => $datos['cantidad'],
                'fecha_consumo' => today()->toDateString(),
            ]);
        }

        $estadia->sincronizarTotales();

        return redirect()->route('huespedes.cuentas', $estadia)->with('exito', 'Servicio añadido a la cuenta.');
    }

    /** Cierra la estadía y libera la habitación; exige la cuenta saldada. */
    public function registrarSalida(Estadia $estadia): RedirectResponse
    {
        $estadia->load(['habitacion', 'servicios', 'pagos']);

        if (! $estadia->estaAbierta()) {
            return back()->with('error', 'Esta estadía ya fue cerrada.');
        }

        if ($estadia->saldo() > 0) {
            return back()->with('error', 'Hay un saldo pendiente de S/ '.number_format($estadia->saldo(), 2).'. Regístralo como pago antes de la salida.');
        }

        DB::transaction(function () use ($estadia) {
            $estadia->fecha_salida = today();
            $estadia->save();

            $estadia->habitacion->update(['estado' => Habitacion::DISPONIBLE]);
            $estadia->sincronizarTotales();
        });

        return redirect()->route('habitaciones')->with('exito', 'Salida registrada. La habitación '.$estadia->habitacion->numero.' quedó disponible.');
    }
}
