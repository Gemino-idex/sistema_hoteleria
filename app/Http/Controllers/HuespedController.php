<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ValidaEnEspanol;
use App\Models\Huesped;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HuespedController extends Controller
{
    use ValidaEnEspanol;

    private const ATRIBUTOS = [
        'nombre_completo' => 'nombre completo',
        'dni' => 'DNI o RUC',
        'telefono' => 'teléfono',
    ];

    public function index(Request $request): View
    {
        $busqueda = trim((string) $request->query('q', ''));

        $huespedes = Huesped::with('estadiaActual.habitacion')
            ->withCount('estadias')
            ->when($busqueda !== '', function ($query) use ($busqueda) {
                $termino = '%'.addcslashes($busqueda, '%_\\').'%';
                $query->where(fn ($q) => $q->where('nombre_completo', 'like', $termino)->orWhere('dni', 'like', $termino));
            })
            ->orderBy('nombre_completo')
            ->paginate(15)
            ->withQueryString();

        return view('huespedes.index', [
            'huespedes' => $huespedes,
            'busqueda' => $busqueda,
        ]);
    }

    public function create(Request $request): View
    {
        // Si llegas desde una búsqueda sin resultados, el DNI/RUC o el nombre buscado vienen precargados.
        return view('huespedes.form', [
            'huesped' => new Huesped($request->only(['dni', 'nombre_completo'])),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validarES(
            $request,
            [
                'nombre_completo' => ['required', 'string', 'max:255'],
                // El DNI/RUC es el identificador único: si ya existe, no se registra ni se toca al existente.
                'dni' => ['required', 'regex:/^(\d{8}|\d{11})$/', 'unique:huespedes,dni'],
                'telefono' => ['nullable', 'string', 'max:20'],
            ],
            self::ATRIBUTOS,
            $this->mensajes()
        );

        Huesped::create($datos);

        return redirect()->route('huespedes')->with('exito', 'Huésped registrado.');
    }

    public function edit(Huesped $huesped): View
    {
        return view('huespedes.form', ['huesped' => $huesped]);
    }

    public function update(Request $request, Huesped $huesped): RedirectResponse
    {
        $datos = $this->validarES(
            $request,
            [
                'nombre_completo' => ['required', 'string', 'max:255'],
                'dni' => ['required', 'regex:/^(\d{8}|\d{11})$/', Rule::unique('huespedes', 'dni')->ignore($huesped->id)],
                'telefono' => ['nullable', 'string', 'max:20'],
            ],
            self::ATRIBUTOS,
            $this->mensajes()
        );

        $huesped->update($datos);

        return redirect()->route('huespedes')->with('exito', 'Datos del huésped actualizados.');
    }

    /** Solo se elimina cuando se pide expresamente y si no tiene historial de estadías. */
    public function destroy(Huesped $huesped): RedirectResponse
    {
        if ($huesped->estadias()->exists()) {
            return back()->with('error', 'No se puede eliminar a '.$huesped->nombre_completo.': tiene estadías registradas (historial de cuentas y pagos).');
        }

        $huesped->delete();

        return redirect()->route('huespedes')->with('exito', 'Huésped eliminado.');
    }

    private function mensajes(): array
    {
        return [
            'dni.regex' => 'El DNI debe tener 8 dígitos o el RUC 11 dígitos (solo números).',
            'dni.unique' => 'Ya existe un huésped registrado con ese DNI/RUC. No se puede duplicar ni reemplazar al existente.',
        ];
    }
}
