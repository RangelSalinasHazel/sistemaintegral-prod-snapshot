<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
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

class TiendaClienteController extends Controller
{
    /* =======================
       AREA CLIENTE (carrito)
    ======================== */

    private function carritoKey(): string
    {
        $cliente = Auth::guard('clientes')->user();
        return 'carrito_cliente_' . ($cliente->id ?? 'guest');
    }

    private function getCarrito(): array
    {
        return session($this->carritoKey(), [
            'items'     => [],
            'subtotal'  => 0.0,
            'impuestos' => 0.0,
            'total'     => 0.0,
        ]);
    }

    private function saveCarrito(array $carrito): void
    {
        session([$this->carritoKey() => $carrito]);
    }

    private function vaciarCarrito(): void
    {
        session()->forget($this->carritoKey());
    }

    private function recalcular(array $carrito): array
    {
        $ajustes = Ajustes::find(1);
        $tasaIVA = $ajustes && isset($ajustes->iva) ? floatval($ajustes->iva) : 0.0;

        $subtotal = 0.0;
        foreach ($carrito['items'] as &$it) {
            $it['subtotal'] = round(($it['precio'] ?? 0) * ($it['cantidad'] ?? 0), 2);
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

    /** ✅ Garantiza que exista una caja abierta hoy */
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
                'fecha'         => now(), // ✅ fecha con hora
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

    /** =======================
     * Vista de tienda cliente
     * ======================= */
    public function tiendaCliente(Request $request)
    {
        $cliente = Auth::guard('clientes')->user();
        if (!$cliente) {
            return redirect()->route('login');
        }

        $ajustes   = Ajustes::find(1);
        $moneda    = $ajustes['moneda'] ?? '$';
        $query     = Productos::query();

        // 🔎 Buscar productos
        if ($q = $request->get('q')) {
            $query->where(function ($qq) use ($q) {
                $qq->where('nombre', 'like', '%'.$q.'%');
                if (Schema::hasColumn('productos', 'descripcion')) {
                    $qq->orWhere('descripcion', 'like', '%'.$q.'%');
                }
            });
        }

        // 🔎 Filtrar activos/disponibles
        if (Schema::hasColumn('productos', 'estado')) {
            $query->whereIn('estado', [
                1,'1',true,'true',
                'Activo','activo',
                'Disponible','disponible',
                'EN_STOCK','en_stock'
            ]);
        }

        // 🔎 Con stock
        if (Schema::hasColumn('productos', 'stock')) {
            $query->where('stock', '>', 0);
        }

        $productos = $query->orderBy('nombre')->limit(60)->get();

        if ($productos->isEmpty()) {
            $productos = Productos::orderBy('id', 'desc')->limit(12)->get();
            if ($productos->isEmpty()) {
                session()->flash('error', 'No hay productos que mostrar.');
            } else {
                session()->flash('ok', 'Mostrando últimos productos (sin filtros).');
            }
        }

        $carrito = $this->recalcular($this->getCarrito());
        $this->saveCarrito($carrito);

        return view('modulos.clientes.tienda', compact('productos', 'carrito', 'moneda', 'cliente'));
    }

    /** =======================
     * Carrito: agregar producto
     * ======================= */
    public function agregarProductoCliente(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => ['required','integer','exists:productos,id'],
            'cantidad'    => ['required','integer','min:1','max:9999'],
        ]);

        $producto = Productos::findOrFail($datos['producto_id']);
        if (isset($producto->stock) && $producto->stock < $datos['cantidad']) {
            return back()->with('error', 'Stock insuficiente: '.$producto->nombre);
        }

        $carrito = $this->getCarrito();

        if (!isset($carrito['items'][$producto->id])) {
            $carrito['items'][$producto->id] = [
                'id'       => $producto->id,
                'nombre'   => $producto->nombre,
                'precio'   => round(floatval($producto->precio_venta ?? $producto->precio ?? 0), 2),
                'cantidad' => 0,
                'subtotal' => 0,
            ];
        }

        $carrito['items'][$producto->id]['cantidad'] += $datos['cantidad'];
        $carrito = $this->recalcular($carrito);
        $this->saveCarrito($carrito);

        return back()->with('ok', 'Producto agregado al carrito.');
    }

    /** =======================
     * Carrito: quitar producto
     * ======================= */
    public function quitarProductoCliente(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => ['required','integer','exists:productos,id'],
            'cantidad'    => ['nullable','integer','min:1','max:9999'],
            'eliminar'    => ['nullable','boolean'],
        ]);

        $carrito = $this->getCarrito();
        if (!isset($carrito['items'][$datos['producto_id']])) {
            return back()->with('error', 'Ese producto no está en el carrito.');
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

        $carrito = $this->recalcular($carrito);
        $this->saveCarrito($carrito);

        return back()->with('ok', 'Carrito actualizado.');
    }

    /** =======================
     * Finalizar compra
     * ======================= */
    public function finalizarVentaCliente(Request $request)
    {
        $cliente = Auth::guard('clientes')->user();
        if (!$cliente) return redirect()->route('login');

        $request->validate([
            'metodo_pago' => ['required','string','max:50'],
            'monto'       => ['required_unless:metodo_pago,mercado_pago','numeric','min:0'],
        ]);

        $carrito = $this->getCarrito();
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
            $venta->id_cliente = $cliente->id;
            $venta->fecha      = now(); // ✅ fecha con hora exacta
            $venta->subtotal   = $carrito['subtotal'];
            $venta->impuestos  = $carrito['impuestos'];
            $venta->total      = $carrito['total'];
            $venta->moneda     = $ajustes->moneda ?? 'MXN';
            $venta->estado     = $request->metodo_pago === 'mercado_pago'
                                    ? 'Finalizada (pendiente de pago)'
                                    : 'Finalizada';
            $venta->save();

            // 2) Productos y stock
            foreach ($carrito['items'] as $item) {
                ProductosVenta::create([
                    'id_venta'    => $venta->id,
                    'id_producto' => $item['id'],
                    'cantidad'    => $item['cantidad'],
                    'total'       => $item['subtotal'],
                ]);

                if ($p = Productos::find($item['id'])) {
                    $p->update(['stock' => max(0, ($p->stock ?? 0) - $item['cantidad'])]);
                }
            }

            // 3) Pago + reflejo en caja
            if ($request->metodo_pago !== 'mercado_pago') {
                PagosTienda::create([
                    'id_venta'    => $venta->id,
                    'descripcion' => 'Pago de cliente ('.$request->metodo_pago.')',
                    'total'       => $venta->total,
                ]);

                $caja->update([
                    'ingresos' => ($caja->ingresos ?? 0) + (float) $venta->total
                ]);
            }

            DB::commit();
            $this->vaciarCarrito();

            return $request->metodo_pago === 'mercado_pago'
                ? redirect()->route('cliente.pagar-mp', ['venta' => $venta->id])
                : redirect()->route('cliente.compra.ok', $venta->id)->with('ok','Compra finalizada y registrada.');

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error','No se pudo finalizar la compra: '.$e->getMessage());
        }
    }

    /** =======================
     * Resumen de compra
     * ======================= */
    public function resumenCompraCliente($id_venta)
    {
        $cliente = Auth::guard('clientes')->user();
        if (!$cliente) {
            return redirect()->route('login');
        }

        $ajustes = Ajustes::find(1);
        $moneda  = $ajustes->moneda ?? '$';
        $ivaRate = isset($ajustes->iva) ? floatval($ajustes->iva) : 0.0;

        $venta = Ventas::findOrFail($id_venta);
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

        return view('modulos.clientes.compra-finalizada', compact(
            'venta','items','subtotal','impuestos','total','moneda','cliente'
        ));
    }

    /** =======================
     * Generar factura PDF
     * ======================= */
    public function facturaCliente($id_venta)
    {
        $venta = Ventas::with(['productosVenta.PRODUCTO','cliente'])->findOrFail($id_venta);

        TCPDF::SetTitle('Factura Cliente #'.$venta->id);
        TCPDF::AddPage();

        $html = '<h2>Factura Cliente #'.$venta->id.'</h2>';
        $html .= '<p><strong>Fecha:</strong> '.$venta->fecha.'</p>';
        $html .= '<p><strong>Cliente:</strong> '.($venta->cliente->nombre ?? $venta->cliente->email ?? 'Cliente').'</p>';

        $html .= '<table border="1" cellpadding="5">
                    <thead>
                      <tr><th>Producto</th><th>Cant.</th><th>Precio</th><th>Total</th></tr>
                    </thead><tbody>';

        foreach ($venta->productosVenta as $pv) {
            $precio = $pv->cantidad > 0 ? $pv->total / $pv->cantidad : 0;
            $html .= '<tr>
                        <td>'.($pv->PRODUCTO->nombre ?? 'Producto').'</td>
                        <td>'.$pv->cantidad.'</td>
                        <td>'.number_format($precio, 2).'</td>
                        <td>'.number_format($pv->total, 2).'</td>
                      </tr>';
        }

        $html .= '</tbody></table>';
        $html .= '<h3>Total: '.($venta->moneda ?? '$').number_format($venta->total, 2).'</h3>';

        TCPDF::writeHTML($html, true, false, true, false, '');
        TCPDF::Output('factura_cliente_'.$venta->id.'.pdf', 'I');
    }
}
 