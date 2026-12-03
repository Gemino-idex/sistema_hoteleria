@extends('layouts.main')
@section('titulo', 'Check-out · Hotel Simple')
@section('contenido')
    <div class="min-h-screen p-4 mx-auto">
        <!-- Encabezado -->
        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900 flex items-center gap-3">
                <i class="fa-solid fa-right-from-bracket text-slate-700 text-2xl"></i>
                <span>Check-out</span>
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Registra la salida de las habitaciones ocupadas. La cuenta debe estar saldada para liberar la habitación.
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-2xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#e8edf5] text-slate-700 font-semibold border-b border-slate-200">
                            <th class="py-3.5 px-5">Habitación</th>
                            <th class="py-3.5 px-5">Huésped</th>
                            <th class="py-3.5 px-5">Ingreso</th>
                            <th class="py-3.5 px-5">Noches</th>
                            <th class="py-3.5 px-5">Consumo</th>
                            <th class="py-3.5 px-5">Saldo pendiente</th>
                            <th class="py-3.5 px-5">Acción</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($estadias as $estadia)
                            @php $saldo = max(0, $estadia->saldo()); @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-4 px-5 font-medium text-slate-900">{{ $estadia->habitacion->numero }} · {{ $estadia->habitacion->tipo }}</td>
                                <td class="py-4 px-5">{{ $estadia->huesped->nombre_completo }}</td>
                                <td class="py-4 px-5 text-slate-500">{{ $estadia->fecha_ingreso->format('d/m/Y') }}</td>
                                <td class="py-4 px-5">{{ $estadia->noches() }}</td>
                                <td class="py-4 px-5">S/ {{ number_format($estadia->consumoTotal(), 2) }}</td>
                                <td class="py-4 px-5 font-medium {{ $saldo > 0 ? 'text-[#d97706]' : 'text-emerald-700' }}">S/ {{ number_format($saldo, 2) }}</td>
                                <td class="py-4 px-5">
                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                                        <a href="{{ route('huespedes.cuentas', $estadia) }}" class="inline-flex items-center gap-1.5 text-blue-600 hover:text-blue-800 font-medium">
                                            <i class="fa-solid fa-folder-open text-xs"></i>
                                            <span>Ver cuenta</span>
                                        </a>

                                        @if ($saldo > 0)
                                            <a href="{{ route('pagos-facturas', ['estadia' => $estadia->id]) }}" class="inline-flex items-center gap-1.5 bg-[#1e885a] hover:bg-[#176e48] text-white font-semibold text-xs px-3 py-1.5 rounded-lg transition-colors">
                                                <i class="fa-solid fa-money-check-dollar text-xs"></i>
                                                <span>Cobrar</span>
                                            </a>
                                        @else
                                            <form action="{{ route('huespedes.cuentas.salida', $estadia) }}" method="POST" x-data
                                                  @submit="if (! confirm('¿Registrar la salida y liberar la habitación {{ $estadia->habitacion->numero }}?')) $event.preventDefault()">
                                                @csrf
                                                <button type="submit" class="inline-flex items-center gap-1.5 bg-[#374754] hover:bg-[#293640] text-white font-semibold text-xs px-3 py-1.5 rounded-lg transition-colors cursor-pointer">
                                                    <i class="fa-solid fa-right-from-bracket text-xs"></i>
                                                    <span>Registrar salida</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 px-5 text-center text-slate-500">No hay habitaciones ocupadas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
