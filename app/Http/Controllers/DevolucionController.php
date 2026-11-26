<?php

namespace App\Http\Controllers;

use App\Models\Devolucion;
use App\Models\Prestamo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DevolucionController extends Controller
{
    public function index(): View
    {
        $devoluciones = Devolucion::all();

        return view('devoluciones.index', compact('devoluciones'));
    }

    public function create(): View
    {
        $prestamos = Prestamo::with('usuario')->get();

        return view('devoluciones.create', compact('prestamos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'prestamo_id' => 'required|exists:prestamos,id',
            'fecha_devolucion' => 'required|date',
            'estado_libro' => 'nullable|string|max:50',
            'observaciones' => 'nullable|string',
        ]);

        $devolucion = new Devolucion;
        $devolucion->prestamo_id = $request->prestamo_id;
        $devolucion->fecha_devolucion = $request->fecha_devolucion;
        $devolucion->estado_libro = $request->estado_libro;
        $devolucion->observaciones = $request->observaciones;
        $devolucion->save();

        return redirect()->route('devoluciones.index')->with('correcto', 'Devolución creada correctamente.');
    }

    public function edit(int $id): View
    {
        $devolucion = Devolucion::findOrFail($id);
        $prestamos = Prestamo::with('usuario')->get();

        return view('devoluciones.edit', compact('devolucion', 'prestamos'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'prestamo_id' => 'required|exists:prestamos,id',
            'fecha_devolucion' => 'required|date',
            'estado_libro' => 'nullable|string|max:50',
            'observaciones' => 'nullable|string',
        ]);

        $devolucion = Devolucion::findOrFail($id);
        $devolucion->prestamo_id = $request->prestamo_id;
        $devolucion->fecha_devolucion = $request->fecha_devolucion;
        $devolucion->estado_libro = $request->estado_libro;
        $devolucion->observaciones = $request->observaciones;
        $devolucion->save();

        return redirect()->route('devoluciones.index')->with('correcto', 'Devolución actualizada correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $devolucion = Devolucion::findOrFail($id);
        $devolucion->delete();

        return redirect()->route('devoluciones.index')->with('correcto', 'Devolución eliminada correctamente.');
    }
}
