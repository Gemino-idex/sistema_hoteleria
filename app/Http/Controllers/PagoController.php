<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidaEnEspanol;
use App\Models\Estadia;
use App\Models\Pago;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    use ValidaEnEspanol;

    public function index(Request $request): View
    {
        $hoy = today()->toDateString();

        $cobradoHoy = Pago::whereDate('fecha', $hoy);

        $abiertas = Estadia::abiertas()
            ->with(['habitacion', 'huesped', 'servicios', 'pagos'])
            ->get()
            ->sortBy(fn (Estadia $estadia) => $estadia->habitacion->numero)
            ->values();

        $conSaldo = $abiertas->filter(fn (Estadia $estadia) => $estadia->saldo() > 0);

        $pagosDelMes = Pago::with('estadia.huesped')
            ->whereBetween('fecha', [today()->startOfMonth()->toDateString(), today()->endOfMonth()->toDateString()])
            ->get();

        return view('facturas.index', [
            'cobradoHoy' => (float) $cobradoHoy->sum('monto'),
            'operacionesHoy' => $cobradoHoy->count(),
            'porCobrar' => $conSaldo->sum(fn (Estadia $estadia) => $estadia->saldo()),
            'cuentasConSaldo' => $conSaldo->count(),
            'boletas' => $pagosDelMes->reject(fn (Pago $pago) => $pago->esFactura())->count(),
            'facturas' => $pagosDelMes->filter(fn (Pago $pago) => $pago->esFactura())->count(),
            'cuentas' => $abiertas,
            'seleccionada' => $request->integer('estadia'),
            'pagos' => Pago::with('estadia.huesped', 'estadia.habitacion')
                ->orderByDesc('fecha')
                ->orderByDesc('id')
                ->paginate(15),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarES($request, [
            'estadia_id' => ['required', 'integer', 'exists:estadias,id'],
            'medio_pago' => ['required', 'in:'.implode(',', Pago::METODOS)],
            'monto' => ['required', 'numeric', 'min:0.01', 'max:99999.99'],
        ], [
            'estadia_id' => 'cuenta',
            'medio_pago' => 'medio de pago',
            'monto' => 'monto',
        ]);

        $estadia = Estadia::findOrFail($datos['estadia_id']);

        if (! $estadia->estaAbierta()) {
            return back()->withInput()->with('error', 'Esa estadía ya está cerrada.');
        }

        $pago = $estadia->pagos()->create([
            'fecha' => today()->toDateString(),
            'monto' => $datos['monto'],
            'metodo_pago' => $datos['medio_pago'],
        ]);

        $estadia->sincronizarTotales();

        return redirect()->route('pagos.comprobante', $pago)->with('exito', 'Pago registrado.');
    }

    public function comprobante(Pago $pago): View
    {
        $pago->load('estadia.huesped', 'estadia.habitacion', 'estadia.servicios', 'estadia.pagos');

        return view('facturas.comprobante', [
            'pago' => $pago,
            'estadia' => $pago->estadia,
        ]);
    }
}
