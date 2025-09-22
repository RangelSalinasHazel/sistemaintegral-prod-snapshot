<?php

namespace App\Http\Controllers;

use App\Models\Clientes;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientesController extends Controller
{
    public function __construct()
    {
        // Todo requiere login, EXCEPTO el alta pública del modal /alta-cliente
        $this->middleware('auth')->except(['storePublic']);
    }

    // -------- ADMIN --------

    public function index()
    {
        $clientes = Clientes::orderByDesc('id')->get();
        return view('modulos.clientes.clientes', compact('clientes'));
    }

    public function create()
    {
        return view('modulos.clientes.crear-clientes');
    }

    public function store(Request $request)
    {
        // Normaliza entradas comunes
        $request->merge([
            'email' => trim((string) $request->email),
        ]);

        $datos = $request->validate([
            'nombre'    => ['required','string','max:255'],
            'email'     => ['required','email','max:255','unique:clientes,email'],
            'telefono'  => ['required','string','max:255'],
            'direccion' => ['required','string','max:255'],
            // 'CURP'   => ['nullable','string','size:18'],
            'password'  => ['required','string','min:8','confirmed'],
        ]);

        unset($datos['password_confirmation']);

        // Asegura el rol
        $datos['rol'] = 'cliente';

        Clientes::create($datos); // El mutator encripta el password y el modelo genera "documento"

        return redirect('Clientes')->with('ClienteAgregado', 'OK');
    }

    public function edit($id_cliente)
    {
        $cliente = Clientes::findOrFail($id_cliente);
        return view('modulos.clientes.editar-cliente', compact('cliente'));
    }

    public function update(Request $request, $id_cliente)
    {
        $cliente = Clientes::findOrFail($id_cliente);

        // Normaliza
        $request->merge([
            'email' => trim((string) $request->email),
        ]);

        $datos = $request->validate([
            'nombre'    => ['required','string','max:255'],
            'email'     => ['required','email','max:255', Rule::unique('clientes','email')->ignore($cliente->id)],
            'telefono'  => ['required','string','max:255'],
            'direccion' => ['required','string','max:255'],
            // 'CURP'   => ['nullable','string','size:18'],
            'password'  => ['nullable','string','min:8','confirmed'], // opcional
        ]);

        if (empty($datos['password'])) {
            unset($datos['password']); // no tocar contraseña si viene vacía
        } else {
            unset($datos['password_confirmation']);
        }

        // Asegura rol por si acaso
        if (!isset($datos['rol']) && empty($cliente->rol)) {
            $datos['rol'] = 'cliente';
        }

        $cliente->update($datos);

        return redirect('Clientes')->with('ClienteActualizado', 'OK');
    }

    // -------- PÚBLICO (modal /alta-cliente) --------

    public function storePublic(Request $request)
    {
        // Normaliza
        $request->merge([
            'email' => trim((string) $request->email),
        ]);

        $datos = $request->validate([
            'nombre'    => ['required','string','max:255'],
            'email'     => ['required','email','max:255','unique:clientes,email'],
            'telefono'  => ['required','string','max:255'],
            'direccion' => ['required','string','max:255'],
            // 'CURP'   => ['nullable','string','size:18'],
            'password'  => ['required','string','min:8','confirmed'],
        ]);

        unset($datos['password_confirmation']);

        $datos['rol'] = 'cliente';

        Clientes::create($datos); // El modelo genera "documento"

        return redirect()->route('home')->with('ok','¡Registro de cliente exitoso!');
    }
}
