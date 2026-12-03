<?php

namespace App\Http\Controllers;

use App\Models\Devolucion;
use App\Models\Prestamo;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DevolucionController extends Controller
{
    public function index(): View
    {
        $devoluciones = Devolucion::with('prestamo.usuario')->get();

        return view('devoluciones.index', compact('devoluciones'));
    }

    public function create(): View
    {
        $prestamos = Prestamo::with('usuario')
            ->where('estado', 'pendiente')
            ->whereDoesntHave('devolucion')
            ->get();

        return view('devoluciones.create', compact('prestamos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'prestamo_id' => 'required|exists:prestamos,id',
            'fecha_devolucion' => 'required|date',
            'estado_libro' => 'required|string|max:30',
            'observaciones' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated): void {
            $prestamo = Prestamo::lockForUpdate()->findOrFail($validated['prestamo_id']);

            if ($prestamo->estado !== 'pendiente' || $prestamo->devolucion()->exists()) {
                throw ValidationException::withMessages([
                    'prestamo_id' => 'El préstamo ya fue devuelto o no está pendiente.',
                ]);
            }

            $prestamo->devolucion()->create(collect($validated)->except('prestamo_id')->all());
            $prestamo->update(['estado' => 'devuelto']);
        });

        return redirect()->route('devoluciones.index')->with('correcto', 'Devolución registrada correctamente.');
    }

    public function edit(int $id): View
    {
        $devolucion = Devolucion::findOrFail($id);

        return view('devoluciones.edit', compact('devolucion'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $devolucion = Devolucion::findOrFail($id);
        $validated = $request->validate([
            'fecha_devolucion' => 'required|date',
            'estado_libro' => 'required|string|max:30',
            'observaciones' => 'nullable|string',
        ]);

        $devolucion->update($validated);

        return redirect()->route('devoluciones.index')->with('correcto', 'Devolución actualizada correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        DB::transaction(function () use ($id): void {
            $devolucion = Devolucion::with('prestamo')->findOrFail($id);
            $devolucion->prestamo->update(['estado' => 'pendiente']);
            $devolucion->delete();
        });

        return redirect()->route('devoluciones.index')->with('correcto', 'Devolución eliminada correctamente.');
    }
}
