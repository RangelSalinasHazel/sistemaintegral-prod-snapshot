<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Ajustes;
use App\Models\ProductosVenta;
use Carbon\Carbon;

class KpiController extends Controller
{
    public function index()
    {
        $ajustes = Ajustes::find(1);
        $hoy     = Carbon::now()->format('Y-m-d');

        // 🔹 Ingresos y ventas del día
        $ingresosHoy = DB::table('ventas')
            ->whereDate('fecha', $hoy)
            ->where('estado', 'like', 'Finalizada%')
            ->sum('total');

        $ventasHoy = DB::table('ventas')
            ->whereDate('fecha', $hoy)
            ->where('estado', 'like', 'Finalizada%')
            ->count();

        $ticketPromedio = $ventasHoy > 0 ? $ingresosHoy / $ventasHoy : 0;

        // 🔹 Cliente con mayor gasto hoy
        $clienteTop = DB::table('ventas')
            ->select('id_cliente', DB::raw('SUM(total) as total'))
            ->whereDate('fecha', $hoy)
            ->where('estado', 'like', 'Finalizada%')
            ->groupBy('id_cliente')
            ->orderByDesc('total')
            ->first();

        // 🔹 Producto más vendido hoy (uno solo)
        $productoTop = DB::table('productos_venta as pv')
            ->join('ventas as v', 'v.id', '=', 'pv.id_venta')
            ->select('pv.id_producto', DB::raw('SUM(pv.cantidad) as cantidad'))
            ->whereDate('v.fecha', $hoy)
            ->where('v.estado', 'like', 'Finalizada%')
            ->groupBy('pv.id_producto')
            ->orderByDesc('cantidad')
            ->first();

        // 🔹 Top N productos (para gráficas)
        $topProductos = ProductosVenta::selectRaw('id_producto, SUM(cantidad) as total_vendidos')
            ->with('PRODUCTO')
            ->groupBy('id_producto')
            ->orderByDesc('total_vendidos')
            ->limit(5)
            ->get();




            $ventasSemana = DB::table('ventas')
            ->select(DB::raw('DATE(fecha) as fecha'), DB::raw('SUM(total) as total'))
            ->where('estado', 'like', 'Finalizada%')
            ->where('fecha', '>=', Carbon::now()->subDays(6)) // últimos 7 días contando hoy
            ->groupBy(DB::raw('DATE(fecha)'))
            ->orderBy('fecha', 'asc')
            ->get();
            
            

            return view('modulos.informes.kpis', compact(
                'ajustes',
                'ingresosHoy',
                'ventasHoy',
                'ticketPromedio',
                'clienteTop',
                'productoTop',
                'topProductos',
                'ventasSemana'
            ));
            
    }
}
