@extends('layouts.main')
@section('titulo', 'Check-in · Hotel Simple')
@section('contenido')
    <div class="min-h-screen p-4 mx-auto">
        <!-- Encabezado -->
        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900 flex items-center gap-3">
                <i class="fa-solid fa-right-to-bracket text-slate-700 text-2xl"></i>
                <span>Check-in</span>
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Elige un huésped ya registrado y una habitación disponible para iniciar la estadía.
            </p>
        </div>

        @if ($huespedes->isEmpty() || $habitaciones->isEmpty())
            <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-2xs text-sm text-slate-600 space-y-3">
                @if ($huespedes->isEmpty())
                    <p><i class="fa-solid fa-circle-info text-slate-400 mr-1.5"></i>No hay huéspedes disponibles para check-in (todos tienen una estadía abierta o aún no hay registrados).</p>
                    <a href="{{ route('huespedes.registrar') }}" class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium">
                        <i class="fa-solid fa-user-plus text-xs"></i><span>Registrar huésped</span>
                    </a>
                @endif
                @if ($habitaciones->isEmpty())
                    <p><i class="fa-solid fa-circle-info text-slate-400 mr-1.5"></i>No hay habitaciones disponibles.</p>
                @endif
            </div>
        @else
            <form action="{{ route('checkin.store') }}" method="POST" class="space-y-6"
                  x-data="{
                      huespedes: {{ Js::from($huespedes) }},
                      busqueda: '',
                      elegido: {{ Js::from($huespedSeleccionado ?? $huespedes->firstWhere('id', (int) old('huesped_id'))) }},
                      get resultados() {
                          const q = this.busqueda.trim().toLowerCase();
                          if (q === '') return [];
                          return this.huespedes.filter(h => h.nombre_completo.toLowerCase().includes(q) || h.dni.includes(q)).slice(0, 8);
                      },
                      elegir(h) { this.elegido = h; this.busqueda = ''; }
                  }">
                @csrf

                <!-- Huésped registrado -->
                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-2xs">
                    <h2 class="text-base font-bold text-slate-900 mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-address-card text-slate-600"></i>
                        <span>Huésped</span>
                    </h2>

                    <input type="hidden" name="huesped_id" :value="elegido ? elegido.id : ''">

                    <div x-show="elegido" x-cloak class="flex items-center justify-between gap-3 bg-[#e8edf5] border border-slate-200 rounded-lg px-4 py-3">
                        <div class="text-sm">
                            <div class="font-bold text-slate-900" x-text="elegido?.nombre_completo"></div>
                            <div class="text-slate-500" x-text="'DNI/RUC: ' + (elegido?.dni ?? '')"></div>
                        </div>
                        <button type="button" @click="elegido = null" class="text-sm text-blue-600 hover:text-blue-800 font-medium cursor-pointer">
                            Cambiar
                        </button>
                    </div>

                    <div x-show="!elegido" class="relative">
                        <label for="buscar_huesped" class="block text-xs font-medium text-slate-500 mb-2">Busca por nombre, DNI o RUC</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                                <i class="fa-solid fa-magnifying-glass text-xs"></i>
                            </span>
                            <input type="text" id="buscar_huesped" x-model="busqueda" autocomplete="off" placeholder="Escribe para buscar un huésped registrado"
                                   class="w-full bg-white border-2 border-[#2563eb] rounded-lg pl-9 pr-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-600/20">
                        </div>

                        <ul x-show="busqueda.trim() !== ''" x-cloak class="mt-2 border border-slate-200 rounded-lg divide-y divide-slate-100 overflow-hidden">
                            <template x-for="h in resultados" :key="h.id">
                                <li>
                                    <button type="button" @click="elegir(h)" class="w-full text-left px-4 py-2.5 text-sm hover:bg-slate-50 cursor-pointer">
                                        <span class="font-medium text-slate-900" x-text="h.nombre_completo"></span>
                                        <span class="text-slate-500" x-text="' · ' + h.dni"></span>
                                    </button>
                                </li>
                            </template>
                            <li x-show="resultados.length === 0" class="px-4 py-2.5 text-sm text-slate-500">
                                Sin resultados.
                                <a href="{{ route('huespedes.registrar') }}" class="text-blue-600 hover:text-blue-800 font-medium">Registrar huésped</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Habitación y fecha -->
                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-2xs">
                    <h2 class="text-base font-bold text-slate-900 mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-door-closed text-slate-600"></i>
                        <span>Habitación y fecha de ingreso</span>
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="habitacion_id" class="block text-xs font-medium text-slate-500 mb-2">Habitación disponible</label>
                            <select id="habitacion_id" name="habitacion_id" required
                                    class="w-full bg-white border-2 border-[#2563eb] rounded-lg px-3.5 py-2.5 text-sm font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-blue-600/20">
                                @foreach ($habitaciones as $habitacion)
                                    <option value="{{ $habitacion->id }}" @selected((int) old('habitacion_id', $habitacionSeleccionada) === $habitacion->id)>
                                        {{ $habitacion->numero }} · {{ $habitacion->tipo }} · S/ {{ number_format($habitacion->precio_noche, 2) }} por noche
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="fecha_ingreso" class="block text-xs font-medium text-slate-500 mb-2">Fecha de ingreso</label>
                            <input type="date" id="fecha_ingreso" name="fecha_ingreso" required
                                   value="{{ old('fecha_ingreso', today()->toDateString()) }}" max="{{ today()->toDateString() }}"
                                   class="w-full bg-white border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>
                </div>

                <!-- Pago inicial (opcional) -->
                <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-2xs">
                    <h2 class="text-base font-bold text-slate-900 mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-money-bill-wave text-emerald-600"></i>
                        <span>Pago inicial (opcional)</span>
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-end">
                        <div>
                            <label for="monto_recibido" class="block text-xs font-medium text-slate-500 mb-2">Monto recibido</label>
                            <input type="number" step="0.01" min="0" id="monto_recibido" name="monto_recibido" value="{{ old('monto_recibido') }}" placeholder="S/ 0.00"
                                   class="w-full bg-white border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600">
                        </div>

                        <div>
                            <label for="medio_pago" class="block text-xs font-medium text-slate-500 mb-2">Medio de pago</label>
                            <select id="medio_pago" name="medio_pago"
                                    class="w-full bg-white border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-blue-600">
                                @foreach (\App\Models\Pago::METODOS as $metodo)
                                    <option value="{{ $metodo }}" @selected(old('medio_pago', 'Efectivo') === $metodo)>{{ $metodo }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="text-xs text-slate-500 pb-2.5 flex items-center gap-1.5">
                            <i class="fa-solid fa-circle-info text-slate-400"></i>
                            <span>El pago se registra en la cuenta de la habitación.</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 pt-1">
                    <button type="submit" :disabled="!elegido" class="inline-flex items-center gap-2 bg-[#1e885a] hover:bg-[#176e48] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fa-solid fa-check text-xs"></i>
                        <span>Registrar check-in</span>
                    </button>
                    <a href="{{ route('habitaciones') }}" class="inline-flex items-center gap-2 bg-[#374754] hover:bg-[#293640] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors">
                        <i class="fa-solid fa-xmark text-xs"></i>
                        <span>Cancelar</span>
                    </a>
                </div>
            </form>
        @endif
    </div>
@endsection
