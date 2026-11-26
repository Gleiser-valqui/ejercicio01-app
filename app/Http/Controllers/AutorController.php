<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AutorController extends Controller
{
    public function index(): View
    {
        $autores = Autor::all();

        return view('autor.index', compact('autores'));
    }

    public function create(): View
    {
        return view('autor.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'nacionalidad' => 'nullable|string|max:255',
            'biografia' => 'nullable|string',
        ]);

        $autor = new Autor;
        $autor->nombre = $request->nombre;
        $autor->apellido = $request->apellido;
        $autor->nacionalidad = $request->nacionalidad;
        $autor->biografia = $request->biografia;
        $autor->save();

        return redirect()->route('autores.index')->with('correcto', 'Autor creado correctamente.');
    }

    public function edit(int $id): View
    {
        $autor = Autor::findOrFail($id);

        return view('autor.edit', compact('autor'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'nacionalidad' => 'nullable|string|max:255',
            'biografia' => 'nullable|string',
        ]);

        $autor = Autor::findOrFail($id);
        $autor->nombre = $request->nombre;
        $autor->apellido = $request->apellido;
        $autor->nacionalidad = $request->nacionalidad;
        $autor->biografia = $request->biografia;
        $autor->save();

        return redirect()->route('autores.index')->with('correcto', 'Autor actualizado correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $autor = Autor::findOrFail($id);
        $autor->delete();

        return redirect()->route('autores.index')->with('correcto', 'Autor eliminado correctamente.');
    }
}
