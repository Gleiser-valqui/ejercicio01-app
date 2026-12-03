<?php

namespace App\Http\Controllers;

use App\Models\Autore;
use App\Models\Categoria;
use App\Models\Libro;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LibroController extends Controller
{
    public function index(): View
    {
        $libros = Libro::with(['categoria', 'autores'])->get();

        return view('libros.index', compact('libros'));
    }

    public function create(): View
    {
        $autores = Autore::get();
        $categorias = Categoria::get();

        return view('libros.create', compact('autores', 'categorias'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'cod_sbn' => ['required', 'string', 'max:50', 'unique:libros,cod_sbn'],
            'editorial' => 'required|string|max:255',
            'anio_publicacion' => 'required|date',
            'autor_id' => 'required|exists:autores,id',
            'categoria_id' => 'required|exists:categorias,id',
            'cantidad_total' => 'required|integer|min:0',
            'cantidad_disponible' => 'required|integer|min:0|lte:cantidad_total',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:Disponible,Agotado',
        ]);

        DB::transaction(function () use ($validated): void {
            $libro = Libro::create(collect($validated)->except('autor_id')->all());
            $libro->autores()->sync([$validated['autor_id']]);
        });

        return redirect()->route('libros.index')->with('success', 'Libro creado exitosamente.');
    }

    public function edit(int $id): View
    {
        $libro = Libro::with('autores')->findOrFail($id);
        $autores = Autore::get();
        $categorias = Categoria::get();

        return view('libros.edit', compact('libro', 'autores', 'categorias'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $libro = Libro::findOrFail($id);
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'cod_sbn' => ['required', 'string', 'max:50', Rule::unique('libros', 'cod_sbn')->ignore($libro)],
            'editorial' => 'required|string|max:255',
            'anio_publicacion' => 'required|date',
            'autor_id' => 'required|exists:autores,id',
            'categoria_id' => 'required|exists:categorias,id',
            'cantidad_total' => 'required|integer|min:0',
            'cantidad_disponible' => 'required|integer|min:0|lte:cantidad_total',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:Disponible,Agotado',
        ]);

        DB::transaction(function () use ($libro, $validated): void {
            $libro->update(collect($validated)->except('autor_id')->all());
            $libro->autores()->sync([$validated['autor_id']]);
        });

        return redirect()->route('libros.index')->with('success', 'Libro actualizado exitosamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Libro::findOrFail($id)->delete();

        return redirect()->route('libros.index')->with('success', 'Libro eliminado exitosamente.');
    }
}
