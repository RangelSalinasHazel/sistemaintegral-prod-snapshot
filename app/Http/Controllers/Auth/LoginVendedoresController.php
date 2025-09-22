<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginVendedoresController extends Controller
{
    /** Mostrar formulario de login de vendedores */
    public function show()
    {
        return view('auth.login-vendedor'); // resources/views/auth/login-vendedor.blade.php
    }

    /** Procesar autenticación de vendedor (verificación de rol flexible) */
    public function authenticate(Request $request)
    {
        $cred = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($cred, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // ---- Verificación flexible del rol de vendedor ----
            $roleVal = null;
            if (isset($user->rol))    { $roleVal = $user->rol; }
            if (isset($user->perfil)) { $roleVal = $user->perfil; }
            if (isset($user->tipo))   { $roleVal = $user->tipo; }

            $esVendedor = false;

            if ($roleVal !== null) {
                $esVendedor = (mb_strtolower(trim($roleVal)) === 'vendedor');
            }

            // Alternativa por flag booleano (si existiera)
            if (!$esVendedor && isset($user->is_vendedor)) {
                $esVendedor = (int)$user->is_vendedor === 1;
            }
            // ---------------------------------------------------

            if ($esVendedor) {
                return redirect()->route('vendedor.dashboard');
            }

            // No es vendedor → cerrar sesión y avisar
            Auth::logout();
            return back()->withErrors([
                'email' => 'No tienes permisos de vendedor.'
            ])->withInput(['email' => $request->email]);
        }

        // Credenciales inválidas
        return back()->withErrors([
            'email' => 'Credenciales inválidas.'
        ])->withInput(['email' => $request->email]);
    }

    /** Cerrar sesión de vendedor */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.vendedor');
    }
}
