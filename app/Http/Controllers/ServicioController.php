<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidaEnEspanol;
use App\Models\Servicio;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServicioController extends Controller
{
    use ValidaEnEspanol;

    public function index(): View
    {
        return view('servicios.index', [
            'servicios' => Servicio::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarES($request, [
            'nombre_servicio' => ['required', 'string', 'max:100', 'unique:servicios,nombre_servicio'],
            'precio' => ['required', 'numeric', 'min:0', 'max:99999.99'],
        ], ['nombre_servicio' => 'servicio', 'precio' => 'precio']);

        Servicio::create($datos);

        return redirect()->route('servicios')->with('exito', 'Servicio agregado.');
    }

    public function update(Request $request, Servicio $servicio): RedirectResponse
    {
        $datos = $this->validarES($request, [
            'nombre_servicio' => ['required', 'string', 'max:100', Rule::unique('servicios', 'nombre_servicio')->ignore($servicio->id)],
            'precio' => ['required', 'numeric', 'min:0', 'max:99999.99'],
        ], ['nombre_servicio' => 'servicio', 'precio' => 'precio']);

        $servicio->update($datos);

        return redirect()->route('servicios')->with('exito', 'Servicio actualizado.');
    }

    /** Solo se elimina cuando se pide expresamente y si nunca se cobró en una estadía. */
    public function destroy(Servicio $servicio): RedirectResponse
    {
        if ($servicio->estadias()->exists()) {
            return back()->with('error', 'No se puede eliminar «'.$servicio->nombre_servicio.'»: ya fue cobrado en alguna estadía (historial de cuentas).');
        }

        $servicio->delete();

        return redirect()->route('servicios')->with('exito', 'Servicio eliminado.');
    }
}
