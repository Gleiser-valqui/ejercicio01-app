<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\cliente;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = cliente::get();
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        try {
            $cliente = new cliente();
            $cliente->dni = $request->dni;
            $cliente->apellido = $request->apellido;
            $cliente->nombre = $request->nombre;
            $cliente->email = $request->email;
            $cliente->telefono = $request->telefono;
            $cliente->save();

            return redirect()->route('clientes')->with('correcto', 'Cliente guardado exitosamente');
        }catch(\Exception $e){
            return redirect()->route('clientes')->with('error', 'Error al crear el cliente: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $libro = cliente::find($id);
        return view('clientes.edit',compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        try {
            $cliente = new cliente();
            $cliente->dni = $request->dni;
            $cliente->apellido = $request->apellido;
            $cliente->nombre = $request->nombre;
            $cliente->email = $request->email;
            $cliente->telefono = $request->telefono;
            $cliente->save();

            return redirect()->route('clientes')->with('correcto', 'Cliente actualizado exitosamente');
        }catch(\Exception $e){
            return redirect()->route('clientes')->with('error', 'Error al actualizar el cliente: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $libro = cliente::find($id);
        $libro->delete();
        return redirect()->route('clientes')->with('correcto','cliente eliminado correctamente');
    }
}