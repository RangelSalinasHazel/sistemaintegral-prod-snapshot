<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Ajustes;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UsersController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }

    /* ===== Helpers ===== */
    private function isAdminUser(): bool
    {
        $rol = strtolower(auth()->user()->rol ?? '');
        return in_array($rol, ['admin','administrador']);
    }

    private function mapRol(string $rol): string
    {
        $r = strtolower($rol);
        if (in_array($r, ['admin','administrador']))  return 'Administrador';
        if (in_array($r, ['vendedor']))               return 'Vendedor';
        return $rol; // fallback
    }

    public function Ajustes()
    {
        // Asegura que exista el registro 1
        $ajustes = Ajustes::firstOrCreate(['id' => 1], [
            'telefono' => null,
            'direccion' => null,
            'moneda' => 'MXN',
            'zona_horaria' => 'America/Mexico_City',
            'logo' => null,
        ]);

        return view('modulos.inicio', compact('ajustes'));
    }

    public function ActualizarAjustes(Request $request)
    {
        // Validación básica
        $request->validate([
            'logo'         => ['nullable','image','mimes:jpg,jpeg,png,webp,svg','max:4096'],
            'telefono'     => ['nullable','string','max:30'],
            'direccion'    => ['nullable','string','max:255'],
            'moneda'       => ['nullable','string','max:6'],
            'zona_horaria' => ['nullable','string','max:60'],
        ]);

        $ajustes = Ajustes::firstOrCreate(['id' => 1]);

        // Campos de texto
        $ajustes->telefono     = $request->input('telefono');
        $ajustes->direccion    = $request->input('direccion');
        $ajustes->moneda       = $request->input('moneda') ?: 'MXN';
        $ajustes->zona_horaria = $request->input('zona_horaria') ?: 'America/Mexico_City';

        // Logo: borra anterior y guarda nuevo en disco 'public'
        if ($request->hasFile('logo')) {
            if (!empty($ajustes->logo)) {
                Storage::disk('public')->delete($ajustes->logo);
            }
            // Quedará algo como 'logos/abc123.png'
            $path = $request->file('logo')->store('logos', 'public');
            $ajustes->logo = $path;
        }

        $ajustes->save();

        return redirect('Inicio')->with('ok','Ajustes actualizados');
    }

    public function ActualizarMisDatos(Request $request)
    {
        $user = auth()->user();

        $rules = [
            'name'  => ['required','string','max:255'],
            'email' => ['required','email','max:255', Rule::unique('users','email')->ignore($user->id)],
        ];
        if ($request->filled('password')) {
            $rules['password'] = ['required','string','min:8','max:255'];
        }

        $datos = $request->validate($rules);

        // Foto de perfil (consistente con disco 'public')
        if ($request->hasFile('fotoPerfil')) {
            if (!empty($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $rutaImg = $request->file('fotoPerfil')
                ->store('Usuarios/'.($datos['name'].'-'.$datos['email']), 'public');
        } else {
            $rutaImg = $user->foto;
        }

        $user->name  = $datos['name'];
        $user->email = $datos['email'];
        $user->foto  = $rutaImg;

        if (!empty($datos['password'] ?? null)) {
            $user->password = Hash::make($datos['password']);
        }

        $user->save();

        return redirect('Mis-Datos');
    }

    public function index()
    {
        if (!$this->isAdminUser()) {
            return redirect('Inicio');
        }

        $users = User::all();
        return view('modulos.users.usuarios', compact('users'));
    }

    public function store(Request $request)
    {
        $rules = [
            'name'     => ['required','string','max:255'],
            'rol'      => ['required', Rule::in(['admin','Administrador','vendedor','Vendedor'])],
            'email'    => ['required','email','max:255','unique:users,email'],
            'password' => ['required','string','min:8','max:255'],
        ];

        $messages = [
            'rol.in'       => 'El rol debe ser admin/Administrador o vendedor/Vendedor.',
            'email.unique' => 'El Email ya existe.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ];

        $data = $request->validate($rules, $messages);

        $data['rol'] = $this->mapRol($data['rol']);

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'rol'      => $data['rol'],   // 'Administrador' | 'Vendedor'
            'foto'     => '',
            'estado'   => 'Disponible',
        ]);

        return redirect('Usuarios')->with('UsuarioCreado', 'OK');
    }

    public function edit(string $id_usuario)
    {
        $users   = User::all();
        $usuario = User::findOrFail($id_usuario);
        return view('modulos.users.usuarios', compact('users', 'usuario'));
    }

    public function update(Request $request, $id_usuario)
    {
        $usuario = User::findOrFail($id_usuario);

        $rules = [
            'name'  => ['required','string','max:255'],
            'rol'   => ['required', Rule::in(['admin','Administrador','vendedor','Vendedor'])],
            'email' => ['required','email','max:255', Rule::unique('users','email')->ignore($usuario->id)],
        ];
        if ($request->filled('password')) {
            $rules['password'] = ['required','string','min:8','max:255'];
        }

        $messages = [
            'rol.in'       => 'El rol debe ser admin/Administrador o vendedor/Vendedor.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ];

        $datos = $request->validate($rules, $messages);

        $datos['rol'] = $this->mapRol($datos['rol']);

        $usuario->name  = $datos['name'];
        $usuario->rol   = $datos['rol'];
        $usuario->email = $datos['email'];

        if (!empty($datos['password'] ?? null)) {
            $usuario->password = Hash::make($datos['password']);
        }

        $usuario->save();

        return redirect('Usuarios')->with('UsuarioActualizado', 'OK');
    }

    public function destroy($id_usuario)
    {
        $usuario = User::findOrFail($id_usuario);

        if (!empty($usuario->foto)) {
            // elimina foto y su carpeta (en disco public)
            Storage::disk('public')->delete($usuario->foto);
            $dir = trim(dirname($usuario->foto), '/.');
            if (!empty($dir)) {
                Storage::disk('public')->deleteDirectory($dir);
            }
        }

        $usuario->delete();

        return redirect('Usuarios');
    }
}
