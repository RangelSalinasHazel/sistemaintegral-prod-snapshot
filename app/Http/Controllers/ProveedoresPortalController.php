<?php

namespace App\Http\Controllers;

use App\Models\Proveedor;
use App\Models\Productos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProveedoresPortalController extends Controller
{
    /**
     * Página pública del portal (con modal).
     */
    public function showPortal()
    {
        // Si ya está logueado como proveedor -> al panel
        if (auth('proveedores')->check()) {
            return redirect()->route('proveedores.panel');
        }

        return view('modulos.proveedores.portal');
    }

    /**
     * Registro de proveedor desde el modal.
     */
    public function register(Request $request)
    {
        // Normalizar datos que vienen del form (minúsculas)
        $request->merge([
            'rfc'      => Str::upper(trim((string) $request->input('rfc'))),
            'email'    => trim((string) $request->input('email')),
            'telefono' => trim((string) $request->input('telefono')),
        ]);

        // Validar usando las llaves del formulario (coinciden con tu Blade)
        $data = $request->validate([
            'nombre'   => ['required','string','max:120'],
            // Si tu DB exige 13 exactos, puedes volver a size:13; el regex permite 12 o 13
            'rfc'      => ['required','string','regex:/^[A-Z0-9]{12,13}$/', Rule::unique('proveedores','RFC')],
            'email'    => ['required','email:rfc,dns','max:255', Rule::unique('proveedores','Email')],
            'telefono' => ['nullable','string','max:25'],
            'password' => ['required','confirmed','min:8'],
            'acepto'   => ['accepted'],
            'logo'     => ['nullable','image','max:2048'],
        ],[
            'acepto.accepted' => 'Debes aceptar los términos y condiciones.',
            'rfc.regex'       => 'El RFC debe tener 12 o 13 caracteres alfanuméricos en mayúsculas.',
        ]);

        DB::beginTransaction();
        try {
            // Mapear a los nombres EXACTOS de las columnas (MAYÚSCULAS)
            $payload = [
                'nombre'   => $data['nombre'],
                'RFC'      => $data['rfc'],                              // <- MAYÚSCULAS
                'Email'    => mb_strtolower($data['email'], 'UTF-8'),    // <- MAYÚSCULAS
                'telefono' => $data['telefono'] ?? null,
                'password' => Hash::make($data['password']),             // seguro; tu mutator también cubriría
                'estatus'  => 'pendiente',
            ];

            // Subir logo a storage público si viene
            if ($request->hasFile('logo')) {
                $payload['logo'] = $request->file('logo')->store('proveedores', 'public');
            }

            Proveedor::create($payload);

            DB::commit();

            return redirect()
                ->route('proveedores.login')
                ->with('success', 'Registro exitoso. Ahora inicia sesión con tu correo y contraseña.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->withErrors(['general' => 'No se pudo completar el registro. '.$e->getMessage()]);
        }
    }

    /**
     * Panel del proveedor (dashboard) — carga productos para la vista.
     */
    public function dashboard()
    {
        $productos = Productos::query()
            ->select('id','nombre','imagen','descripcion','precio_venta','id_categoria','stock','estado')
            ->orderBy('nombre')
            ->paginate(12);

        return view('modulos.proveedores.dashboard', compact('productos'));
    }
}
