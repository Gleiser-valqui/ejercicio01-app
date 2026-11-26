<?php

namespace App\Http\Controllers;

use App\Models\Autor;
use App\Models\Categoria;
use App\Models\Libro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LibroController extends Controller
{
    public function index(): View
    {
        $libros = Libro::with(['categoria', 'autores'])->get();

        return view('libros.index', compact('libros'));
    }

    public function create(): View
    {
        $autores = Autor::all();
        $categorias = Categoria::all();

        return view('libros.create', compact('autores', 'categorias'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'cod_sbn' => 'nullable|string|max:255|unique:libros,cod_sbn',
            'editorial' => 'nullable|string|max:255',
            'anio_publicacion' => 'nullable|integer|min:1000|max:9999',
            'autor_id' => 'required|exists:autores,id',
            'categoria_id' => 'required|exists:categorias,id',
            'cantidad_total' => 'required|integer|min:0',
            'cantidad_disponible' => 'required|integer|min:0|lte:cantidad_total',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:Disponible,Agotado',
        ]);

        DB::transaction(function () use ($request) {
            $libro = new Libro;
            $libro->titulo = $request->titulo;
            $libro->cod_sbn = $request->cod_sbn;
            $libro->editorial = $request->editorial;
            $libro->anio_publicacion = $request->anio_publicacion;
            $libro->categoria_id = $request->categoria_id;
            $libro->cantidad_total = $request->cantidad_total;
            $libro->cantidad_disponible = $request->cantidad_disponible;
            $libro->descripcion = $request->descripcion;
            $libro->estado = $request->estado;
            $libro->save();

            $libro->autores()->attach($request->autor_id);
        });

        return redirect()->route('libros.index')->with('correcto', 'Libro creado correctamente.');
    }

    public function edit(int $id): View
    {
        $libro = Libro::with('autores')->findOrFail($id);
        $autores = Autor::all();
        $categorias = Categoria::all();

        return view('libros.edit', compact('libro', 'autores', 'categorias'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $libro = Libro::findOrFail($id);

        $request->validate([
            'titulo' => 'required|string|max:255',
            'cod_sbn' => 'nullable|string|max:255|unique:libros,cod_sbn,'.$libro->id,
            'editorial' => 'nullable|string|max:255',
            'anio_publicacion' => 'nullable|integer|min:1000|max:9999',
            'autor_id' => 'required|exists:autores,id',
            'categoria_id' => 'required|exists:categorias,id',
            'cantidad_total' => 'required|integer|min:0',
            'cantidad_disponible' => 'required|integer|min:0|lte:cantidad_total',
            'descripcion' => 'nullable|string',
            'estado' => 'required|in:Disponible,Agotado',
        ]);

        DB::transaction(function () use ($request, $libro) {
            $libro->titulo = $request->titulo;
            $libro->cod_sbn = $request->cod_sbn;
            $libro->editorial = $request->editorial;
            $libro->anio_publicacion = $request->anio_publicacion;
            $libro->categoria_id = $request->categoria_id;
            $libro->cantidad_total = $request->cantidad_total;
            $libro->cantidad_disponible = $request->cantidad_disponible;
            $libro->descripcion = $request->descripcion;
            $libro->estado = $request->estado;
            $libro->save();

            $libro->autores()->sync([$request->autor_id]);
        });

        return redirect()->route('libros.index')->with('correcto', 'Libro actualizado correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $libro = Libro::findOrFail($id);
        $libro->delete();

        return redirect()->route('libros.index')->with('correcto', 'Libro eliminado correctamente.');
    }
}
