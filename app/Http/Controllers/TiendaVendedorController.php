<?php

namespace App\Http\Controllers;

use App\Models\Ventas;
use App\Models\Ajustes;
use App\Models\Cajas;
use App\Models\Clientes;
use App\Models\Productos;
use App\Models\ProductosVenta;
use App\Models\PagosTienda;

use Elibyy\TCPDF\Facades\TCPDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class TiendaVendedorController extends Controller
{
    /* =======================
       AREA VENDEDOR (carrito + flujo)
    ======================== */

    private function vendedorCarritoKey(): string
    {
        return 'carrito_vendedor';
    }

    private function getCarritoVendedor(): array
    {
        return session($this->vendedorCarritoKey(), [
            'items'     => [],
            'subtotal'  => 0.0,
            'impuestos' => 0.0,
            'total'     => 0.0,
        ]);
    }

    private function saveCarritoVendedor(array $carrito): void
    {
        session([$this->vendedorCarritoKey() => $carrito]);
    }

    private function vaciarCarritoVendedor(): void
    {
        session()->forget($this->vendedorCarritoKey());
    }

    /** ✅ Recalcular carrito con IVA */
    private function recalcular(array $carrito): array
    {
        $ajustes = Ajustes::find(1);
        $tasaIVA = $ajustes && isset($ajustes->iva)
            ? floatval($ajustes->iva)
            : 0.16;

        $subtotal = 0.0;
        foreach ($carrito['items'] as &$it) {
            $precio   = floatval($it['precio'] ?? 0);
            $cantidad = intval($it['cantidad'] ?? 0);
            $it['subtotal'] = round($precio * $cantidad, 2);
            $subtotal += $it['subtotal'];
        }
        unset($it);

        $impuestos = round($subtotal * $tasaIVA, 2);
        $total     = round($subtotal + $impuestos, 2);

        $carrito['subtotal']  = $subtotal;
        $carrito['impuestos'] = $impuestos;
        $carrito['total']     = $total;

        return $carrito;
    }

    /** ✅ Garantiza que exista caja abierta para hoy */
    private function ensureCajaAbierta(): Cajas
    {
        $ajustes = Ajustes::find(1);

        if ($ajustes && !empty($ajustes['zona_horaria'])) {
            date_default_timezone_set($ajustes['zona_horaria']);
        }

        $hoy  = date('Y-m-d');

        // ⚡ Guardamos la última caja abierta HOY con hora exacta
        $caja = Cajas::whereDate('fecha', $hoy)->latest('fecha')->first();

        if (!$caja) {
            $caja = Cajas::create([
                'fecha'         => now(), // ✅ fecha y hora exacta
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

    /** Seleccionar cliente para la venta */
    public function seleccionarClienteVendedor(Request $request)
    {
        $request->validate([
            'cliente_id' => ['required','integer','exists:clientes,id'],
        ]);

        session(['vendedor_cliente_id' => intval($request->cliente_id)]);
        $this->vaciarCarritoVendedor();

        return redirect()->route('vendedor.tienda')->with('ok','Cliente seleccionado.');
    }

    /** Vista de tienda */
    public function tiendaVendedor(Request $request)
    {
        $clienteId = session('vendedor_cliente_id');
        if (!$clienteId) {
            return redirect()->route('vendedor.dashboard')
                ->with('error','Debes seleccionar un cliente primero.');
        }

        $ajustes = Ajustes::find(1);
        $query   = Productos::query();

        if ($q = $request->get('q')) {
            $query->where(function ($qq) use ($q) {
                $qq->where('nombre', 'like', '%'.$q.'%');
                if (Schema::hasColumn('productos', 'descripcion')) {
                    $qq->orWhere('descripcion', 'like', '%'.$q.'%');
                }
            });
        }
        if (Schema::hasColumn('productos', 'estado')) {
            $query->whereIn('estado', [
                1,'1',true,'true',
                'Activo','activo',
                'Disponible','disponible',
                'EN_STOCK','en_stock'
            ]);
        }
        if (Schema::hasColumn('productos', 'stock')) {
            $query->where('stock','>',0);
        }

        $productos = $query->orderBy('nombre')->limit(60)->get();
        if ($productos->isEmpty()) {
            $productos = Productos::orderBy('id','desc')->limit(12)->get();
            if ($productos->isEmpty()) {
                session()->flash('error', 'No hay productos que mostrar.');
            } else {
                session()->flash('ok', 'Mostrando últimos productos.');
            }
        }

        $carrito = $this->recalcular($this->getCarritoVendedor());
        $this->saveCarritoVendedor($carrito);

        $moneda  = $ajustes->moneda ?? '$';
        $cliente = Clientes::findOrFail($clienteId);

        return view('modulos.vendedores.vendedores-tienda', compact('productos','carrito','moneda','cliente'));
    }

    /** Agregar producto */
    public function agregarProductoVendedor(Request $request)
    {
        $request->validate([
            'producto_id' => ['required','integer','exists:productos,id'],
            'cantidad'    => ['required','integer','min:1','max:9999'],
        ]);

        $producto = Productos::findOrFail($request->producto_id);

        if (isset($producto->stock) && $producto->stock < $request->cantidad) {
            return back()->with('error', 'Stock insuficiente: '.$producto->nombre);
        }

        $carrito = $this->getCarritoVendedor();

        if (!isset($carrito['items'][$producto->id])) {
            $carrito['items'][$producto->id] = [
                'id'       => $producto->id,
                'nombre'   => $producto->nombre,
                'precio'   => round(floatval($producto->precio_venta ?? $producto->precio ?? 0), 2),
                'cantidad' => 0,
                'subtotal' => 0,
            ];
        }
        $carrito['items'][$producto->id]['cantidad'] += (int)$request->cantidad;

        $carrito = $this->recalcular($carrito);
        $this->saveCarritoVendedor($carrito);

        return back()->with('ok', 'Producto agregado al carrito.');
    }

    /** Quitar producto */
    public function quitarProductoVendedor(Request $request)
    {
        $request->validate([
            'producto_id' => ['required','integer','exists:productos,id'],
            'cantidad'    => ['nullable','integer','min:1','max:9999'],
            'eliminar'    => ['nullable','boolean'],
        ]);

        $carrito = $this->getCarritoVendedor();

        if (!isset($carrito['items'][$request->producto_id])) {
            return back()->with('error', 'Ese producto no está en el carrito.');
        }

        if ($request->boolean('eliminar')) {
            unset($carrito['items'][$request->producto_id]);
        } else {
            $cant = $request->cantidad ?? 1;
            $carrito['items'][$request->producto_id]['cantidad'] -= $cant;
            if ($carrito['items'][$request->producto_id]['cantidad'] <= 0) {
                unset($carrito['items'][$request->producto_id]);
            }
        }

        $carrito = $this->recalcular($carrito);
        $this->saveCarritoVendedor($carrito);

        return back()->with('ok', 'Carrito actualizado.');
    }

    /** Finalizar venta */
    public function finalizarVentaVendedor(Request $request)
    {
        $clienteId = session('vendedor_cliente_id');
        if (!$clienteId) {
            return redirect()->route('vendedor.dashboard')
                ->with('error','Debes seleccionar un cliente primero.');
        }

        $request->validate([
            'metodo_pago' => ['required','string','max:50'],
            'monto'       => ['required_unless:metodo_pago,mercado_pago','numeric','min:0'],
        ]);

        $carrito = $this->getCarritoVendedor();
        if (empty($carrito['items'])) {
            return back()->with('error','El carrito está vacío.');
        }

        $caja    = $this->ensureCajaAbierta();
        $ajustes = Ajustes::find(1);
        if ($ajustes && !empty($ajustes['zona_horaria'])) {
            date_default_timezone_set($ajustes['zona_horaria']);
        }

        DB::beginTransaction();
        try {
            // 🚀 Crear la venta
            $venta = new Ventas();
            $venta->id_cliente = $clienteId;
            $venta->fecha      = now(); // ✅ fecha y hora exacta
            $venta->subtotal   = $carrito['subtotal'];
            $venta->impuestos  = $carrito['impuestos'];
            $venta->total      = $carrito['total'];
            $venta->moneda     = $ajustes->moneda ?? 'MXN';
            $venta->estado     = $request->metodo_pago === 'mercado_pago'
                                    ? 'Finalizada (pendiente de pago)'
                                    : 'Finalizada';
            $venta->save();

            // 🚀 Guardar productos + actualizar stock
            foreach ($carrito['items'] as $item) {
                ProductosVenta::create([
                    'id_venta'    => $venta->id,
                    'id_producto' => $item['id'],
                    'cantidad'    => $item['cantidad'],
                    'total'       => $item['subtotal'],
                ]);

                 if ($p = Productos::find($item['id'])) {
                    $p->update([
                        'stock' => max(0, ($p->stock ?? 0) - $item['cantidad'])
                    ]);
                }
            }

            // 🚀 Registrar pago y actualizar caja
            if ($request->metodo_pago !== 'mercado_pago') {
                PagosTienda::create([
                    'id_venta'    => $venta->id,
                    'descripcion' => 'Pago registrado por vendedor ('.$request->metodo_pago.')',
                    'total'       => $venta->total,
                ]);

                $caja->update([
                    'ingresos' => ($caja->ingresos ?? 0) + (float)$venta->total
                ]);
            }

            DB::commit();
            $this->vaciarCarritoVendedor();

            return $request->metodo_pago === 'mercado_pago'
                ? redirect()->route('vendedor.pagar-mp', ['venta' => $venta->id])
                : redirect()->route('vendedor.compra.ok', $venta->id)->with('ok','Venta finalizada y registrada.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error','No se pudo finalizar la venta: '.$e->getMessage());
        }
    }

    /** Resumen venta */
    public function resumenCompraVendedor($id_venta)
    {
        $venta   = Ventas::findOrFail($id_venta);
        $ajustes = Ajustes::find(1);

        $moneda  = $ajustes->moneda ?? '$';
        $ivaRate = isset($ajustes->iva) ? floatval($ajustes->iva) : 0.16;
        $cliente = Clientes::find($venta->id_cliente);

        $items = ProductosVenta::where('id_venta', $id_venta)->get()->map(function($pv){
            return [
                'producto' => optional($pv->PRODUCTO)->nombre ?? 'Producto',
                'cantidad' => $pv->cantidad,
                'total'    => floatval($pv->total),
            ];
        });

        $subtotal  = round($items->sum('total'), 2);
        $impuestos = round($subtotal * $ivaRate, 2);
        $total     = round($subtotal + $impuestos, 2);

        return view('modulos.vendedores.compra-finalizada', compact(
            'venta','items','subtotal','impuestos','total','moneda','cliente'
        ));
    }

    /** Factura en PDF */
    public function facturaVendedor($id_venta)
    {
        $venta   = Ventas::with(['productosVenta.PRODUCTO','cliente'])->findOrFail($id_venta);
        $ajustes = Ajustes::find(1);

        TCPDF::SetTitle('Factura Venta #'.$venta->id);
        TCPDF::AddPage();

        $html = '<h1>Factura Venta</h1>
            <p><strong>Factura #: </strong> '.$venta->id.'<br>
            <strong>Fecha: </strong> '.$venta->fecha.'<br>
            <strong>Cliente: </strong> '.($venta->cliente->nombre ?? $venta->cliente->email ?? 'Cliente').'</p>';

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
        $html .= '<p style="text-align:right"><strong>Total: '.($ajustes->moneda ?? '$').number_format($venta->total, 2).'</strong></p>';

        TCPDF::writeHTML($html, true, false, true, false, '');
        TCPDF::Output('factura_vendedor_'.$venta->id.'.pdf', 'I');
    }
}
