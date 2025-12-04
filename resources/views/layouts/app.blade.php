<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel de Administración')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/computadoras.css') }}">



    {{-- Extra CSS por vista --}}
    @stack('styles')
</head>

<body class="bg-slate-950 text-slate-100 min-h-screen">

    {{-- HEADER GLOBAL --}}
    <header class="bg-slate-900/80 border-b border-slate-700/60 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-fuchsia-500
                            flex items-center justify-center text-lg font-bold">
                    C
                </div>

                <div>
                    <p class="text-xs tracking-widest text-slate-300">COMADREJA COMPUTERS</p>
                    <p class="text-sm text-slate-400 -mt-1">Panel de Administración</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-slate-700 flex items-center justify-center">
                    <span class="text-sm font-semibold">AU</span>
                </div>
                <span class="text-slate-300 text-sm">Admin Usuario</span>
            </div>

        </div>
    </header>

    {{-- CONTENIDO PRINCIPAL --}}
    <main class="py-10">
        @yield('content')
    </main>

</body>

</html>
