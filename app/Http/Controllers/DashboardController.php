<?php

namespace App\Http\Controllers;

use App\Models\Libro;
use App\Models\Prestamo;
use App\Models\Usuario;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        // 1. Contadores principales para las tarjetas
        $totalLibros = Libro::count();
        $totalUsuarios = Usuario::count();
        $prestamosHoy = Prestamo::whereDate('created_at', today())->count();
        $pendientes = Prestamo::where('estado', 'pendiente')->count();

        // 2. Listados recientes
        $ultimosLibros = Libro::with('autores')->latest('id')->take(4)->get();
        $ultimosPrestamos = Prestamo::with(['usuario', 'detalles.libro'])
            ->latest('prestamos.id')
            ->take(5)
            ->get();

        // 3. Retornar la vista 'dashboard' con las variables
        return view('dashboard.dashboard', compact(
            'totalLibros',
            'totalUsuarios',
            'prestamosHoy',
            'pendientes',
            'ultimosLibros',
            'ultimosPrestamos'
        ));
    }
}
