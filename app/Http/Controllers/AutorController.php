<?php

namespace App\Http\Controllers;

use App\Models\Autore;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AutorController extends Controller
{
    public function index(): View
    {
        $autores = Autore::get();

        return view('autor.index', compact('autores'));
    }

    public function create(): View
    {
        return view('autor.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'nacionalidad' => 'required|string|max:255',
            'biografia' => 'nullable|string',
        ]);

        Autore::create($validated);

        return redirect()->route('autores.index')->with('correcto', 'Autor creado correctamente.');
    }

    public function edit(int $id): View
    {
        $autor = Autore::findOrFail($id);

        return view('autor.edit', compact('autor'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'nacionalidad' => 'required|string|max:255',
            'biografia' => 'nullable|string',
        ]);

        $autor = Autore::findOrFail($id);
        $autor->update($validated);

        return redirect()->route('autores.index')->with('correcto', 'Autor actualizado correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Autore::findOrFail($id)->delete();

        return redirect()->route('autores.index')->with('correcto', 'Autor eliminado correctamente.');
    }
}
