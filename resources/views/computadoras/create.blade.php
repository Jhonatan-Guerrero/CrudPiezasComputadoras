@extends('layouts.app')

@section('title', 'Nueva Computadora')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/computadoras.css') }}">
@endpush

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10 space-y-6">

    <div class="flex items-center justify-between gap-4 mb-4">
        <div>
            <h1 class="text-3xl font-bold text-slate-100">
                Nueva <span class="text-purple-400">Computadora</span>
            </h1>
            <p class="text-slate-400 text-sm mt-1">
                Registra una nueva computadora gamer con sus componentes principales.
            </p>
        </div>

        <a href="{{ route('computadoras.index') }}"
            class="px-4 py-2 rounded-full border border-slate-600/60
                  text-sm text-slate-100 bg-slate-900/70 hover:bg-slate-800 transition">
            ← Volver al listado
        </a>
    </div>

    <div class="detail-card rounded-3xl border border-white/10 p-6 sm:p-8">
        <form action="{{ route('computadoras.store') }}" method="POST" class="space-y-8">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- NOMBRE DEL EQUIPO (requerido) --}}
                <div>
                    <label class="block text-xs font-semibold tracking-[.18em] uppercase text-slate-400">
                        Nombre del equipo
                    </label>
                    <input type="text" name="nombre_equipo" required
                        value="{{ old('nombre_equipo') }}"
                        placeholder="Ej. Comadreja RTX Beast"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('nombre_equipo')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- TARJETA MADRE (requerido) --}}
                <div>
                    <label class="block text-xs font-semibold tracking-[.18em] uppercase text-slate-400">
                        Tarjeta madre
                    </label>
                    <input type="text" name="tarjeta_madre" required
                        value="{{ old('tarjeta_madre') }}"
                        placeholder="Ej. B550 Aorus Elite"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('tarjeta_madre')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PROCESADOR (requerido) --}}
                <div>
                    <label class="block text-xs font-semibold tracking-[.18em] uppercase text-slate-400">
                        Procesador
                    </label>
                    <input type="text" name="procesador" required
                        value="{{ old('procesador') }}"
                        placeholder="Ej. Ryzen 7 5800X"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('procesador')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- GPU (opcional) --}}
                <div>
                    <label class="block text-xs font-semibold tracking-[.18em] uppercase text-slate-400">
                        Tarjeta gráfica (GPU) <span class="text-[10px] text-slate-500 normal-case">(opcional)</span>
                    </label>
                    <input type="text" name="tarjeta_grafica"
                        value="{{ old('tarjeta_grafica') }}"
                        placeholder="Ej. RTX 4070 Ti Super"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('tarjeta_grafica')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- MEMORIA RAM (requerido) --}}
                <div>
                    <label class="block text-xs font-semibold tracking-[.18em] uppercase text-slate-400">
                        Memoria RAM
                    </label>
                    <input type="text" name="memoria_ram" required
                        value="{{ old('memoria_ram') }}"
                        placeholder="Ej. 32GB DDR4 3600MHz"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('memoria_ram')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ALMACENAMIENTO PRINCIPAL (requerido) --}}
                <div>
                    <label class="block text-xs font-semibold tracking-[.18em] uppercase text-slate-400">
                        Almacenamiento principal
                    </label>
                    <input type="text" name="almacenamiento_principal" required
                        value="{{ old('almacenamiento_principal') }}"
                        placeholder="Ej. SSD NVMe 1TB"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('almacenamiento_principal')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ALMACENAMIENTO SECUNDARIO (opcional) --}}
                <div>
                    <label class="block text-xs font-semibold tracking-[.18em] uppercase text-slate-400">
                        Almacenamiento secundario (opcional)
                    </label>
                    <input type="text" name="almacenamiento_secundario"
                        value="{{ old('almacenamiento_secundario') }}"
                        placeholder="Ej. HDD 2TB"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('almacenamiento_secundario')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- FUENTE DE PODER (requerido) --}}
                <div>
                    <label class="block text-xs font-semibold tracking-[.18em] uppercase text-slate-400">
                        Fuente de poder (PSU)
                    </label>
                    <input type="text" name="fuente_poder" required
                        value="{{ old('fuente_poder') }}"
                        placeholder="Ej. 750W 80+ Gold"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('fuente_poder')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- GABINETE (opcional) --}}
                <div>
                    <label class="block text-xs font-semibold tracking-[.18em] uppercase text-slate-400">
                        Gabinete
                    </label>
                    <input type="text" name="gabinete"
                        value="{{ old('gabinete') }}"
                        placeholder="Ej. Lian Li O11 Dynamic"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('gabinete')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- REFRIGERACIÓN (opcional) --}}
                <div>
                    <label class="block text-xs font-semibold tracking-[.18em] uppercase text-slate-400">
                        Refrigeración (opcional)
                    </label>
                    <input type="text" name="refrigeracion"
                        value="{{ old('refrigeracion') }}"
                        placeholder="Ej. Enfriamiento líquido 240mm"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('refrigeracion')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- SISTEMA OPERATIVO (requerido) --}}
                <div>
                    <label class="block text-xs font-semibold tracking-[.18em] uppercase text-slate-400">
                        Sistema operativo
                    </label>
                    <input type="text" name="sistema_operativo" required
                        value="{{ old('sistema_operativo') }}"
                        placeholder="Ej. Windows 11 Pro"
                        class="mt-1 w-full rounded-xl bg-slate-900/70 border border-slate-700/80
                               text-slate-100 text-sm px-3 py-2.5 focus:outline-none focus:ring-2
                               focus:ring-purple-500/70">
                    @error('sistema_operativo')
                    <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end gap-4 pt-4">
                <a href="{{ route('computadoras.index') }}"
                    class="px-5 py-2 rounded-xl bg-slate-700 hover:bg-slate-600
                          text-slate-200 text-sm">
                    Cancelar
                </a>

                <button type="submit"
                    class="px-6 py-2 rounded-xl bg-gradient-to-r from-indigo-500 to-fuchsia-500
                           text-white text-sm font-semibold shadow-lg shadow-indigo-500/40
                           hover:brightness-110 transition">
                    Guardar computadora
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
