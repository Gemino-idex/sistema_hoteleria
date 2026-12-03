@extends('layouts.main')
@section('titulo', 'Servicios · Hotel Simple')
@section('contenido')
    <div class="min-h-screen p-4 mx-auto"
         x-data="{
            abierto: {{ $errors->any() ? 'true' : 'false' }},
            busqueda: '',
            nombres: {{ Js::from($servicios->map(fn ($s) => \Illuminate\Support\Str::lower($s->nombre_servicio))->values()) }},
            get sinResultados() { const q = this.busqueda.trim().toLowerCase(); return q !== '' && ! this.nombres.some(n => n.includes(q)); },
            id: {{ Js::from(old('editando_id')) }},
            nombre: {{ Js::from(old('nombre_servicio', '')) }},
            precio: {{ Js::from(old('precio', '')) }},
            nuevo() { this.id = null; this.nombre = ''; this.precio = ''; this.abierto = true; },
            editar(servicio) { this.id = servicio.id; this.nombre = servicio.nombre; this.precio = servicio.precio; this.abierto = true; },
            get accion() { return this.id ? '{{ url('/servicios') }}/' + this.id : '{{ route('servicios.store') }}'; }
         }"
         @keydown.escape.window="abierto = false">
        <!-- Encabezado con botón -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-900 flex items-center gap-3">
                    <i class="fa-solid fa-bell-concierge text-slate-700 text-2xl"></i>
                    <span>Administrar servicios</span>
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    El administrador agrega los servicios que ofrece el hotel y establece sus precios.
                </p>
            </div>

            <button type="button" @click="nuevo()" class="inline-flex items-center justify-center gap-2 bg-[#23323f] hover:bg-[#19242e] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors shrink-0 cursor-pointer">
                <i class="fa-solid fa-plus text-xs"></i>
                <span>Agregar servicio</span>
            </button>
        </div>

        <!-- Instrucciones -->
        <div class="mb-5 text-sm text-slate-500 space-y-0.5">
            <p class="font-medium text-slate-600">Listado de servicios y precios. Los formularios se abren solo al pulsar un botón.</p>
            <p>Usa «+ Agregar» para crear un registro. Pulsa «Editar» en la fila correspondiente para modificarlo.</p>
        </div>

        <!-- Buscador -->
        <div class="mb-5">
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 pointer-events-none">
                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                </span>
                <input type="text" x-model="busqueda" placeholder="Buscar servicio por nombre..."
                       class="w-full bg-white border border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15">
            </div>
        </div>

        <!-- Tabla de servicios -->
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-2xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#e8edf5] text-slate-700 font-semibold border-b border-slate-200">
                            <th class="py-3.5 px-5 w-20">N°</th>
                            <th class="py-3.5 px-5">Servicio</th>
                            <th class="py-3.5 px-5">Precio</th>
                            <th class="py-3.5 px-5">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($servicios as $servicio)
                            @php [$icono, $color] = $servicio->icono(); @endphp
                            <tr class="hover:bg-slate-50/70"
                                data-texto="{{ \Illuminate\Support\Str::lower($servicio->nombre_servicio) }}"
                                x-show="$el.dataset.texto.includes(busqueda.trim().toLowerCase())">
                                <td class="py-4 px-5 text-slate-600">{{ $loop->iteration }}</td>
                                <td class="py-4 px-5 font-medium text-slate-800">
                                    <span class="inline-flex items-center gap-2">
                                        <i class="fa-solid {{ $icono }} {{ $color }} text-xs"></i>
                                        <span>{{ $servicio->nombre_servicio }}</span>
                                    </span>
                                </td>
                                <td class="py-4 px-5">S/ {{ number_format($servicio->precio, 2) }}</td>
                                <td class="py-4 px-5">
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                                        <button type="button"
                                                @click="editar({{ Js::from(['id' => $servicio->id, 'nombre' => $servicio->nombre_servicio, 'precio' => $servicio->precio]) }})"
                                                class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 font-medium cursor-pointer">
                                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                                            <span>Editar</span>
                                        </button>
                                        <form action="{{ route('servicios.destroy', $servicio) }}" method="POST"
                                              @submit="if (! confirm('¿Eliminar el servicio {{ e(addslashes($servicio->nombre_servicio)) }}? Esta acción no se puede deshacer.')) $event.preventDefault()">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 text-red-600 hover:text-red-800 font-medium cursor-pointer">
                                                <i class="fa-solid fa-trash text-xs"></i>
                                                <span>Eliminar</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 px-5 text-center text-slate-500">Aún no hay servicios. Usa «Agregar servicio».</td>
                            </tr>
                        @endforelse
                        <tr x-show="sinResultados" x-cloak>
                            <td colspan="4" class="py-6 px-5 text-center text-slate-500">Ningún servicio coincide con la búsqueda.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal: agregar / editar -->
        <div x-show="abierto" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-slate-900/50" @click="abierto = false"></div>

            <div class="relative w-full max-w-md bg-white rounded-2xl border border-slate-200 p-6 shadow-lg">
                <h2 class="text-lg font-bold text-slate-900 mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-bell-concierge text-slate-600"></i>
                    <span x-text="id ? 'Editar servicio' : 'Agregar servicio'"></span>
                </h2>

                <form method="POST" :action="accion" class="space-y-4">
                    @csrf
                    <input type="hidden" name="_method" value="PUT" :disabled="!id">
                    <input type="hidden" name="editando_id" :value="id">

                    <div>
                        <label for="nombre_servicio" class="block text-xs font-medium text-slate-500 mb-2">Servicio</label>
                        <input type="text" id="nombre_servicio" name="nombre_servicio" x-model="nombre" required maxlength="100"
                               placeholder="Ej. Desayuno"
                               class="w-full bg-white border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600">
                    </div>

                    <div>
                        <label for="precio" class="block text-xs font-medium text-slate-500 mb-2">Precio (S/)</label>
                        <input type="number" id="precio" name="precio" x-model="precio" required step="0.01" min="0"
                               placeholder="0.00"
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
@endsection
