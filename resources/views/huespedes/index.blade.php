@extends('layouts.main')
@section('titulo', 'Huéspedes · Hotel Simple')
@section('contenido')
    <div class="min-h-screen p-4 mx-auto">
        <!-- Encabezado con botón -->
        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-slate-900 flex items-center gap-3">
                    <i class="fa-solid fa-user-group text-slate-700 text-2xl"></i>
                    <span>Huéspedes</span>
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Crea, edita o elimina huéspedes. El DNI/RUC es único. El documento y el teléfono se muestran solo al pulsar el ojo.
                </p>
            </div>

            <a href="{{ route('huespedes.registrar') }}" class="inline-flex items-center justify-center gap-2 bg-[#1e885a] hover:bg-[#176e48] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors shrink-0">
                <i class="fa-solid fa-user-plus text-xs"></i>
                <span>Registrar huésped</span>
            </a>
        </div>

        <!-- Buscador: confirma si el huésped ya está en la base de datos -->
        <form action="{{ route('huespedes') }}" method="GET" class="mb-5">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400 pointer-events-none">
                        <i class="fa-solid fa-magnifying-glass text-sm"></i>
                    </span>
                    <input type="text" name="q" value="{{ $busqueda }}" placeholder="Buscar por nombre, DNI o RUC..." autocomplete="off"
                           class="w-full bg-white border border-slate-200 rounded-xl pl-11 pr-4 py-3 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-600/15">
                </div>
                <button type="submit" class="inline-flex items-center justify-center gap-2 bg-[#23323f] hover:bg-[#19242e] text-white font-semibold text-sm px-5 py-3 rounded-xl transition-colors cursor-pointer">
                    <i class="fa-solid fa-magnifying-glass text-xs"></i>
                    <span>Buscar</span>
                </button>
                @if ($busqueda !== '')
                    <a href="{{ route('huespedes') }}" class="inline-flex items-center justify-center gap-2 bg-[#374754] hover:bg-[#293640] text-white font-semibold text-sm px-5 py-3 rounded-xl transition-colors">
                        <i class="fa-solid fa-xmark text-xs"></i>
                        <span>Limpiar</span>
                    </a>
                @endif
            </div>
        </form>

        @if ($busqueda !== '')
            @if ($huespedes->total() > 0)
                <div class="mb-4 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>
                        {{ $huespedes->total() === 1 ? 'Ya está registrado: 1 huésped coincide' : 'Ya hay '.$huespedes->total().' huéspedes que coinciden' }}
                        con «{{ $busqueda }}».
                    </span>
                </div>
            @else
                <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    <span class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>No hay ningún huésped con «{{ $busqueda }}» en la base de datos.</span>
                    </span>
                    <a href="{{ route('huespedes.registrar', [preg_match('/^\d+$/', $busqueda) ? 'dni' : 'nombre_completo' => $busqueda]) }}"
                       class="inline-flex items-center justify-center gap-2 bg-[#1e885a] hover:bg-[#176e48] text-white font-semibold text-xs px-3 py-1.5 rounded-lg transition-colors shrink-0">
                        <i class="fa-solid fa-user-plus text-xs"></i>
                        <span>Registrar huésped</span>
                    </a>
                </div>
            @endif
        @endif

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-2xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#e8edf5] text-slate-700 font-semibold border-b border-slate-200">
                            <th class="py-3.5 px-5">Huésped</th>
                            <th class="py-3.5 px-5">DNI / RUC</th>
                            <th class="py-3.5 px-5">Teléfono</th>
                            <th class="py-3.5 px-5">Estadías</th>
                            <th class="py-3.5 px-5">Situación</th>
                            <th class="py-3.5 px-5">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($huespedes as $huesped)
                            @php $estadia = $huesped->estadiaActual; @endphp
                            <tr class="hover:bg-slate-50/70" x-data="{ ver: false }">
                                <td class="py-4 px-5 font-medium text-slate-900">{{ $huesped->nombre_completo }}</td>
                                <td class="py-4 px-5">
                                    <span x-show="!ver" class="text-slate-400 tracking-widest">••••••••</span>
                                    <span x-show="ver" x-cloak>{{ $huesped->dni }}</span>
                                </td>
                                <td class="py-4 px-5">
                                    <span x-show="!ver" class="text-slate-400 tracking-widest">•••••••••</span>
                                    <span x-show="ver" x-cloak>{{ $huesped->telefono ?: '—' }}</span>
                                    <button type="button" @click="ver = !ver" class="ml-2 text-slate-400 hover:text-slate-700 cursor-pointer" :title="ver ? 'Ocultar datos' : 'Mostrar datos'">
                                        <i class="fa-solid text-xs" :class="ver ? 'fa-eye-slash' : 'fa-eye'"></i>
                                    </button>
                                </td>
                                <td class="py-4 px-5">{{ $huesped->estadias_count }}</td>
                                <td class="py-4 px-5">
                                    @if ($estadia)
                                        <span class="inline-flex items-center gap-1.5">
                                            <i class="fa-solid fa-circle text-[8px] text-amber-500"></i>
                                            Hospedado · Hab. {{ $estadia->habitacion->numero }}
                                        </span>
                                    @else
                                        <span class="text-slate-500">Sin estadía activa</span>
                                    @endif
                                </td>
                                <td class="py-4 px-5">
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                                        @if ($estadia)
                                            <a href="{{ route('huespedes.cuentas', $estadia) }}" class="inline-flex items-center gap-1.5 text-blue-600 hover:text-blue-800 font-medium">
                                                <i class="fa-solid fa-folder-open text-xs"></i>
                                                <span>Abrir cuenta</span>
                                            </a>
                                        @else
                                            <a href="{{ route('checkin', ['huesped' => $huesped->id]) }}" class="inline-flex items-center gap-1.5 text-emerald-700 hover:text-emerald-900 font-medium">
                                                <i class="fa-solid fa-right-to-bracket text-xs"></i>
                                                <span>Check-in</span>
                                            </a>
                                        @endif
                                        <a href="{{ route('huespedes.edit', $huesped) }}" class="inline-flex items-center gap-1.5 text-slate-700 hover:text-slate-900 font-medium">
                                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                                            <span>Editar</span>
                                        </a>
                                        <form action="{{ route('huespedes.destroy', $huesped) }}" method="POST"
                                              @submit="if (! confirm('¿Eliminar a {{ e(addslashes($huesped->nombre_completo)) }}? Esta acción no se puede deshacer.')) $event.preventDefault()">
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
                                <td colspan="6" class="py-6 px-5 text-center text-slate-500">{{ $busqueda !== '' ? 'Sin resultados.' : 'Aún no hay huéspedes registrados.' }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            {{ $huespedes->links() }}
        </div>
    </div>
@endsection
