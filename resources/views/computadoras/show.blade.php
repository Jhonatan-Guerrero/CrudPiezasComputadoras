@extends('layouts.app')

@section('title', $computadora->nombre . ' · Ficha técnica')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/computadoras.css') }}">
@endpush

@section('content')

<div class="max-w-5xl mx-auto px-6 space-y-8">

    {{-- HEADER FICHA --}}
    <div class="flex items-center justify-between gap-4">
        <div>
            {{-- NOMBRE DEL EQUIPO EN GRANDE --}}
            <h1 class="text-3xl font-bold text-white">
                {{ $computadora->nombre }}
            </h1>
            <p class="text-slate-400 text-sm mt-1">
                Ficha técnica completa del equipo.
            </p>
        </div>

        <a href="{{ route('computadoras.index') }}"
            class="px-4 py-2 rounded-full border border-slate-600/60
                  text-sm text-slate-100 bg-slate-900/70 hover:bg-slate-800 transition">
            ← Volver al listado
        </a>
    </div>

    {{-- CARD DETALLE --}}
    <section class="detail-card rounded-3xl border border-white/10 p-6 sm:p-8 space-y-6">

        {{-- SECCIÓN 1: CPU / RAM / BOARD / GPU / GABINETE / SO --}}
        <div class="section-block">
            <h2 class="section-title">Componentes principales</h2>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">

                <div class="info-item">
                    <p class="info-label">Procesador</p>
                    <p class="info-value">{{ $computadora->procesador }}</p>
                </div>

                <div class="info-item">
                    <p class="info-label">Tarjeta madre</p>
                    <p class="info-value">{{ $computadora->tarjeta_madre }}</p>
                </div>

                <div class="info-item">
                    <p class="info-label">Memoria RAM</p>
                    <p class="info-value">
                        {{ $computadora->memoria_ram}}
                        @if(!empty($computadora->velocidad_ram))
                        gb ddr {{ $computadora->velocidad_ram }}
                        @endif
                    </p>
                </div>

                <div class="info-item">
                    <p class="info-label">Tarjeta gráfica</p>
                    {{-- aquí cubrimos ambos posibles nombres de columna --}}
                    <p class="info-value">
                        {{ $computadora->tarjeta_grafica ?? $computadora->gpu }}
                    </p>
                </div>

                <div class="info-item">
                    <p class="info-label">Gabinete</p>
                    <p class="info-value">{{ $computadora->gabinete }}</p>
                </div>

                <div class="info-item">
                    <p class="info-label">Sistema operativo</p>
                    <p class="info-value">{{ $computadora->sistema_operativo }}</p>
                </div>

            </div>
        </div>

        {{-- SEPARADOR --}}
        <div class="divider-line"></div>

        {{-- SECCIÓN 2: ALMACENAMIENTO / FUENTE / REFRI --}}
        <div class="section-block">
            <h2 class="section-title">Almacenamiento y energía</h2>

            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <div class="info-item">
                    <p class="info-label">Almacenamiento principal</p>
                    <p class="info-value">{{ $computadora->almacenamiento_principal }}</p>
                </div>

                <div class="info-item">
                    <p class="info-label">Almacenamiento secundario</p>
                    <p class="info-value">
                        {{ $computadora->almacenamiento_secundario ?? '—' }}
                    </p>
                </div>

                <div class="info-item">
                    <p class="info-label">Fuente de poder</p>
                    <p class="info-value">{{ $computadora->fuente_poder }}</p>
                </div>

                <div class="info-item">
                    <p class="info-label">Refrigeración</p>
                    <p class="info-value">{{ $computadora->refrigeracion }}</p>
                </div>
            </div>
        </div>

        {{-- SEPARADOR --}}
        <div class="divider-line"></div>

        {{-- SECCIÓN 3: ACCIONES --}}
        <div class="flex flex-col sm:flex-row sm:justify-end gap-3 pt-2">
            <a href="{{ route('computadoras.edit', $computadora) }}"
                class="px-5 py-2.5 rounded-full text-sm font-semibold bg-amber-400 text-slate-900
                      hover:bg-amber-300 transition">
                Editar computadora
            </a>

            <form action="{{ route('computadoras.destroy', $computadora) }}"
                method="POST">
                @csrf
                @method('DELETE')
                <button type="submit"
                    onclick="return confirm('¿Seguro que deseas eliminar esta computadora?')"
                    class="px-5 py-2.5 rounded-full text-sm font-semibold bg-rose-500 text-white
                               hover:bg-rose-400 transition">
                    Eliminar
                </button>
            </form>
        </div>

    </section>

</div>
@endsection
