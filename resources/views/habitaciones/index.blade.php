@extends('layouts.main')
@section('titulo', 'Habitaciones · Hotel Simple')
@section('contenido')
    <div class="min-h-screen p-4 mx-auto">
        <!-- Encabezado -->
        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900 flex items-center gap-3">
                <i class="fa-solid fa-door-open text-slate-700 text-2xl"></i>
                <span>Habitaciones</span>
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Administra las habitaciones del hotel y gestiona servicios desde las ocupadas.
            </p>
        </div>

        <!-- Banner de Habitaciones Disponibles -->
        <div class="bg-white border-2 border-emerald-600/80 rounded-xl p-5 md:px-6 mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 shadow-2xs">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-5">
                <div>
                    <div class="text-[11px] font-bold tracking-wider uppercase text-slate-400 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                        <span>Habitaciones disponibles</span>
                    </div>
                    <div class="flex items-baseline gap-3 mt-1">
                        <span class="text-3xl font-extrabold text-emerald-600 leading-none">{{ $disponibles }}</span>
                        <span class="text-sm text-slate-600">
                            Pulsa para hacer check-in de un huésped registrado
                        </span>
                    </div>
                </div>
            </div>

            @if ($disponibles > 0)
                <a href="{{ route('checkin') }}" class="inline-flex items-center justify-center gap-2 bg-[#1e885a] hover:bg-[#176e48] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors shrink-0">
                    <i class="fa-solid fa-right-to-bracket text-xs"></i>
                    <span>Hacer check-in</span>
                </a>
            @else
                <span class="inline-flex items-center justify-center gap-2 bg-slate-300 text-slate-500 font-semibold text-sm px-5 py-2.5 rounded-lg shrink-0 cursor-not-allowed">
                    <i class="fa-solid fa-ban text-xs"></i>
                    <span>Sin habitaciones libres</span>
                </span>
            @endif
        </div>

        <!-- Habitaciones ocupadas -->
        <h2 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
            <i class="fa-solid fa-bed text-slate-600 text-base"></i>
            <span>Habitaciones ocupadas</span>
        </h2>

        <div x-data="{ busqueda: '' }">
        <!-- Buscador -->
        <div class="mb-5">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </span>
                <input
                    type="text"
                    x-model="busqueda"
                    placeholder="Buscar por número de habitación o huésped..."
                    class="w-full bg-white border border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15"
                >
            </div>
        </div>

        <!-- Tabla de ocupadas -->
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-2xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#e8edf5] text-slate-700 font-semibold border-b border-slate-200">
                            <th class="py-3.5 px-5">Habitación</th>
                            <th class="py-3.5 px-5">Huésped</th>
                            <th class="py-3.5 px-5">Tipo</th>
                            <th class="py-3.5 px-5">Saldo pendiente</th>
                            <th class="py-3.5 px-5 text-right sm:text-left">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($ocupadas as $habitacion)
                            @php
                                $estadia = $habitacion->estadiaActual;
                                $saldo = max(0, $estadia->saldo());
                            @endphp
                            <tr class="hover:bg-slate-50/70"
                                data-texto="{{ \Illuminate\Support\Str::lower($habitacion->numero.' '.$estadia->huesped->nombre_completo) }}"
                                x-show="$el.dataset.texto.includes(busqueda.trim().toLowerCase())">
                                <td class="py-4 px-5 font-medium text-slate-900">{{ $habitacion->numero }}</td>
                                <td class="py-4 px-5">{{ $estadia->huesped->nombre_completo }}</td>
                                <td class="py-4 px-5">{{ $habitacion->tipo }}</td>
                                <td class="py-4 px-5 font-medium {{ $saldo > 0 ? 'text-slate-800' : 'text-emerald-700' }}">S/ {{ number_format($saldo, 2) }}</td>
                                <td class="py-4 px-5">
                                    <a href="{{ route('huespedes.cuentas', $estadia) }}" class="inline-flex items-center gap-2 bg-[#3267b8] hover:bg-[#275396] text-white font-semibold text-xs sm:text-sm px-4 py-2 rounded-lg transition-colors">
                                        <i class="fa-solid fa-concierge-bell text-xs"></i>
                                        <span>Servicios / cobrar</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 px-5 text-center text-slate-500">No hay habitaciones ocupadas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        </div>

        <!-- Administrar habitaciones (crear, editar, eliminar) -->
        <div class="mt-10"
             x-data="{
                abierto: {{ $errors->any() && old('_form') === 'habitacion' ? 'true' : 'false' }},
                id: {{ Js::from(old('editando_id')) }},
                numero: {{ Js::from(old('numero', '')) }},
                tipo: {{ Js::from(old('tipo', 'Simple')) }},
                precio: {{ Js::from(old('precio_noche', '')) }},
                nueva() { this.id = null; this.numero = ''; this.tipo = 'Simple'; this.precio = ''; this.abierto = true; },
                editar(h) { this.id = h.id; this.numero = h.numero; this.tipo = h.tipo; this.precio = h.precio; this.abierto = true; },
                get accion() { return this.id ? '{{ url('/habitaciones') }}/' + this.id : '{{ route('habitaciones.store') }}'; }
             }"
             @keydown.escape.window="abierto = false">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-door-open text-slate-600 text-base"></i>
                    <span>Administrar habitaciones</span>
                </h2>
                <button type="button" @click="nueva()" class="inline-flex items-center justify-center gap-2 bg-[#23323f] hover:bg-[#19242e] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors shrink-0 cursor-pointer">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Agregar habitación</span>
                </button>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-2xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#e8edf5] text-slate-700 font-semibold border-b border-slate-200">
                                <th class="py-3.5 px-5">Habitación</th>
                                <th class="py-3.5 px-5">Tipo</th>
                                <th class="py-3.5 px-5">Precio por noche</th>
                                <th class="py-3.5 px-5">Estado</th>
                                <th class="py-3.5 px-5">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse ($todas as $h)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-4 px-5 font-medium text-slate-900">{{ $h->numero }}</td>
                                    <td class="py-4 px-5">{{ $h->tipo }}</td>
                                    <td class="py-4 px-5">S/ {{ number_format($h->precio_noche, 2) }}</td>
                                    <td class="py-4 px-5">
                                        <span class="inline-flex items-center gap-1.5">
                                            <i class="fa-solid fa-circle text-[8px] {{ $h->estaDisponible() ? 'text-emerald-500' : 'text-amber-500' }}"></i>
                                            {{ $h->estaDisponible() ? 'Disponible' : 'Ocupada' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-5">
                                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                                            <button type="button"
                                                    @click="editar({{ Js::from(['id' => $h->id, 'numero' => $h->numero, 'tipo' => $h->tipo, 'precio' => $h->precio_noche]) }})"
                                                    class="inline-flex items-center gap-1.5 text-blue-600 hover:text-blue-800 font-medium cursor-pointer">
                                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                                                <span>Editar</span>
                                            </button>
                                            <form action="{{ route('habitaciones.destroy', $h) }}" method="POST"
                                                  @submit="if (! confirm('¿Eliminar la habitación {{ e(addslashes($h->numero)) }}? Esta acción no se puede deshacer.')) $event.preventDefault()">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-1.5 text-red-600 hover:text-red-800 font-medium cursor-pointer">
                                                    <i class="fa-solid fa-trash text-xs"></i>
                                                    <span>Eliminar</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 px-5 text-center text-slate-500">Aún no hay habitaciones. Usa «Agregar habitación».</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Modal: agregar / editar habitación -->
            <div x-show="abierto" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
                <div class="absolute inset-0 bg-slate-900/50" @click="abierto = false"></div>

                <div class="relative w-full max-w-md bg-white rounded-2xl border border-slate-200 p-6 shadow-lg">
                    <h3 class="text-lg font-bold text-slate-900 mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-door-open text-slate-600"></i>
                        <span x-text="id ? 'Editar habitación' : 'Agregar habitación'"></span>
                    </h3>

                    <form method="POST" :action="accion" class="space-y-4">
                        @csrf
                        <input type="hidden" name="_method" value="PUT" :disabled="!id">
                        <input type="hidden" name="_form" value="habitacion">
                        <input type="hidden" name="editando_id" :value="id">

                        <div>
                            <label for="hab_numero" class="block text-xs font-medium text-slate-500 mb-2">Número de habitación</label>
                            <input type="text" id="hab_numero" name="numero" x-model="numero" required maxlength="10" placeholder="Ej. 101"
                                   class="w-full bg-white border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label for="hab_tipo" class="block text-xs font-medium text-slate-500 mb-2">Tipo</label>
                            <select id="hab_tipo" name="tipo" x-model="tipo" required
                                    class="w-full bg-white border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-blue-600">
                                @foreach ($tipos as $t)
                                    <option value="{{ $t }}">{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="hab_precio" class="block text-xs font-medium text-slate-500 mb-2">Precio por noche (S/)</label>
                            <input type="number" id="hab_precio" name="precio_noche" x-model="precio" required step="0.01" min="0.01" placeholder="0.00"
                                   class="w-full bg-white border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600">
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2">
                            <button type="button" @click="abierto = false" class="inline-flex items-center gap-2 bg-[#374754] hover:bg-[#293640] text-white font-semibold text-sm px-4 py-2.5 rounded-lg transition-colors cursor-pointer">
                                <i class="fa-solid fa-xmark text-xs"></i>
                                <span>Cancelar</span>
                            </button>
                            <button type="submit" class="inline-flex items-center gap-2 bg-[#1e885a] hover:bg-[#176e48] text-white font-semibold text-sm px-4 py-2.5 rounded-lg transition-colors cursor-pointer">
                                <i class="fa-solid fa-check text-xs"></i>
                                <span>Guardar</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection