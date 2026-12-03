@extends('layouts.main')
@php $editando = $huesped->exists; @endphp
@section('titulo', ($editando ? 'Editar huésped' : 'Registrar huésped').' · Hotel Simple')
@section('contenido')
    <div class="min-h-screen p-4 mx-auto">
        <!-- Encabezado -->
        <div class="mb-6">
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900 flex items-center gap-3">
                <i class="fa-solid {{ $editando ? 'fa-user-pen' : 'fa-user-plus' }} text-slate-700 text-2xl"></i>
                <span>{{ $editando ? 'Editar huésped' : 'Registrar huésped' }}</span>
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                El DNI o RUC identifica de forma única al huésped: no se puede repetir ni reemplazar a uno ya registrado.
            </p>
        </div>

        <form action="{{ $editando ? route('huespedes.update', $huesped) : route('huespedes.store') }}" method="POST" class="space-y-6">
            @csrf
            @if ($editando)
                @method('PUT')
            @endif

            <div class="bg-white border border-slate-200 rounded-xl p-6 shadow-2xs">
                <h2 class="text-base font-bold text-slate-900 mb-5 flex items-center gap-2">
                    <i class="fa-solid fa-address-card text-slate-600"></i>
                    <span>Datos del huésped</span>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="nombre_completo" class="block text-xs font-medium text-slate-500 mb-2">Nombre completo</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <i class="fa-solid fa-user text-xs"></i>
                            </span>
                            <input type="text" id="nombre_completo" name="nombre_completo"
                                   value="{{ old('nombre_completo', $huesped->nombre_completo) }}"
                                   required maxlength="255" placeholder="Nombres y apellidos"
                                   class="w-full bg-white border border-slate-200 rounded-lg pl-9 pr-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div>
                        <label for="dni" class="block text-xs font-medium text-slate-500 mb-2">DNI o RUC</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <i class="fa-solid fa-id-card text-xs"></i>
                            </span>
                            <input type="text" id="dni" name="dni"
                                   value="{{ old('dni', $huesped->dni) }}"
                                   required inputmode="numeric" maxlength="11" pattern="(\d{8}|\d{11})"
                                   title="DNI de 8 dígitos o RUC de 11 dígitos" placeholder="DNI (8) o RUC (11)"
                                   class="w-full bg-white border border-slate-200 rounded-lg pl-9 pr-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div>
                        <label for="telefono" class="block text-xs font-medium text-slate-500 mb-2">Número de teléfono</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                                <i class="fa-solid fa-phone text-xs"></i>
                            </span>
                            <input type="text" id="telefono" name="telefono"
                                   value="{{ old('telefono', $huesped->telefono) }}"
                                   maxlength="20" placeholder="Teléfono de contacto"
                                   class="w-full bg-white border border-slate-200 rounded-lg pl-9 pr-3.5 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none focus:border-blue-600">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 pt-1">
                <button type="submit" class="inline-flex items-center gap-2 bg-[#1e885a] hover:bg-[#176e48] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors cursor-pointer">
                    <i class="fa-solid fa-check text-xs"></i>
                    <span>{{ $editando ? 'Guardar cambios' : 'Registrar huésped' }}</span>
                </button>
                <a href="{{ route('huespedes') }}" class="inline-flex items-center gap-2 bg-[#374754] hover:bg-[#293640] text-white font-semibold text-sm px-5 py-2.5 rounded-lg transition-colors">
                    <i class="fa-solid fa-xmark text-xs"></i>
                    <span>Cancelar</span>
                </a>
            </div>
        </form>
    </div>
@endsection
