@extends('layouts.app')

@section('title', 'Editar computadora')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/computadoras.css') }}">
@endpush

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-6">

    <div class="flex items-center justify-between gap-4 mb-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-100">
                Editar <span class="text-purple-400">Computadora</span>
            </h1>
            <p class="text-slate-400 text-sm mt-1">
                Modifica los datos de la computadora <span class="font-semibold">{{ $computadora->nombre_equipo }}</span>.
            </p>
        </div>

        <a href="{{ route('computadoras.show', $computadora) }}"
            class="px-4 py-2 rounded-full border border-slate-600/60
                  text-sm text-slate-100 bg-slate-900/70 hover:bg-slate-800 transition">
            ← Volver a la ficha
        </a>
    </div>

    <div class="detail-card rounded-3xl border border-white/10 p-6 sm:p-8">
        <form action="{{ route('computadoras.update', $computadora) }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div class="info-item">
                    <p class="info-label">Nombre del equipo</p>
                    <input type="text" name="nombre_equipo" required
                        value="{{ old('nombre_equipo', $computadora->nombre_equipo) }}"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('nombre_equipo')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="info-item">
                    <p class="info-label">Tarjeta madre</p>
                    <input type="text" name="tarjeta_madre" required
                        value="{{ old('tarjeta_madre', $computadora->tarjeta_madre) }}"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('tarjeta_madre')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="info-item">
                    <p class="info-label">Procesador</p>
                    <input type="text" name="procesador" required
                        value="{{ old('procesador', $computadora->procesador) }}"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('procesador')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="info-item">
                    <p class="info-label">Tarjeta gráfica (GPU) <span class="text-[10px] text-slate-500 normal-case">(opcional)</span></p>
                    <input type="text" name="tarjeta_grafica"
                        value="{{ old('tarjeta_grafica', $computadora->tarjeta_grafica) }}"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('tarjeta_grafica')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="info-item">
                    <p class="info-label">Memoria RAM</p>
                    <input type="text" name="memoria_ram" required
                        value="{{ old('memoria_ram', $computadora->memoria_ram) }}"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('memoria_ram')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="info-item">
                    <p class="info-label">Almacenamiento principal</p>
                    <input type="text" name="almacenamiento_principal" required
                        value="{{ old('almacenamiento_principal', $computadora->almacenamiento_principal) }}"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('almacenamiento_principal')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="info-item">
                    <p class="info-label">Almacenamiento secundario (opcional)</p>
                    <input type="text" name="almacenamiento_secundario"
                        value="{{ old('almacenamiento_secundario', $computadora->almacenamiento_secundario) }}"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('almacenamiento_secundario')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="info-item">
                    <p class="info-label">Fuente de poder (PSU)</p>
                    <input type="text" name="fuente_poder" required
                        value="{{ old('fuente_poder', $computadora->fuente_poder) }}"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('fuente_poder')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="info-item">
                    <p class="info-label">Gabinete</p>
                    <input type="text" name="gabinete"
                        value="{{ old('gabinete', $computadora->gabinete) }}"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('gabinete')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="info-item">
                    <p class="info-label">Refrigeración (opcional)</p>
                    <input type="text" name="refrigeracion"
                        value="{{ old('refrigeracion', $computadora->refrigeracion) }}"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('refrigeracion')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="info-item">
                    <p class="info-label">Sistema operativo</p>
                    <input type="text" name="sistema_operativo" required
                        value="{{ old('sistema_operativo', $computadora->sistema_operativo) }}"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('sistema_operativo')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="flex justify-end gap-4 pt-4">
                <a href="{{ route('computadoras.show', $computadora) }}"
                    class="px-5 py-2 rounded-xl bg-slate-700 hover:bg-slate-600
                          text-slate-200 text-sm">
                    Cancelar
                </a>

                <button type="submit"
                    class="px-6 py-2 rounded-xl bg-gradient-to-r from-indigo-500 to-fuchsia-500
                           text-white text-sm font-semibold shadow-lg shadow-indigo-500/40
                           hover:brightness-110 transition">
                    Guardar cambios
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
