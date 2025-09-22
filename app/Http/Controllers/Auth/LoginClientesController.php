<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginClientesController extends Controller
{
    // GET /login-cliente
    public function show()
    {
        // Si ya está logueado como cliente, directo a su tienda
        if (Auth::guard('clientes')->check()) {
            return redirect()->route('cliente.tienda');
        }
        return view('auth.login-cliente');
    }

    // POST /login-cliente
    public function authenticate(Request $request)
    {
        $cred = $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string'],
        ]);

        if (Auth::guard('clientes')->attempt($cred, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $cli = Auth::guard('clientes')->user();

            // 🔑 Verificar que su rol sea "cliente"
            if ($cli && $cli->rol === 'cliente') {
                return redirect()->intended(route('cliente.tienda'));
            }

            // ❌ Si no tiene rol válido, cerramos sesión
            Auth::guard('clientes')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Tu cuenta no tiene permisos para acceder como cliente.'
            ])->onlyInput('email');
        }

        // ❌ Si las credenciales son inválidas
        return back()->withErrors([
            'email' => 'Email o contraseña incorrectos.'
        ])->onlyInput('email');
    }

    // POST /logout-cliente
    public function logout(Request $request)
    {
        if (Auth::guard('clientes')->check()) {
            Auth::guard('clientes')->logout();
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.cliente');
    }
}
