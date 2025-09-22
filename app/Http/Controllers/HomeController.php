<?php

namespace App\Http\Controllers;

use App\Models\Productos;

class HomeController extends Controller
{
    /**
     * Home público.
     * Muestra algunos productos disponibles en la portada.
     */
    public function home()
    {
        $destacados = Productos::where('estado', 'Disponible')
            ->latest('id')
            ->take(6)
            ->get(['id', 'nombre', 'imagen', 'descripcion']);

        return view('home', compact('destacados'));
    }

    /**
     * Si tu scaffolding de Auth manda a /home, redirige al home público.
     * (Puedes eliminar este método si no usas /home.)
     */
    public function index()
    {
        return redirect()->route('home');
    }
}
