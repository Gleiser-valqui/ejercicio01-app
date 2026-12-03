<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\Usuario;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrestamoController extends Controller
{
    public function index(): View
    {
        $prestamos = Prestamo::with(['usuario', 'detalles.libro'])->get();

        return view('prestamos.index', compact('prestamos'));
    }

    public function create(): View
    {
        $libros = Libro::with(['categoria', 'autores'])->get();
        $usuarios = Usuario::get();

        return view('prestamos.create', compact('usuarios', 'libros'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'fecha_prestamo' => 'required|date',
            'fecha_vencimiento' => 'required|date|after_or_equal:fecha_prestamo',
            'estado' => 'required|in:pendiente,devuelto',
            'libros' => 'required|array|min:1',
            'libros.*' => 'required|distinct|exists:libros,id',
        ]);

        DB::transaction(function () use ($validated): void {
            $prestamo = Prestamo::create(collect($validated)->except('libros')->all());
            $prestamo->libros()->sync($validated['libros']);
        });

        return redirect()->route('prestamos.index')->with('success', 'Préstamo creado exitosamente.');
    }

    public function edit(int $id): View
    {
        $prestamo = Prestamo::with(['detalles.libro'])->findOrFail($id);
        $libros = Libro::with(['categoria', 'autores'])->get();
        $usuarios = Usuario::get();

        return view('prestamos.edit', compact('prestamo', 'libros', 'usuarios'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $prestamo = Prestamo::findOrFail($id);
        $validated = $request->validate([
            'usuario_id' => 'required|exists:usuarios,id',
            'fecha_prestamo' => 'required|date',
            'fecha_vencimiento' => 'required|date|after_or_equal:fecha_prestamo',
            'estado' => 'required|in:pendiente,devuelto',
            'libros' => 'required|array|min:1',
            'libros.*' => 'required|distinct|exists:libros,id',
        ]);

        DB::transaction(function () use ($prestamo, $validated): void {
            $prestamo->update(collect($validated)->except('libros')->all());
            $prestamo->libros()->sync($validated['libros']);
        });

        return redirect()->route('prestamos.index')->with('success', 'Préstamo actualizado exitosamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Prestamo::findOrFail($id)->delete();

        return redirect()->route('prestamos.index')->with('success', 'Préstamo eliminado exitosamente.');
    }
}
