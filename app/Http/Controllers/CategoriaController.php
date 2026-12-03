<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::get();

        return view('categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('categorias.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:activo,inactivo',
        ], [
            'estado.in' => 'El estado debe ser activo o inactivo.',
        ]);

        Categoria::create($validated);

        return redirect()->route('categorias.index')->with('correcto', 'Categoría creada correctamente.');
    }

    public function edit(int $id): View
    {
        $categoria = Categoria::findOrFail($id);

        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:activo,inactivo',
        ], [
            'estado.in' => 'El estado debe ser activo o inactivo.',
        ]);

        $categoria = Categoria::findOrFail($id);
        $categoria->update($validated);

        return redirect()->route('categorias.index')->with('correcto', 'Categoría actualizada correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Categoria::findOrFail($id)->delete();

        return redirect()->route('categorias.index')->with('correcto', 'Categoría eliminada correctamente.');
    }
}
