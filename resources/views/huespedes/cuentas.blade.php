@extends('layouts.main')
@section('titulo', 'Cuenta de habitación '.$estadia->habitacion->numero.' · Hotel Simple')
@section('contenido')
    @php
        $habitacion = $estadia->habitacion;
        $huesped = $estadia->huesped;
        $abierta = $estadia->estaAbierta();
    @endphp
    <div class="min-h-screen p-4 mx-auto space-y-6">
        <!-- Título -->
        <h1 class="text-2xl md:text-3xl font-bold text-slate-900 flex items-center gap-3">
            <i class="fa-solid fa-file-invoice-dollar text-slate-700 text-2xl"></i>
            <span>Cuenta de habitación {{ $habitacion->numero }}</span>
        </h1>

        <!-- Ficha del huésped y habitación -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-2xs" x-data="{ ver: false }">
            <div class="text-base font-bold text-slate-900 flex flex-wrap items-center gap-2">
                <span>Habitación {{ $habitacion->numero }}</span>
                <span class="text-slate-400">·</span>
                <span>{{ $habitacion->tipo }}</span>
                <span class="text-slate-400">·</span>
                @if ($abierta)
                    <span class="inline-flex items-center gap-1.5 text-amber-700">
                        <i class="fa-solid fa-circle text-[8px] text-amber-500"></i>
                        <span>Ocupada</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-slate-600">
                        <i class="fa-solid fa-circle text-[8px] text-slate-400"></i>
                        <span>Estadía finalizada el {{ $estadia->fecha_salida->format('d/m/Y') }}</span>
                    </span>
                @endif
            </div>
            <div class="text-xs sm:text-sm text-slate-500 mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1">
                <span><i class="fa-solid fa-user mr-1 text-slate-400"></i>Huésped: {{ $huesped->nombre_completo }}</span>
                <span>|</span>
                <span>
                    <i class="fa-solid fa-id-card mr-1 text-slate-400"></i>{{ $huesped->tipoDocumento() }}:
                    <span x-show="!ver" class="tracking-widest">••••••••</span>
                    <span x-show="ver" x-cloak>{{ $huesped->dni }}</span>
                </span>
                <span>|</span>
                <span>
                    <i class="fa-solid fa-phone mr-1 text-slate-400"></i>Teléfono:
                    <span x-show="!ver" class="tracking-widest">•••••••••</span>
                    <span x-show="ver" x-cloak>{{ $huesped->telefono ?: '—' }}</span>
                </span>
                <button type="button" @click="ver = !ver" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 font-medium cursor-pointer">
                    <i class="fa-solid text-xs" :class="ver ? 'fa-eye-slash' : 'fa-eye'"></i>
                    <span x-text="ver ? 'Ocultar datos' : 'Mostrar datos'"></span>
                </button>
            </div>
            <div class="text-xs text-slate-500 mt-1.5">
                <i class="fa-solid fa-calendar-day mr-1 text-slate-400"></i>
                Ingreso: {{ $estadia->fecha_ingreso->format('d/m/Y') }} · {{ $estadia->noches() }} {{ $estadia->noches() === 1 ? 'noche' : 'noches' }}
            </div>
        </div>

        <!-- Resumen financiero (3 tarjetas) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-2xs">
                <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                    <span>Total consumos</span>
                    <i class="fa-solid fa-receipt text-blue-600"></i>
                </div>
                <div class="text-2xl md:text-3xl font-extrabold text-[#2563eb] mt-2">
                    S/ {{ number_format($consumo, 2) }}
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-2xs">
                <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                    <span>Pagado</span>
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                </div>
                <div class="text-2xl md:text-3xl font-extrabold text-[#1e885a] mt-2">
                    S/ {{ number_format($pagado, 2) }}
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-2xs">
                <div class="flex items-center justify-between text-xs font-medium text-slate-500">
                    <span>Saldo pendiente</span>
                    <i class="fa-solid fa-clock text-amber-600"></i>
                </div>
                <div class="text-2xl md:text-3xl font-extrabold text-[#d97706] mt-2">
                    S/ {{ number_format(max(0, $saldo), 2) }}
                </div>
            </div>
        </div>

        <!-- Movimientos de la habitación -->
        <div>
            <h2 class="text-lg font-bold text-slate-900 mb-3 flex items-center gap-2">
                <i class="fa-solid fa-list-ul text-slate-600 text-base"></i>
                <span>Movimientos de la habitación</span>
            </h2>

            <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-2xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#e8edf5] text-slate-700 font-semibold border-b border-slate-200">
                                <th class="py-3.5 px-5">Fecha</th>
                                <th class="py-3.5 px-5">Concepto</th>
                                <th class="py-3.5 px-5">Cantidad</th>
                                <th class="py-3.5 px-5">Importe</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @foreach ($movimientos as $movimiento)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="py-3.5 px-5 text-slate-500">{{ $movimiento['fecha']->format('d/m') }}</td>
                                    <td class="py-3.5 px-5">
                                        @if ($movimiento['es_pago'])
                                            <i class="fa-solid fa-money-bill-wave text-emerald-600 mr-1.5 text-xs"></i>
                                        @endif
                                        {{ $movimiento['concepto'] }}
                                    </td>
                                    <td class="py-3.5 px-5">{{ $movimiento['cantidad'] ?? '—' }}</td>
                                    <td class="py-3.5 px-5 font-medium {{ $movimiento['es_pago'] ? 'text-[#1e885a]' : 'text-slate-800' }}">
                                        {{ $movimiento['es_pago'] ? '− ' : '' }}S/ {{ number_format($movimiento['importe'], 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if ($abierta)
            <!-- Agregar servicio a esta habitación -->
            <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-2xs">
                <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-cart-plus text-blue-600"></i>
                    <span>Agregar servicio a esta habitación</span>
                </h2>

                <form action="{{ route('huespedes.cuentas.servicios', $estadia) }}" method="POST" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    @csrf
                    <div class="md:col-span-3">
                        <label class="block text-xs font-medium text-slate-500 mb-2">
                            Habitación destino
                        </label>
                        <div class="bg-[#e8edf5] border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm font-bold text-slate-900">
                            <i class="fa-solid fa-door-closed text-slate-500 mr-1.5"></i>
                            <span>{{ $habitacion->numero }} · {{ $huesped->nombre_completo }}</span>
                        </div>
                    </div>

                    <div class="md:col-span-5">
                        <label for="servicio_id" class="block text-xs font-medium text-slate-500 mb-2">
                            Busca y selecciona un servicio del catálogo
                        </label>
                        <select
                            id="servicio_id"
                            name="servicio_id"
                            required
                            class="w-full bg-white border-2 border-[#2563eb] rounded-lg px-3.5 py-2.5 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                        >
                            <option value="" @selected(! old('servicio_id')) disabled>Selecciona un servicio</option>
                            @foreach ($servicios as $servicio)
                                <option value="{{ $servicio->id }}" @selected((int) old('servicio_id') === $servicio->id)>
                                    {{ $servicio->nombre_servicio }} — S/ {{ number_format($servicio->precio, 2) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="cantidad" class="block text-xs font-medium text-slate-500 mb-2">
                            Cantidad
                        </label>
                        <input
                            type="number"
                            min="1"
                            max="99"
                            value="{{ old('cantidad', 1) }}"
                            id="cantidad"
                            name="cantidad"
                            required
                            class="w-full bg-white border border-slate-200 rounded-lg px-3.5 py-2.5 text-sm text-center text-slate-800 focus:outline-none focus:border-blue-600"
                        >
                    </div>

                    <div class="md:col-span-2">
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-[#3267b8] hover:bg-[#275396] text-white font-semibold text-sm px-4 py-2.5 rounded-lg transition-colors cursor-pointer">
                            <i class="fa-solid fa-plus text-xs"></i>
                            <span>Añadir a la cuenta</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Cobrar y registrar salida -->
            <div class="flex flex-wrap items-center justify-end gap-3">
                <a href="{{ route('pagos-facturas', ['estadia' => $estadia->id]) }}" class="inline-flex items-center gap-2 bg-[#1e885a] hover:bg-[#176e48] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors">
                    <i class="fa-solid fa-money-check-dollar text-xs"></i>
                    <span>Cobrar</span>
                </a>

                <form action="{{ route('huespedes.cuentas.salida', $estadia) }}" method="POST"
                      x-data
                      @submit="if (! confirm('¿Registrar la salida y liberar la habitación {{ $habitacion->numero }}?')) $event.preventDefault()">
                    @csrf
                    <button type="submit" @disabled($saldo > 0)
                            @if ($saldo > 0) title="Salda la cuenta antes de registrar la salida" @endif
                            class="inline-flex items-center gap-2 bg-[#374754] hover:bg-[#293640] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fa-solid fa-right-from-bracket text-xs"></i>
                        <span>Registrar salida</span>
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
