<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidaEnEspanol;
use App\Models\Habitacion;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HabitacionController extends Controller
{
    use ValidaEnEspanol;

    public const TIPOS = ['Simple', 'Doble', 'Suite'];

    private const ATRIBUTOS = [
        'numero' => 'número de habitación',
        'tipo' => 'tipo',
        'precio_noche' => 'precio por noche',
    ];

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
            'todas' => Habitacion::withCount('estadias')->orderBy('numero')->get(),
            'tipos' => self::TIPOS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarES($request, [
            'numero' => ['required', 'string', 'max:10', 'unique:habitaciones,numero'],
            'tipo' => ['required', 'in:'.implode(',', self::TIPOS)],
            'precio_noche' => ['required', 'numeric', 'min:0.01', 'max:99999.99'],
        ], self::ATRIBUTOS, ['numero.unique' => 'Ya existe una habitación con ese número.']);

        // Toda habitación nueva nace disponible; el estado solo cambia con check-in y check-out.
        Habitacion::create($datos + ['estado' => Habitacion::DISPONIBLE]);

        return redirect()->route('habitaciones')->with('exito', 'Habitación agregada.');
    }

    public function update(Request $request, Habitacion $habitacion): RedirectResponse
    {
        $datos = $this->validarES($request, [
            'numero' => ['required', 'string', 'max:10', Rule::unique('habitaciones', 'numero')->ignore($habitacion->id)],
            'tipo' => ['required', 'in:'.implode(',', self::TIPOS)],
            'precio_noche' => ['required', 'numeric', 'min:0.01', 'max:99999.99'],
        ], self::ATRIBUTOS, ['numero.unique' => 'Ya existe una habitación con ese número.']);

        // Cambiar el precio con un huésped dentro alteraría su cuenta en curso.
        if (! $habitacion->estaDisponible() && (float) $datos['precio_noche'] !== (float) $habitacion->precio_noche) {
            return back()->withInput()->with('error', 'No se puede cambiar el precio de una habitación ocupada. Hazlo después del check-out.');
        }

        $habitacion->update($datos);

        return redirect()->route('habitaciones')->with('exito', 'Habitación actualizada.');
    }

    /** Solo se elimina cuando se pide expresamente, si está libre y sin historial. */
    public function destroy(Habitacion $habitacion): RedirectResponse
    {
        if (! $habitacion->estaDisponible()) {
            return back()->with('error', 'No se puede eliminar la habitación '.$habitacion->numero.' porque está ocupada.');
        }

        if ($habitacion->estadias()->exists()) {
            return back()->with('error', 'No se puede eliminar la habitación '.$habitacion->numero.': tiene estadías en el historial.');
        }

        $habitacion->delete();

        return redirect()->route('habitaciones')->with('exito', 'Habitación eliminada.');
    }
}
