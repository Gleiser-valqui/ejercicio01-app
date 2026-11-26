<?php

namespace App\Http\Controllers;

use App\Models\Prestamo;
use App\Models\Sancion;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SancionController extends Controller
{
    public function index(): View
    {
        $sanciones = Sancion::with('usuario')->get();

        return view('sanciones.index', compact('sanciones'));
    }

    public function create(): View
    {
        $usuarios = Usuario::all();
        $prestamos = Prestamo::all();

        return view('sanciones.create', compact('usuarios', 'prestamos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'prestamo_id' => 'nullable|exists:prestamos,id',
            'tipo' => 'required|in:Multa,Suspensión,Amonestación',
            'es_multa' => 'nullable|boolean',
            'monto' => 'required|numeric|min:0',
            'dias_suspension' => 'required|integer|min:0',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'motivo' => 'required|string',
            'estado' => 'required|in:Activa,Pagada,Cumplida',
        ]);

        $sancion = new Sancion;
        $sancion->usuario_id = $request->usuario_id;
        $sancion->prestamo_id = $request->prestamo_id;
        $sancion->tipo = $request->tipo;
        $sancion->es_multa = $request->es_multa ? 1 : 0;
        $sancion->monto = $request->monto;
        $sancion->dias_suspension = $request->dias_suspension;
        $sancion->fecha_inicio = $request->fecha_inicio;
        $sancion->fecha_fin = $request->fecha_fin;
        $sancion->motivo = $request->motivo;
        $sancion->estado = $request->estado;
        $sancion->save();

        return redirect()->route('sanciones.index')->with('correcto', 'Sanción registrada correctamente.');
    }

    public function edit(int $id): View
    {
        $sancion = Sancion::findOrFail($id);
        $usuarios = Usuario::all();
        $prestamos = Prestamo::all();

        return view('sanciones.edit', compact('sancion', 'usuarios', 'prestamos'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $sancion = Sancion::findOrFail($id);

        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'prestamo_id' => 'nullable|exists:prestamos,id',
            'tipo' => 'required|in:Multa,Suspensión,Amonestación',
            'es_multa' => 'nullable|boolean',
            'monto' => 'required|numeric|min:0',
            'dias_suspension' => 'required|integer|min:0',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
            'motivo' => 'required|string',
            'estado' => 'required|in:Activa,Pagada,Cumplida',
        ]);

        $sancion->usuario_id = $request->usuario_id;
        $sancion->prestamo_id = $request->prestamo_id;
        $sancion->tipo = $request->tipo;
        $sancion->es_multa = $request->es_multa ? 1 : 0;
        $sancion->monto = $request->monto;
        $sancion->dias_suspension = $request->dias_suspension;
        $sancion->fecha_inicio = $request->fecha_inicio;
        $sancion->fecha_fin = $request->fecha_fin;
        $sancion->motivo = $request->motivo;
        $sancion->estado = $request->estado;
        $sancion->save();

        return redirect()->route('sanciones.index')->with('correcto', 'Sanción actualizada correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $sancion = Sancion::findOrFail($id);
        $sancion->delete();

        return redirect()->route('sanciones.index')->with('correcto', 'Sanción eliminada correctamente.');
    }
}
