<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        $usuarios = Usuario::all();

        return view('usuarios.index', compact('usuarios'));
    }

    public function create(): View
    {
        return view('usuarios.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'dni' => 'required|digits:8|unique:usuarios,dni',
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'tipo' => 'required|in:Estudiante,Docente',
            'email' => 'required|email|max:255|unique:usuarios,email',
            'telefono' => 'nullable|string|max:255',
            'grado_seccion' => 'nullable|string|max:255',
            'foto_url' => 'nullable|url|max:255',
            'estado' => 'required|in:Activo,Sancionado',
        ]);

        $usuario = new Usuario;
        $usuario->dni = $request->dni;
        $usuario->nombres = $request->nombres;
        $usuario->apellidos = $request->apellidos;
        $usuario->tipo = $request->tipo;
        $usuario->email = $request->email;
        $usuario->telefono = $request->telefono;
        $usuario->grado_seccion = $request->grado_seccion;
        $usuario->foto_url = $request->foto_url;
        $usuario->estado = $request->estado;
        $usuario->save();

        return redirect()->route('usuarios.index')->with('correcto', 'Usuario creado correctamente.');
    }

    public function edit(int $id): View
    {
        $usuario = Usuario::findOrFail($id);

        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $usuario = Usuario::findOrFail($id);

        $request->validate([
            'dni' => 'required|digits:8|unique:usuarios,dni,'.$usuario->id,
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'tipo' => 'required|in:Estudiante,Docente',
            'email' => 'required|email|max:255|unique:usuarios,email,'.$usuario->id,
            'telefono' => 'nullable|string|max:255',
            'grado_seccion' => 'nullable|string|max:255',
            'foto_url' => 'nullable|url|max:255',
            'estado' => 'required|in:Activo,Sancionado',
        ]);

        $usuario->dni = $request->dni;
        $usuario->nombres = $request->nombres;
        $usuario->apellidos = $request->apellidos;
        $usuario->tipo = $request->tipo;
        $usuario->email = $request->email;
        $usuario->telefono = $request->telefono;
        $usuario->grado_seccion = $request->grado_seccion;
        $usuario->foto_url = $request->foto_url;
        $usuario->estado = $request->estado;
        $usuario->save();

        return redirect()->route('usuarios.index')->with('correcto', 'Usuario actualizado correctamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $usuario = Usuario::findOrFail($id);
        $usuario->delete();

        return redirect()->route('usuarios.index')->with('correcto', 'Usuario eliminado correctamente.');
    }
}
