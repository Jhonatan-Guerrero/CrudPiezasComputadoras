@extends('layouts.app')

@section('title', 'Control de Computadoras')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/computadoras.css') }}">
@endpush

@section('content')

<div class="max-w-7xl mx-auto px-6 space-y-6">

    {{-- ENCABEZADO --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-white">Control de Computadoras</h1>
            <p class="text-slate-400 text-sm mt-1">
                Inventario general de computadoras gamer registradas en el sistema.
            </p>
        </div>

        <a href="{{ route('computadoras.create') }}"
            class="px-5 py-2.5 rounded-full text-white text-sm font-semibold
                  bg-gradient-to-r from-indigo-500 to-fuchsia-500 shadow-lg
                  shadow-indigo-500/40 hover:brightness-110 transition">
            + Nueva Computadora
        </a>
    </div>

    {{-- BUSCADOR --}}
    <form method="GET" action="{{ route('computadoras.index') }}"
        class="flex flex-col sm:flex-row gap-3">

        <div class="flex-1 flex items-center px-4 py-2 rounded-full glass-input">
            <span class="mr-3 text-slate-300">🔍</span>
            <input
                type="text"
                name="busqueda"
                value="{{ request('busqueda') }}"
                placeholder="Buscar computadora, procesador, GPU…"
                class="w-full bg-transparent border-none focus:ring-0
                       text-sm text-slate-100 placeholder-slate-400">
        </div>

        <button class="px-4 py-2 text-sm rounded-full border border-slate-600/50
                       bg-slate-800 hover:bg-slate-700 transition">
            Buscar
        </button>
    </form>

    {{-- TABLA --}}
    <div class="glass-card rounded-2xl overflow-hidden border border-white/10">
        <table class="w-full text-sm">
            <thead class="bg-slate-900/60 backdrop-blur-lg border-b border-slate-700/60">
                <tr class="text-left text-slate-300">
                    <th class="px-4 py-3">Nombre equipo</th>
                    <th class="px-4 py-3">Tarjeta madre</th>
                    <th class="px-4 py-3">Procesador</th>
                    <th class="px-4 py-3">RAM</th>
                    <th class="px-4 py-3">GPU</th>
                    <th class="px-4 py-3">Almacenamiento</th>
                    <th class="px-4 py-3">Sistema</th>
                    <th class="px-4 py-3">Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($computadoras as $pc)
                <tr class="odd:bg-slate-900/40 even:bg-slate-800/40
                               hover:bg-slate-900/70 transition border-b border-slate-800/60">

                    {{-- NOMBRE --}}
                    <td class="px-4 py-3 font-semibold text-slate-100">
                        {{ $pc->nombre_equipo ?? $pc->nombre }}
                    </td>


                    {{-- TARJETA MADRE --}}
                    <td class="px-4 py-3 text-slate-200">
                        {{-- OJO: si tu campo se llama diferente, cámbialo aquí --}}
                        {{ $pc->tarjeta_madre }}
                    </td>

                    {{-- PROCESADOR --}}
                    <td class="px-4 py-3">{{ $pc->procesador }}</td>

                    {{-- RAM --}}
                    <td class="px-4 py-3">{{ $pc->memoria_ram }} GB</td>

                    {{-- GPU --}}
                    <td class="px-4 py-3">{{ $pc->tarjeta_grafica }}</td>

                    {{-- ALMACENAMIENTO PRINCIPAL (y extra si quieres) --}}
                    <td class="px-4 py-3">
                        {{ $pc->almacenamiento_principal ?? $pc->almacenamiento }}
                        @if (!empty($pc->almacenamiento_secundario))
                        <div class="text-xs text-slate-400">
                            Extra: {{ $pc->almacenamiento_secundario }}
                        </div>
                        @endif
                    </td>

                    {{-- SISTEMA --}}
                    <td class="px-4 py-3">{{ $pc->sistema_operativo }}</td>

                    {{-- ACCIONES --}}
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">

                            {{-- Ver --}}
                            <a href="{{ route('computadoras.show', $pc) }}"
                                class="px-3 py-1.5 rounded-full text-xs font-semibold
                  bg-slate-800 text-sky-300 border border-sky-500/30
                  hover:bg-sky-500/10 hover:border-sky-400/60 transition">
                                Ver
                            </a>

                            {{-- Editar --}}
                            <a href="{{ route('computadoras.edit', $pc) }}"
                                class="px-3 py-1.5 rounded-full text-xs font-semibold
                  bg-slate-800 text-amber-300 border border-amber-500/30
                  hover:bg-amber-500/10 hover:border-amber-400/60 transition">
                                Editar
                            </a>

                            {{-- Eliminar --}}
                            <form action="{{ route('computadoras.destroy', $pc) }}"
                                method="POST"
                                onsubmit="return confirm('¿Seguro que deseas eliminar esta computadora?')"
                                class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-3 py-1.5 rounded-full text-xs font-semibold
                       bg-slate-800 text-rose-300 border border-rose-500/30
                       hover:bg-rose-500/10 hover:border-rose-400/60 transition">
                                    Eliminar
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="8" class="py-6 text-center text-slate-400 text-sm">
                        No hay computadoras registradas todavía.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- paginación si la usas --}}
        @if (method_exists($computadoras, 'links'))
        <div class="px-4 py-3 text-xs text-slate-400 border-t border-slate-800/70">
            {{ $computadoras->links() }}
        </div>
        @else
        <div class="px-4 py-3 text-xs text-slate-400 border-t border-slate-800/70">
            Mostrando página 1 de 1 (Total: {{ $computadoras->count() }} computadoras)
        </div>
        @endif
    </div>
</div>

@endsection
