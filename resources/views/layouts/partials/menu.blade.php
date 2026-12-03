@php
    $enlace = fn (bool $activo) => 'hover:text-cyan-300 '.($activo ? 'text-cyan-300 font-semibold' : '');
@endphp
<nav class="text-white flex flex-col gap-5">
    <a href="{{ route('inicio') }}" class="{{ $enlace(request()->routeIs('inicio')) }}"><i class="fa-regular fa-house"></i> Inicio</a>
    <a href="{{ route('habitaciones') }}" class="{{ $enlace(request()->routeIs('habitaciones')) }}"><i class="fa-solid fa-door-open"></i> Habitaciones</a>
    <a href="{{ route('servicios') }}" class="{{ $enlace(request()->routeIs('servicios*')) }}"><i class="fa-solid fa-bell-concierge"></i> Servicios</a>
    <a href="{{ route('huespedes') }}" class="{{ $enlace(request()->routeIs('huespedes', 'huespedes.registrar', 'huespedes.edit', 'huespedes.cuentas*')) }}"><i class="fa-solid fa-user-group"></i> Huéspedes</a>
    <a href="{{ route('checkin') }}" class="{{ $enlace(request()->routeIs('checkin*')) }}"><i class="fa-solid fa-right-to-bracket"></i> Check-in</a>
    <a href="{{ route('checkout') }}" class="{{ $enlace(request()->routeIs('checkout')) }}"><i class="fa-solid fa-right-from-bracket"></i> Check-out</a>
    <a href="{{ route('pagos-facturas') }}" class="{{ $enlace(request()->routeIs('pagos-facturas', 'pagos.*')) }}"><i class="fa-solid fa-file-invoice-dollar"></i> Pagos y Facturas</a>
</nav>
