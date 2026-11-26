<?php

namespace App\Http\Controllers;

use App\Models\DetallePrestamo;
use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PrestamoController extends Controller
{
    public function index(): View
    {
        $prestamos = Prestamo::with(['usuario', 'detalles.libro'])->get();

        return view('prestamos.index', compact('prestamos'));
    }

    public function create(): View
    {
        $usuarios = Usuario::all();
        $libros = Libro::all();

        return view('prestamos.create', compact('usuarios', 'libros'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'libro_id' => 'required|exists:libros,id',
            'fecha_prestamo' => 'required|date',
            'fecha_vencimiento' => 'required|date|after_or_equal:fecha_prestamo',
            'estado' => 'required|in:activo,devuelto,retrasado',
            'observaciones' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $prestamo = new Prestamo;
            $prestamo->usuario_id = $request->usuario_id;
            $prestamo->fecha_prestamo = $request->fecha_prestamo;
            $prestamo->fecha_vencimiento = $request->fecha_vencimiento;
            $prestamo->estado = $request->estado;
            $prestamo->observaciones = $request->observaciones;
            $prestamo->save();

            $detalle = new DetallePrestamo;
            $detalle->prestamo_id = $prestamo->id;
            $detalle->libro_id = $request->libro_id;
            $detalle->cantidad = 1;
            $detalle->save();
        });

        return redirect()->route('prestamos.index')->with('correcto', 'Préstamo creado correctamente.');
    }

    public function edit(int $id): View
    {
        $prestamo = Prestamo::with('detalles')->findOrFail($id);
        $usuarios = Usuario::all();
        $libros = Libro::all();

        return view('prestamos.edit', compact('prestamo', 'usuarios', 'libros'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $prestamo = Prestamo::findOrFail($id);

        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'libro_id' => 'required|exists:libros,id',
            'fecha_prestamo' => 'required|date',
            'fecha_vencimiento' => 'required|date|after_or_equal:fecha_prestamo',
            'estado' => 'required|in:activo,devuelto,retrasado',
            'observaciones' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request, $prestamo) {
            $prestamo->usuario_id = $request->usuario_id;
            $prestamo->fecha_prestamo = $request->fecha_prestamo;
            $prestamo->fecha_vencimiento = $request->fecha_vencimiento;
            $prestamo->estado = $request->estado;
            $prestamo->observaciones = $request->observaciones;
            $prestamo->save();

            $prestamo->detalles()->delete();

            $detalle = new DetallePrestamo;
            $detalle->prestamo_id = $prestamo->id;
            $detalle->libro_id = $request->libro_id;
            $detalle->cantidad = 1;
            $detalle->save();
        });

        return redirect()->route('prestamos.index')->with('correcto', 'Préstamo actualizado correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $prestamo = Prestamo::findOrFail($id);
        $prestamo->delete();

        return redirect()->route('prestamos.index')->with('correcto', 'Préstamo eliminado correctamente.');
    }
}
