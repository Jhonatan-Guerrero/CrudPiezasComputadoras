<?php

namespace App\Http\Controllers;

use App\Models\Computadora;
use Illuminate\Http\Request;

class ComputadoraController extends Controller
{
    public function index(Request $request)
    {
        $query = Computadora::query();

        if ($request->filled('busqueda')) {
            $busqueda = $request->busqueda;

            $query->where(function ($q) use ($busqueda) {
                $q->where('nombre_equipo', 'like', "%{$busqueda}%")
                    ->orWhere('procesador', 'like', "%{$busqueda}%")
                    ->orWhere('tarjeta_madre', 'like', "%{$busqueda}%")
                    ->orWhere('tarjeta_grafica', 'like', "%{$busqueda}%");
            });
        }

        $computadoras = $query->orderBy('id', 'desc')->get();

        return view('computadoras.index', compact('computadoras'));
    }

    public function create()
    {
        return view('computadoras.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'nombre_equipo' => 'required|string|max:255',
            'procesador' => 'required|string|max:255',
            'tarjeta_madre' => 'required|string|max:255',
            'memoria_ram' => 'required|string|max:255',

            // GPU YA NO ES OBLIGATORIA
            'tarjeta_grafica' => 'nullable|string|max:255',

            'almacenamiento_principal' => 'required|string|max:255',
            'fuente_poder' => 'required|string|max:255',
            'sistema_operativo' => 'required|string|max:255',

            // Campos opcionales
            'almacenamiento_secundario' => 'nullable|string|max:255',
            'refrigeracion' => 'nullable|string|max:255',
            'gabinete' => 'nullable|string|max:255',
        ]);

        Computadora::create($request->all());

        return redirect()->route('computadoras.index')
            ->with('success', 'Computadora registrada correctamente');
    }


    public function show(Computadora $computadora)
    {
        return view('computadoras.show', compact('computadora'));
    }

    public function edit(Computadora $computadora)
    {
        return view('computadoras.edit', compact('computadora'));
    }

    public function update(Request $request, Computadora $computadora)
    {
        $request->validate([
            'nombre_equipo' => 'required|string|max:255',
            'procesador' => 'required|string|max:255',
            'tarjeta_madre' => 'required|string|max:255',
            'memoria_ram' => 'required|string|max:255',

            // GPU OPCIONAL
            'tarjeta_grafica' => 'nullable|string|max:255',

            'almacenamiento_principal' => 'required|string|max:255',
            'fuente_poder' => 'required|string|max:255',
            'sistema_operativo' => 'required|string|max:255',

            // Opcionales
            'almacenamiento_secundario' => 'nullable|string|max:255',
            'refrigeracion' => 'nullable|string|max:255',
            'gabinete' => 'nullable|string|max:255',
        ]);

        $computadora->update($request->all());

        return redirect()->route('computadoras.index')
            ->with('success', 'Computadora actualizada correctamente');
    }

    public function destroy(Computadora $computadora)
    {
        $computadora->delete();

        return redirect()
            ->route('computadoras.index')
            ->with('success', 'Computadora eliminada correctamente.');
    }
}
