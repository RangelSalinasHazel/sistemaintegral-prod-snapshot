<?php

namespace App\Http\Controllers;

use App\Models\Productos;
use App\Models\Compras;
use App\Models\ProductosCompra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventarioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** Listado principal del inventario */
    public function VerInventario()
    {
        $productos = Productos::where('estado', 'Disponible')
            ->select('id','nombre','codigo','imagen','stock')
            ->get();

        // Cuenta directa (evita traer todos)
        $NumeroCompras = Compras::where('estado', 'Recibido')->count();

        return view('modulos.productos.inventario', compact('productos', 'NumeroCompras'));
    }

    /** Datos para el modal de edición de stock */
    public function EditarStock($id_producto)
    {
        $producto = Productos::findOrFail($id_producto);

        return response()->json([
            'id'    => $producto->id,
            'stock' => $producto->stock,
        ]);
    }

    /** Guarda el nuevo stock (PUT) */
    public function ActualizarStock(Request $request)
    {
        $data = $request->validate([
            'id_producto' => ['required','integer','exists:productos,id'],
            'stock'       => ['required','numeric','min:0'],
        ]);

        $producto = Productos::findOrFail($data['id_producto']);
        $producto->stock = $data['stock'];
        $producto->save();

        return redirect('Inventario')->with('StockEditado', 'OK');
    }

    /** Vista para controlar stock por compras recibidas */
    public function ControlStock()
    {
        $compras = Compras::where('estado', 'Recibido')->get();
        return view('modulos.productos.controlar-stock', compact('compras'));
    }

    /** Lista de productos de una compra para controlar stock */
    public function ControlarProductosStock($id_compra)
    {
        $compra = Compras::findOrFail($id_compra);

        // Si tienes relación ->with('producto') puedes activarla:
        $productos = ProductosCompra::where('id_compra', $id_compra)->get();

        return view('modulos.productos.controlar-stock-productos', compact('compra', 'productos'));
    }

    /**
     * Marca un producto de la compra como verificado y suma al stock.
     * Usa transacción para evitar condiciones de carrera si hay clics rápidos.
     */
    public function CheckProductoStock($id_prod_compra, $id_producto, $cantidad, $id_compra)
    {
        DB::transaction(function () use ($id_prod_compra, $id_producto, $cantidad, $id_compra) {

            // 1) Marcar el registro de la compra como "check"
            $pc = ProductosCompra::findOrFail($id_prod_compra);
            $pc->estado = 'Recibido-check';
            $pc->save();

            // 2) Sumar stock del producto de forma atómica
            Productos::where('id', $id_producto)->increment('stock', (float)$cantidad);

            // 3) Si ya no quedan pendientes en la compra, marcar la compra como "check"
            $pendientes = ProductosCompra::where('id_compra', $id_compra)
                ->where('estado', 'Recibido')
                ->exists();

            if (!$pendientes) {
                $compra = Compras::findOrFail($id_compra);
                $compra->estado = 'Recibido-check';
                $compra->save();
            }
        });

        return redirect('Controlar/' . $id_compra)->with('StockCheck', 'OK');
    }
}
