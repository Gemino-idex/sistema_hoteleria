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
                    Huéspedes registrados. El documento y el teléfono se muestran solo al pulsar el botón del ojo.
                </p>
            </div>

            <a href="{{ route('huespedes.registrar') }}" class="inline-flex items-center justify-center gap-2 bg-[#1e885a] hover:bg-[#176e48] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors shrink-0">
                <i class="fa-solid fa-user-plus text-xs"></i>
                <span>Registrar huésped</span>
            </a>
        </div>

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
                                    @if ($estadia)
                                        <a href="{{ route('huespedes.cuentas', $estadia) }}" class="inline-flex items-center gap-1.5 text-blue-600 hover:text-blue-800 font-medium">
                                            <i class="fa-solid fa-folder-open text-xs"></i>
                                            <span>Abrir cuenta</span>
                                        </a>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-6 px-5 text-center text-slate-500">Aún no hay huéspedes registrados.</td>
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
