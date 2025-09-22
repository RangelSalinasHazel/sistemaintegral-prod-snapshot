<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ajustes; // si tus opciones viven aquí

class OpcionesController extends Controller
{
    public function index()
    {
        // Carga el registro de opciones (ajustes)
        $ajustes = Ajustes::find(1); // ajusta si usas otro storage
        return view('modulos.opciones.opciones', compact('ajustes'));
    }

    public function guardar(Request $request)
    {
        // Valida lo que realmente tengas en tu formulario
        $data = $request->validate([
            'moneda'        => 'nullable|string|max:5',
            'telefono'      => 'nullable|string|max:50',
            'direccion'     => 'nullable|string|max:255',
            'zona_horaria'  => 'nullable|string|max:64',
            // ... añade aquí todos tus campos de opciones
        ]);

        $ajustes = Ajustes::firstOrCreate(['id' => 1]);
        $ajustes->fill($data)->save();

        return redirect()
            ->route('opciones.index')
            ->with('success', 'Opciones actualizadas correctamente');
    }
}
