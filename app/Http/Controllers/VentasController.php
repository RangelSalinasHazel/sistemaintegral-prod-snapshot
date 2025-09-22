<?php

namespace App\Http\Controllers;

use App\Models\Ventas;
use App\Models\Ajustes;
use App\Models\Cajas;
use App\Models\Clientes;
use App\Models\Productos;
use App\Models\ProductosVenta;
use App\Models\PagosTienda;
use Illuminate\Validation\Rule;

use Elibyy\TCPDF\Facades\TCPDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class VentasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web');
    }

    /* =======================
       AREA ADMIN
    ======================== */

    public function index()
    {
        $ajustes = Ajustes::find(1);
        if ($ajustes && !empty($ajustes["zona_horaria"])) {
            date_default_timezone_set($ajustes["zona_horaria"]);
        }

        $fechaHoy = date('Y-m-d'); // ✅ corregido
        $caja     = Cajas::whereDate('fecha', $fechaHoy)->first();
        $clientes = Clientes::all();
        $ventas   = Ventas::all();
        $moneda   = $ajustes["moneda"] ?? '$';

        return view('modulos.ventas.ventas', compact('caja', 'clientes', 'ventas', 'moneda'));
    }

    public function CrearVenta(Request $request)
    {
        $ajustes = Ajustes::find(1);
        if ($ajustes && !empty($ajustes["zona_horaria"])) {
            date_default_timezone_set($ajustes["zona_horaria"]);
        }

        $fechaHoy = Carbon::now()->format('Y-m-d H:i:s'); // ✅ timestamp completo
        $venta = Ventas::create([
            'id_cliente' => $request->id_cliente,
            'fecha'      => $fechaHoy,
            'total'      => 0,
            'estado'     => 'Finalizada'
        ]);
        return redirect('Venta/' . $venta->id);
    }

    public function EliminarVenta($id_venta)
    {
        Ventas::find($id_venta)?->delete();
        return redirect('Ventas');
    }

    public function VerVenta($id_venta)
    {
        $venta = Ventas::find($id_venta);

        $ajustes        = Ajustes::find(1);
        $moneda         = $ajustes["moneda"] ?? '$';
        $productos      = Productos::all();
        $productosVenta = ProductosVenta::where('id_venta', $id_venta)->get();
        $pagosTienda    = PagosTienda::where('id_venta', $id_venta)->get();

        return view('modulos.ventas.venta', compact('venta', 'moneda', 'productos', 'productosVenta', 'pagosTienda'));
    }

    public function AgregarProductoVenta(Request $request)
    {
        $datos     = $request->all();
        $producto  = Productos::find($datos["id_producto"]);
        $nuevoStock = ($producto["stock"] ?? 0) - $datos["cantidad"];
        
        Productos::find($datos["id_producto"])->update(['stock' => $nuevoStock]);

        $total = ($producto["precio_venta"] ?? 0) * $datos["cantidad"];
        $venta = Ventas::find($datos["id_venta"]);
        $nuevoTotal = ($venta["total"] ?? 0) + $total;
        
        Ventas::find($datos["id_venta"])->update(['total' => $nuevoTotal]);

        ProductosVenta::create([
            'id_venta'    => $datos["id_venta"],
            'id_producto' => $datos["id_producto"],
            'cantidad'    => $datos["cantidad"],
            'total'       => $total,
        ]);

        return redirect('Venta/' . $datos["id_venta"]);
    }

    public function QuitarProductoVenta($id_venta, $id_producto_venta, $id_producto, $cantidad)
    {
        ProductosVenta::find($id_producto_venta)?->delete();

        $producto    = Productos::find($id_producto);
        $nuevoStock  = ($producto["stock"] ?? 0) + $cantidad;
        $producto->update(['stock' => $nuevoStock]);

        $total      = ($producto["precio_venta"] ?? 0) * $cantidad;
        $venta      = Ventas::find($id_venta);
        $nuevoTotal = max(0, ($venta["total"] ?? 0) - $total);
        $venta->update(['total' => $nuevoTotal]);

        return redirect('Venta/' . $id_venta);
    }

    public function QuitarPagoTienda($id_venta, $id_pago, $total)
    {
        PagosTienda::find($id_pago)?->delete();

        $venta      = Ventas::find($id_venta);
        $nuevoTotal = max(0, ($venta["total"] ?? 0) - $total);
        $venta->update(['total' => $nuevoTotal]);

        return redirect('Venta/' . $id_venta);
    }

    public function AgregarPagosTienda(Request $request)
    {
        $datos = $request->all();

        $venta      = Ventas::find($datos["id_venta"]);
        $nuevoTotal = ($venta["total"] ?? 0) + ($datos["total_tienda"] ?? 0);
        $venta->update(['total' => $nuevoTotal]);

        PagosTienda::create([
            'id_venta'    => $datos["id_venta"],
            'id_producto' => $datos["id_producto"] ?? null,
            'descripcion' => $datos["descripcion"] ?? null,
            'total'       => $datos["total_tienda"] ?? 0,
        ]);

        return redirect('Venta/' . $datos["id_venta"]);
    }

    public function FinalizarVenta(Request $request)
    {
        Ventas::find($request->id_venta)?->update(['estado' => 'Finalizada']);

        $ajustes = Ajustes::find(1);
        if ($ajustes && !empty($ajustes["zona_horaria"])) {
            date_default_timezone_set($ajustes["zona_horaria"]);
        }

        $fechaHoy = date("Y-m-d"); // ✅ corregido
        $caja     = Cajas::whereDate('fecha', $fechaHoy)->first();

        $venta = Ventas::find($request->id_venta);
        if ($caja && $venta) {
            $ingresosNuevos = ($caja["ingresos"] ?? 0) + ($venta["total"] ?? 0);
            $caja->update(['ingresos' => $ingresosNuevos]);
        }

        return redirect('Venta/' . $request->id_venta);
    }

    public function FacturaPDF($id_venta)
    {
        $venta = Ventas::with(['cliente','proveedor'])->find($id_venta);
        if (!$venta) {
            abort(404, 'Venta no encontrada');
        }
    
        if (!auth('web')->check()) {
            abort(403, 'No autorizado.');
        }
    
        $ajustes = Ajustes::find(1);
        $pdf = new \Elibyy\TCPDF\TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
    
        $pdf->SetCreator('Tienda');
        $pdf->SetTitle('Factura: ' . $id_venta);
        $pdf->SetMargins(10, 10, 10, false);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->AddPage();
    
        $logo = storage_path('app/public/logo.png');
        if (file_exists($logo)) {
            $pdf->Image($logo, 150, 10, 40, '', 'PNG');
        }
    
        $html = '<h1>Tienda</h1>
        <p>Dirección: ' . ($ajustes["direccion"] ?? '') . '<br>
        Teléfono: ' . ($ajustes["telefono"] ?? '') . '</p><br>';
    
        if ($venta->cliente) {
            $html .= '<h3>Cliente</h3>
            <p>' . ($venta->cliente->nombre ?? '') . '<br>
            Email: ' . ($venta->cliente->email ?? '') . '</p>';
        } elseif ($venta->proveedor) {
            $html .= '<h3>Proveedor</h3>
            <p>' . ($venta->proveedor->nombre_empresa ?? '') . '<br>
            Email: ' . ($venta->proveedor->email ?? '') . '</p>';
        }
    
        $html .= '<p><strong>Factura #: </strong> Tienda-' . $venta->id . '<br>
        <strong>Fecha: </strong>' . Carbon::parse($venta->fecha)->format('d/m/Y H:i') . '</p>'; // ✅ formateado
    
        $productos = ProductosVenta::with('PRODUCTO')->where('id_venta', $id_venta)->get();
        $totalAmount = 0;
    
        $html .= '<h3>Productos</h3>
        <table border="1" cellpadding="5">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>';
    
        foreach ($productos as $producto) {
            $unit = ($producto->cantidad > 0) ? $producto->total / $producto->cantidad : 0;
            $totalAmount += $producto->total;
    
            $html .= '<tr>
                <td>' . ($producto->PRODUCTO->nombre ?? '') . '</td>
                <td>' . $producto->cantidad . '</td>
                <td>' . ($ajustes["moneda"] ?? '$') . number_format($unit, 2) . '</td>
                <td>' . ($ajustes["moneda"] ?? '$') . number_format($producto->total, 2) . '</td>
            </tr>';
        }
    
        $html .= '</tbody>
            <tfoot>
                <tr>
                    <td colspan="3" align="right"><strong>Total</strong></td>
                    <td><strong>' . ($ajustes["moneda"] ?? '$') . number_format($totalAmount, 2) . '</strong></td>
                </tr>
            </tfoot>
        </table>';
    
        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('Factura-Tienda-' . $venta->id . '.pdf', 'I');
    }

    public function VentasPDF()
    {
        if (!auth('web')->check()) {
            abort(403, 'Solo administradores pueden ver todas las ventas.');
        }

        $ajustes = Ajustes::find(1);
        $ventas  = Ventas::with(['cliente', 'proveedor'])->orderByDesc('id')->get();

        $pdf = new \Elibyy\TCPDF\TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('Tienda');
        $pdf->SetTitle('Ventas');
        $pdf->SetMargins(10, 10, 10, false);
        $pdf->SetAutoPageBreak(true, 20);
        $pdf->AddPage();

        $html = '<h3>Listado de Ventas</h3>
        <table border="1" cellpadding="5">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Cliente/Proveedor</th>
                    <th>Total</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>';

        foreach ($ventas as $venta) {
            $nombre = '—';
            if ($venta->cliente) {
                $nombre = $venta->cliente->nombre ?? 'Cliente';
            } elseif ($venta->proveedor) {
                $nombre = $venta->proveedor->nombre_empresa ?? 'Proveedor';
            }

            $html .= '<tr>
                <td>' . Carbon::parse($venta->fecha)->format('d/m/Y H:i') . '</td>
                <td>' . $nombre . '</td>
                <td>' . ($ajustes["moneda"] ?? '$') . number_format($venta->total, 2) . '</td>
                <td>' . ($venta->estado ?? '') . '</td>
            </tr>';
        }

        $html .= '</tbody></table>';

        $pdf->writeHTML($html, true, false, true, false, '');
        $pdf->Output('Ventas.pdf', 'I');
    }

    public function FiltrarVentas($fechaInicial, $fechaFinal)
    {
        $fi = $fechaInicial . ' 00:00';
        $ff = $fechaFinal . ' 23:59';
    
        $fechaInicio = Carbon::createFromFormat('Y-m-d H:i', $fi)->format('Y-m-d H:i:s');
        $fechaFin    = Carbon::createFromFormat('Y-m-d H:i', $ff)->format('Y-m-d H:i:s');
    
        $ajustes = Ajustes::find(1);
        if ($ajustes && !empty($ajustes["zona_horaria"])) {
            date_default_timezone_set($ajustes["zona_horaria"]);
        }
    
        $fechaHoy = date('Y-m-d'); // ✅ corregido
        $caja     = Cajas::whereDate('fecha', $fechaHoy)->first();
    
        $clientes = Clientes::all();
        $ventas   = Ventas::whereBetween('fecha', [$fechaInicio, $fechaFin])->get();
    
        $moneda = $ajustes["moneda"] ?? '$';
    
        return view('modulos.ventas.ventas', compact('caja', 'clientes', 'ventas', 'moneda'));
    }

    public function facturas()
    {
        $ventas = Ventas::with(['cliente','productosVenta.PRODUCTO'])->latest()->get();
        $ajustes = Ajustes::find(1);
    
        return view('modulos.facturas.index', compact('ventas','ajustes'));
    }
}
