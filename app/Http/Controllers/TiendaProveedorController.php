<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Elibyy\TCPDF\Facades\TCPDF;

use App\Models\{
    Ajustes,
    Cajas,
    Ventas,
    Productos,
    ProductosVenta,
    PagosTienda,
    Clientes
};

class TiendaProveedorController extends Controller
{
    /* =======================
       AREA PROVEEDOR (carrito + descuentos)
    ======================== */

    private function proveedorCarritoKey(): string
    {
        $prov = Auth::guard('proveedores')->user();
        return 'carrito_proveedor_' . ($prov->id ?? 'guest');
    }

    private function getCarritoProveedor(): array
    {
        return session($this->proveedorCarritoKey(), [
            'items'           => [],
            'subtotal'        => 0.0,
            'descuento_rate'  => 0.0,
            'descuento'       => 0.0,
            'base'            => 0.0,
            'impuestos'       => 0.0,
            'total'           => 0.0,
            'total_items'     => 0,
        ]);
    }

    /** ✅ Garantiza que exista caja abierta para hoy */
    private function ensureCajaAbierta(): Cajas
    {
        $ajustes = Ajustes::find(1);
        if ($ajustes && !empty($ajustes['zona_horaria'])) {
            date_default_timezone_set($ajustes['zona_horaria']);
        }

        $hoy  = date('Y-m-d');
        $caja = Cajas::whereDate('fecha', $hoy)->latest('fecha')->first();

        if (!$caja) {
            $caja = Cajas::create([
                'fecha'         => now(), // ✅ Fecha y hora exacta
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

    private function saveCarritoProveedor(array $carrito): void
    {
        session([$this->proveedorCarritoKey() => $carrito]);
    }

    private function vaciarCarritoProveedor(): void
    {
        session()->forget($this->proveedorCarritoKey());
    }

    /**
     * Descuentos por volumen:
     * 10-19 = 5%, 20-25 = 10%, 26+ = 15%.
     */
    private function recalcularProveedor(array $carrito): array
    {
        $ajustes  = Ajustes::find(1);
        $tasaIVA  = $ajustes && isset($ajustes->iva) ? floatval($ajustes->iva) : 0.0;
        $subtotal = 0.0;
        $totalItems = 0;

        foreach ($carrito['items'] as &$it) {
            $it['subtotal'] = round(($it['precio'] ?? 0) * ($it['cantidad'] ?? 0), 2);
            $subtotal      += $it['subtotal'];
            $totalItems    += $it['cantidad'];
        }
        unset($it);

        $rate = 0.0;
        if     ($totalItems >= 26) { $rate = 0.15; }
        elseif ($totalItems >= 20) { $rate = 0.10; }
        elseif ($totalItems >= 10) { $rate = 0.05; }

        $descuento = round($subtotal * $rate, 2);
        $base      = round($subtotal - $descuento, 2);
        $impuestos = round($base * $tasaIVA, 2);
        $total     = round($base + $impuestos, 2);

        $carrito['subtotal']       = $subtotal;
        $carrito['descuento_rate'] = $rate;
        $carrito['descuento']      = $descuento;
        $carrito['base']           = $base;
        $carrito['impuestos']      = $impuestos;
        $carrito['total']          = $total;
        $carrito['total_items']    = $totalItems;

        return $carrito;
    }

    /** Vista principal tienda proveedor */
    public function tiendaProveedor(Request $request)
    {
        $prov = Auth::guard('proveedores')->user();
        if (!$prov) return redirect()->route('proveedores.login');

        $ajustes = Ajustes::find(1);
        $q       = trim($request->get('q', ''));
        $query   = Productos::query();

        if ($q !== '') {
            $query->where(function ($qq) use ($q) {
                $qq->where('nombre','like','%'.$q.'%');
                if (Schema::hasColumn('productos','descripcion')) {
                    $qq->orWhere('descripcion','like','%'.$q.'%');
                }
            });
        }

        if (Schema::hasColumn('productos','estado')) {
            $query->whereIn('estado', [
                1,'1',true,'true',
                'Activo','activo',
                'Disponible','disponible',
                'EN_STOCK','en_stock'
            ]);
        }

        if (Schema::hasColumn('productos','stock')) {
            $query->where('stock','>',0);
        }

        $productos = $query->orderBy('nombre')->limit(60)->get();
        if ($productos->isEmpty()) {
            $productos = Productos::orderBy('id','desc')->limit(12)->get();
            if ($productos->isEmpty()) session()->flash('error','No hay productos que mostrar.');
            else session()->flash('ok','Mostrando últimos productos.');
        }

        $carrito = $this->recalcularProveedor($this->getCarritoProveedor());
        $this->saveCarritoProveedor($carrito);

        $moneda = $ajustes->moneda ?? 'MXN';
        return view('modulos.proveedores.tienda', compact('productos','carrito','moneda','prov'));
    }

    /** Agregar producto */
    public function agregarProductoProveedor(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => ['required','integer','exists:productos,id'],
            'cantidad'    => ['required','integer','min:1','max:9999'],
        ]);

        $p = Productos::findOrFail($datos['producto_id']);
        if (isset($p->stock) && $p->stock < $datos['cantidad']) {
            return back()->with('error','Stock insuficiente: '.$p->nombre);
        }

        $carrito = $this->getCarritoProveedor();
        if (!isset($carrito['items'][$p->id])) {
            $carrito['items'][$p->id] = [
                'id'       => $p->id,
                'nombre'   => $p->nombre,
                'precio'   => round(floatval($p->precio_venta ?? $p->precio ?? 0), 2),
                'cantidad' => 0,
                'subtotal' => 0,
            ];
        }

        $carrito['items'][$p->id]['cantidad'] += (int)$datos['cantidad'];
        $carrito = $this->recalcularProveedor($carrito);
        $this->saveCarritoProveedor($carrito);

        return back()->with('ok','Producto agregado al carrito.');
    }

    /** Quitar producto */
    public function quitarProductoProveedor(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => ['required','integer','exists:productos,id'],
            'cantidad'    => ['nullable','integer','min:1','max:9999'],
            'eliminar'    => ['nullable','boolean'],
        ]);

        $carrito = $this->getCarritoProveedor();
        if (!isset($carrito['items'][$datos['producto_id']])) {
            return back()->with('error','Ese producto no está en el carrito.');
        }

        if (!empty($datos['eliminar'])) {
            unset($carrito['items'][$datos['producto_id']]);
        } else {
            $cant = $datos['cantidad'] ?? 1;
            $carrito['items'][$datos['producto_id']]['cantidad'] -= $cant;
            if ($carrito['items'][$datos['producto_id']]['cantidad'] <= 0) {
                unset($carrito['items'][$datos['producto_id']]);
            }
        }

        $carrito = $this->recalcularProveedor($carrito);
        $this->saveCarritoProveedor($carrito);

        return back()->with('ok','Carrito actualizado.');
    }

    /** Finalizar venta proveedor */
    public function finalizarVentaProveedor(Request $request)
    {
        $prov = Auth::guard('proveedores')->user();
        if (!$prov) return redirect()->route('proveedores.login');

        $request->validate([
            'metodo_pago' => ['required','string','max:50'],
            'monto'       => [Rule::requiredIf($request->metodo_pago !== 'mercado_pago'), 'numeric','min:0'],
        ]);

        $carrito = $this->getCarritoProveedor();
        if (empty($carrito['items'])) {
            return back()->with('error','Tu carrito está vacío.');
        }

        $caja    = $this->ensureCajaAbierta();
        $ajustes = Ajustes::find(1);
        if ($ajustes && !empty($ajustes['zona_horaria'])) {
            date_default_timezone_set($ajustes['zona_horaria']);
        }

        DB::beginTransaction();
        try {
            // 1) Crear venta
            $venta = new Ventas();
            $venta->id_cliente   = null;
            $venta->id_proveedor = $prov->id;
            $venta->fecha        = now(); // ✅ Fecha y hora exacta
            $venta->subtotal     = $carrito['subtotal'];
            $venta->impuestos    = $carrito['impuestos'];
            $venta->total        = $carrito['total'];
            $venta->moneda       = $ajustes->moneda ?? 'MXN';
            $venta->estado       = $request->metodo_pago === 'mercado_pago'
                                    ? 'Finalizada (pendiente de pago)'
                                    : 'Finalizada';
            $venta->save();

            // 2) Guardar productos
            foreach ($carrito['items'] as $item) {
                ProductosVenta::create([
                    'id_venta'    => $venta->id,
                    'id_producto' => $item['id'],
                    'cantidad'    => $item['cantidad'],
                    'total'       => $item['subtotal'],
                ]);

                if ($prod = Productos::find($item['id'])) {
                    $prod->update([
                        'stock' => max(0, ($prod->stock ?? 0) - $item['cantidad'])
                    ]);
                }
            }

            // 3) Pago y caja
            if ($request->metodo_pago !== 'mercado_pago') {
                PagosTienda::create([
                    'id_venta'    => $venta->id,
                    'descripcion' => 'Pago de proveedor ('.$request->metodo_pago.')',
                    'total'       => $venta->total,
                ]);

                $caja->update([
                    'ingresos' => ($caja->ingresos ?? 0) + (float)$venta->total
                ]);
            }

            DB::commit();
            $this->vaciarCarritoProveedor();

            return $request->metodo_pago === 'mercado_pago'
                ? redirect()->route('proveedor.pagar-mp', ['venta' => $venta->id])
                : redirect()->route('proveedor.compra.ok', $venta->id)->with('ok','Compra finalizada y registrada.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error','No se pudo finalizar la compra: '.$e->getMessage());
        }
    }

    /** Factura proveedor en PDF */
    /** Factura proveedor en PDF */
    public function facturaProveedor($id_venta)
    {
        $prov = Auth::guard('proveedores')->user();
        if (!$prov) return redirect()->route('proveedores.login');

        $venta = Ventas::with(['productosVenta.PRODUCTO','proveedor'])
                        ->where('id_proveedor', $prov->id)
                        ->findOrFail($id_venta);

        $ajustes = Ajustes::find(1);

        TCPDF::SetTitle('Factura Proveedor #'.$venta->id);
        TCPDF::AddPage();

        // ✅ Cabecera con datos del proveedor
        $html = '<h1>Factura Proveedor</h1>
            <p>
                <strong>Factura #: </strong> '.$venta->id.'<br>
                <strong>Fecha: </strong> '.$venta->fecha.'<br>
                <strong>Proveedor: </strong> '.($venta->proveedor->nombre ?? 'Proveedor').'<br>
                <strong>RFC: </strong> '.($venta->proveedor->rfc ?? '—').'<br>
                <strong>Email: </strong> '.($venta->proveedor->email ?? '—').'<br>
                <strong>Teléfono: </strong> '.($venta->proveedor->telefono ?? '—').'
            </p>';

        // ✅ Tabla de productos
        $html .= '<h3>Productos</h3>
            <table border="1" cellpadding="5">
                <thead>
                    <tr>
                        <th width="40%">Producto</th>
                        <th width="15%">Cantidad</th>
                        <th width="20%">Precio Unitario</th>
                        <th width="25%">Total</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($venta->productosVenta as $item) {
            $unit = $item->cantidad > 0 ? $item->total / $item->cantidad : 0;
            $html .= '<tr>
                <td>'.($item->PRODUCTO->nombre ?? '').'</td>
                <td>'.$item->cantidad.'</td>
                <td>'.($ajustes->moneda ?? '$').number_format($unit, 2).'</td>
                <td>'.($ajustes->moneda ?? '$').number_format($item->total, 2).'</td>
            </tr>';
        }

        $html .= '</tbody></table>';

        // ✅ Total
        $html .= '<p style="text-align:right">
            <strong>Total: '.($ajustes->moneda ?? '$').number_format($venta->total, 2).'</strong>
        </p>';

        TCPDF::writeHTML($html, true, false, true, false, '');
        TCPDF::Output('factura_proveedor_'.$venta->id.'.pdf', 'I');
    }


    /** Resumen compra proveedor */
    public function resumenCompraProveedor($id_venta)
    {
        $prov = Auth::guard('proveedores')->user();
        if (!$prov) return redirect()->route('proveedores.login');

        $ajustes = Ajustes::find(1);
        $moneda  = $ajustes->moneda ?? 'MXN';
        $ivaRate = isset($ajustes->iva) ? floatval($ajustes->iva) : 0.0;

        $venta = Ventas::findOrFail($id_venta);

        $items = ProductosVenta::where('id_venta',$id_venta)->get()->map(function($pv){
            return [
                'producto' => optional($pv->PRODUCTO)->nombre ?? 'Producto',
                'cantidad' => $pv->cantidad,
                'total'    => floatval($pv->total),
            ];
        });

        $subtotal   = round($items->sum('total'), 2);
        $totalItems = array_sum($items->pluck('cantidad')->toArray());

        $rate = 0.0;
        if     ($totalItems >= 26) { $rate = 0.15; }
        elseif ($totalItems >= 20) { $rate = 0.10; }
        elseif ($totalItems >= 10) { $rate = 0.05; }

        $descuento = round($subtotal * $rate, 2);
        $base      = round($subtotal - $descuento, 2);
        $impuestos = round($base * $ivaRate, 2);
        $total     = round($base + $impuestos, 2);

        return view('modulos.proveedores.compra-finalizada', compact(
            'venta','items','subtotal','descuento','base','impuestos','total','moneda','prov'
        ));
    }
}
 