<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pago->tipoComprobante() }} {{ $pago->codigoComprobante() }} · Hotel Simple</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 print:bg-white"
      x-data
      @if (request()->boolean('imprimir')) x-init="$nextTick(() => window.print())" @endif>
    @php
        $huesped = $estadia->huesped;
        $habitacion = $estadia->habitacion;
    @endphp
    <div class="max-w-xl mx-auto p-6 print:p-0">
        <div class="mb-4 flex items-center justify-between print:hidden">
            <a href="{{ route('pagos-facturas') }}" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-slate-900">
                <i class="fa-solid fa-arrow-left text-xs"></i>
                <span>Volver a pagos y facturas</span>
            </a>
            <button type="button" @click="window.print()" class="inline-flex items-center gap-2 bg-[#23323f] hover:bg-[#19242e] text-white font-semibold text-sm px-4 py-2 rounded-lg cursor-pointer">
                <i class="fa-solid fa-print text-xs"></i>
                <span>Imprimir</span>
            </button>
        </div>

        @if (session('exito'))
            <div class="mb-4 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 print:hidden">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('exito') }}</span>
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-xl p-8 shadow-2xs print:border-0 print:shadow-none">
            <div class="text-center mb-6">
                <div class="flex items-center justify-center gap-2 text-xl font-extrabold uppercase tracking-wide text-slate-900">
                    <i class="fa-solid fa-hotel"></i>
                    <span>Hotel Simple</span>
                </div>
                <div class="mt-3 text-sm font-semibold text-slate-700 uppercase">{{ $pago->tipoComprobante() }}</div>
                <div class="text-lg font-bold text-slate-900">{{ $pago->codigoComprobante() }}</div>
                <div class="text-xs text-slate-500 mt-1">Referencia interna del sistema</div>
            </div>

            <dl class="text-sm grid grid-cols-3 gap-y-2 mb-6">
                <dt class="text-slate-500">Fecha</dt>
                <dd class="col-span-2 text-slate-900">{{ $pago->fecha->format('d/m/Y') }}</dd>

                <dt class="text-slate-500">Cliente</dt>
                <dd class="col-span-2 text-slate-900">{{ $huesped->nombre_completo }}</dd>

                <dt class="text-slate-500">{{ $huesped->tipoDocumento() }}</dt>
                <dd class="col-span-2 text-slate-900">{{ $huesped->dni }}</dd>

                <dt class="text-slate-500">Habitación</dt>
                <dd class="col-span-2 text-slate-900">{{ $habitacion->numero }} · {{ $habitacion->tipo }}</dd>

                <dt class="text-slate-500">Estadía</dt>
                <dd class="col-span-2 text-slate-900">
                    {{ $estadia->fecha_ingreso->format('d/m/Y') }}
                    @if ($estadia->fecha_salida) al {{ $estadia->fecha_salida->format('d/m/Y') }} @else (en curso) @endif
                </dd>

                <dt class="text-slate-500">Medio de pago</dt>
                <dd class="col-span-2 text-slate-900">{{ $pago->metodo_pago }}</dd>
            </dl>

            <div class="border-t border-slate-200 pt-4 flex items-center justify-between">
                <span class="text-sm font-semibold text-slate-700">Monto pagado</span>
                <span class="text-2xl font-extrabold text-[#1e885a]">S/ {{ number_format($pago->monto, 2) }}</span>
            </div>

            <div class="mt-4 text-xs text-slate-500 space-y-0.5">
                <div class="flex justify-between"><span>Consumo total de la estadía</span><span>S/ {{ number_format($estadia->consumoTotal(), 2) }}</span></div>
                <div class="flex justify-between"><span>Total pagado a la fecha</span><span>S/ {{ number_format($estadia->pagado(), 2) }}</span></div>
                <div class="flex justify-between"><span>Saldo pendiente</span><span>S/ {{ number_format(max(0, $estadia->saldo()), 2) }}</span></div>
            </div>
        </div>
    </div>
</body>
</html>
