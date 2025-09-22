<?php

namespace App\Http\Controllers;

use App\Models\Productos;
use App\Models\Categorias;
use App\Models\Ajustes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductosController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** Listado */
    public function index()
    {
        $ajustes    = Ajustes::find(1);
        $categorias = Categorias::where('estado', 1)->get();
        $productos  = Productos::where('estado', 'Disponible')->get();

        // ⚠️ Vista en minúsculas (coincidir con resources/views/modulos/productos/productos.blade.php)
        return view('modulos.productos.productos', compact('categorias', 'productos', 'ajustes'));
    }

    /** Crear */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'        => ['required','string','max:255'],
            'id_categoria'  => ['required','integer'],
            'codigo'        => ['required','string','max:255'],
            'stock'         => ['required','numeric','min:0'],
            'precio_compra' => ['required','numeric'],
            'precio_venta'  => ['required','numeric'],
            'imagen'        => ['nullable','image','max:4096'],
        ]);

        $rutaImg = null;
        if ($request->hasFile('imagen')) {
            // guarda en storage/app/public/productos
            $rutaImg = $request->file('imagen')->store('productos', 'public');
        }

        $descripcion = $request->input('descripcion') ?: 'Sin Descripción';

        Productos::create([
            'nombre'         => $request->input('nombre'),
            'id_categoria'   => $request->input('id_categoria'),
            'codigo'         => $request->input('codigo'),
            'stock'          => $request->input('stock'),
            'precio_compra'  => $request->input('precio_compra'),
            'precio_venta'   => $request->input('precio_venta'),
            'imagen'         => $rutaImg,                 // ej: productos/mi-foto.jpg
            'descripcion'    => $descripcion,
            'estado'         => 'Disponible',
        ]);

        return redirect()->route('productos.index')->with('ProductoAgregado', 'OK');
    }

    /**
     * Devuelve JSON de un producto (para el modal de edición).
     * Ruta sugerida: GET Producto-JSON/{id}
     */
    public function showJson($id)
    {
        $p = Productos::findOrFail($id);

        return response()->json([
            'id'            => $p->id,
            'nombre'        => $p->nombre,
            'codigo'        => $p->codigo,
            'stock'         => $p->stock,
            'id_categoria'  => $p->id_categoria,
            'precio_compra' => $p->precio_compra,
            'precio_venta'  => $p->precio_venta,
            'descripcion'   => $p->descripcion,
            // URL lista para <img> (si no hay, intenta un placeholder en storage/productos/producto.png)
            'imagen_url'    => $p->imagen ? Storage::url($p->imagen) : asset('storage/productos/producto.png'),
        ]);
    }

    /** Compatibilidad: tus rutas llaman edit() para pedir el JSON */
    public function edit($id_producto)
    {
        return $this->showJson($id_producto);
    }

    /**
     * Actualiza un producto.
     * Soporta:
     *  - PUT Actualizar-Producto/{id_producto}
     *  - PUT Actualizar-Producto  (enviando id_producto o id en el body)
     */
    public function update(Request $request, $id_producto = null)
    {
        $id = $id_producto
            ?? $request->input('id_producto')
            ?? $request->input('id');

        $producto = Productos::findOrFail($id);

        $request->validate([
            'nombre'        => ['sometimes','required','string','max:255'],
            'id_categoria'  => ['sometimes','required','integer'],
            'codigo'        => ['sometimes','required','string','max:255'],
            'stock'         => ['sometimes','required','numeric','min:0'],
            'precio_compra' => ['sometimes','required','numeric'],
            'precio_venta'  => ['sometimes','required','numeric'],
            'imagen'        => ['nullable','image','max:4096'],
        ]);

        foreach (['nombre','id_categoria','codigo','stock','precio_compra','precio_venta'] as $campo) {
            if ($request->has($campo)) {
                $producto->{$campo} = $request->input($campo);
            }
        }

        $producto->descripcion = $request->filled('descripcion')
            ? $request->input('descripcion')
            : ($producto->descripcion ?: 'Sin Descripción');

        // Reemplazo de imagen
        if ($request->hasFile('imagen')) {
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $producto->imagen = $request->file('imagen')->store('productos', 'public');
        }

        $producto->save();

        return redirect()->route('productos.index')->with('ProductoActualizado', 'OK');
    }

    /** Eliminar */
    public function destroy($id_producto)
    {
        $producto = Productos::findOrFail($id_producto);

        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();

        return redirect()->route('productos.index')->with('ProductoEliminado', 'OK');
    }
}
