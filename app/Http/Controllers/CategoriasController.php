<?php

namespace App\Http\Controllers;

use App\Models\Categorias;
use Illuminate\Http\Request;

class CategoriasController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }

    public function index()
    {
        $categorias = Categorias::where('estado', 1)->get();
        return view('modulos.productos.categorias', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        Categorias::create([
            'nombre' => $request->nombre,
            'estado' => 1
        ]);

        return redirect('Categorias')->with('CategoriaAgregada', 'OK');
    }

    public function update(Request $request, $id_categoria)
    {
        $request->validate([
            'nombre' => 'required|string|max:255'
        ]);

        $categoria = Categorias::findOrFail($id_categoria);
        $categoria->update([
            'nombre' => $request->nombre
        ]);

        return redirect('Categorias')->with('CategoriaEditada', 'OK');
    }

    public function destroy($id_categoria)
    {
        $categoria = Categorias::findOrFail($id_categoria);
        $categoria->update(['estado' => 0]);

        return redirect('Categorias')->with('CategoriaEliminada', 'OK');
    }
}
