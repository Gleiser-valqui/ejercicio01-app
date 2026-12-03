<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Models\Sancion;
use App\Models\Usuario;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SancionController extends Controller
{
    public function index(): View
    {
        $sanciones = Sancion::with(['usuario', 'prestamo'])->get();

        return view('sanciones.index', compact('sanciones'));
    }

    public function create(): View
    {
        $usuarios = Usuario::get();
        $prestamos = Prestamo::get();

        return view('sanciones.create', compact('usuarios', 'prestamos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'prestamo_id' => 'nullable|exists:prestamos,id',
            'tipo' => 'required|string|max:255',
            'es_multa' => 'required|boolean',
            'monto' => 'required|numeric|min:0',
            'dias_suspension' => 'required|integer|min:0',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'motivo' => 'required|string',
            'estado' => 'required|in:activo,inactivo',
        ]);

        Sancion::create($validated);

        return redirect()->route('sanciones.index')->with('success', 'Sanción creada exitosamente.');
    }

    public function edit(int $id): View
    {
        $sancion = Sancion::findOrFail($id);
        $usuarios = Usuario::get();
        $prestamos = Prestamo::get();

        return view('sanciones.edit', compact('sancion', 'usuarios', 'prestamos'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $sancion = Sancion::findOrFail($id);
        $validated = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'prestamo_id' => 'nullable|exists:prestamos,id',
            'tipo' => 'required|string|max:255',
            'es_multa' => 'required|boolean',
            'monto' => 'required|numeric|min:0',
            'dias_suspension' => 'required|integer|min:0',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'motivo' => 'required|string',
            'estado' => 'required|in:activo,inactivo',
        ]);

        $sancion->update($validated);

        return redirect()->route('sanciones.index')->with('success', 'Sanción actualizada exitosamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Sancion::findOrFail($id)->delete();

        return redirect()->route('sanciones.index')->with('success', 'Sanción eliminada exitosamente.');
    }
}
