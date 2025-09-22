<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProveedoresLoginController extends Controller
{
    /**
     * Muestra el formulario de login de proveedores.
     */
    public function show()
    {
        // Si ya está logueado como proveedor, manda al panel
        if (Auth::guard('proveedores')->check()) {
            return redirect()->route('proveedores.panel');
        }

        return view('auth.login-proveedor');
    }

    /**
     * Autentica al proveedor.
     */
    public function authenticate(Request $request)
    {
        $cred = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('proveedores')->attempt($cred, $remember)) {
            $request->session()->regenerate();
            // Redirige a lo que intentaba ver o al panel por defecto
            return redirect()->intended(route('proveedores.panel'));
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Credenciales inválidas o cuenta no encontrada.']);
    }

    /**
     * Cierra la sesión del proveedor.
     */
    public function logout(Request $request)
    {
        Auth::guard('proveedores')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('proveedores.login')
            ->with('ok', 'Sesión cerrada correctamente.');
    }
}
