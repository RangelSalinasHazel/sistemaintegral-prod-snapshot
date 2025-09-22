<?php

namespace App\Http\Controllers;

use App\Models\Compras;
use App\Models\Ajustes;
use App\Models\Cajas;
use App\Models\Productos;
use App\Models\ProductosCompra;
use Illuminate\Http\Request;

class ComprasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** ✅ Helper: asegura que exista caja del día */
    private function ensureCajaAbierta(): Cajas
    {
        $ajustes = Ajustes::find(1);
        if ($ajustes && !empty($ajustes->zona_horaria)) {
            date_default_timezone_set($ajustes->zona_horaria);
        }

        $hoy = date('Y-m-d');

        $caja = Cajas::where('fecha', $hoy)->first();
        if (!$caja) {
            $caja = Cajas::create([
                'fecha'         => $hoy,
                'saldo_inicial' => 0,
                'ingresos'      => 0,
                'egresos'       => 0,
                'estado'        => 'Abierta',
            ]);
        } elseif ($caja->estado !== 'Abierta') {
            $caja->update(['estado' => 'Abierta']);
        }

        return $caja;
    }

    /** ✅ Listado de compras + caja actual */
    public function index()
    {
        $ajustes = Ajustes::find(1);
        $moneda  = $ajustes->moneda ?? 'MXN';

        $caja     = $this->ensureCajaAbierta();
        $compras  = Compras::all();

        return view('modulos.compras.compras', compact('moneda', 'caja', 'compras'));
    }

    /** ✅ Crear una nueva compra */
    public function CrearCompra(Request $request)
    {
        $nota = $request->nota ?? 'Sin Nota';

        Compras::create([
            'fecha_env' => $request->fecha_env,
            'fecha_ent' => $request->fecha_ent,
            'nota'      => $nota,
            'estado'    => 'Solicitado',
            'total'     => 0,
        ]);

        return redirect('Compras')->with('CompraCreada', 'OK');
    }

    /** ✅ Ver detalle de una compra */
    public function VerCompra($id_compra)
    {
        $compra = Compras::findOrFail($id_compra);

        $ajustes = Ajustes::find(1);
        $moneda  = $ajustes->moneda ?? 'MXN';

        $productos        = Productos::all();
        $productosCompra  = ProductosCompra::where('id_compra', $id_compra)->get();

        $totalCompra = $productosCompra->sum(function ($producto) {
            return ($producto->PRODUCTO->precio_compra ?? 0) * $producto->cantidad;
        });

        return view('modulos.compras.compra', compact(
            'compra',
            'moneda',
            'productos',
            'productosCompra',
            'totalCompra'
        ));
    }

    /** ✅ Agregar producto a la compra */
    public function AgregarProductoCompra(Request $request, $id_compra)
    {
        ProductosCompra::create([
            'id_compra'   => $id_compra,
            'id_producto' => $request->id_producto,
            'cantidad'    => $request->cantidad,
            'estado'      => 'No Entregado',
        ]);

        return redirect('Compra/' . $id_compra);
    }

    /** ✅ Quitar producto de la compra */
    public function QuitarProductoCompra($id_compra, $id_productoCompra)
    {
        ProductosCompra::where('id_compra', $id_compra)
            ->where('id', $id_productoCompra)
            ->delete();

        return redirect('Compra/' . $id_compra);
    }

    /** ✅ Cambiar estado de la compra y reflejar egresos en caja */
    public function CambiarEstado(Request $request, $id_compra)
    {
        $compra = Compras::findOrFail($id_compra);

        if ($compra->estado === 'Solicitado') {
            // Actualizar compra
            $compra->update([
                'estado' => 'En Camino',
                'total'  => $request->totalCompra
            ]);

            // ✅ Registrar egresos en caja
            $caja = $this->ensureCajaAbierta();
            $caja->update([
                'egresos' => ($caja->egresos ?? 0) + floatval($request->totalCompra)
            ]);
        } else {
            // Si ya estaba en camino → marcar como recibido
            $compra->update([
                'estado' => 'Recibido'
            ]);
        }

        return redirect('Compra/' . $id_compra);
    }

    public function facturas()
{
    $ajustes = \App\Models\Ajustes::find(1);
    $moneda  = $ajustes->moneda ?? 'MXN';

    // ✅ Listar SOLO compras recibidas (facturadas)
    $compras = \App\Models\Compras::with(['productosCompra.PRODUCTO'])
                ->whereIn('estado', ['Recibido','Recibido-check'])
                ->orderBy('fecha_env','desc')
                ->get();

    return view('modulos.facturas.index', compact('compras','moneda'));
}

    public function destroy(Compras $compras)
    {
        // No implementado
    }
}
