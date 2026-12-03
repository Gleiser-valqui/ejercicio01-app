<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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
        $validated = $request->validate([
            'dni' => 'required|digits:8|unique:usuarios,dni',
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'tipo' => 'required|in:Estudiante,Docente',
            'email' => 'required|email|max:255|unique:usuarios,email',
            'telefono' => 'nullable|string|max:20',
            'grado_seccion' => 'nullable|string|max:50',
            'foto_url' => 'nullable|url',
            'estado' => 'required|in:Activo,Sancionado',
        ]);

        Usuario::create($validated);

        return redirect()->route('usuarios.index')->with('success', 'Usuario creado exitosamente.');
    }

    public function edit(int $id): View
    {
        $usuario = Usuario::findOrFail($id);

        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $usuario = Usuario::findOrFail($id);
        $validated = $request->validate([
            'dni' => ['required', 'digits:8', Rule::unique('usuarios', 'dni')->ignore($usuario)],
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'tipo' => 'required|in:Estudiante,Docente',
            'email' => ['required', 'email', 'max:255', Rule::unique('usuarios', 'email')->ignore($usuario)],
            'telefono' => 'nullable|string|max:20',
            'grado_seccion' => 'nullable|string|max:50',
            'foto_url' => 'nullable|url',
            'estado' => 'required|in:Activo,Sancionado',
        ]);

        $usuario->update($validated);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado exitosamente.');
    }

    public function destroy(int $id): RedirectResponse
    {
        Usuario::findOrFail($id)->delete();

        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado exitosamente.');
    }
}
