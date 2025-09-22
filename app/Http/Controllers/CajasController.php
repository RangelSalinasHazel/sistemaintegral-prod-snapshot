<?php

namespace App\Http\Controllers;

use App\Models\Cajas;
use App\Models\Ajustes;
use App\Models\User;
use App\Models\Productos;
use App\Models\Clientes;
use App\Models\Ventas;
use App\Models\Compras;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use Carbon\Carbon;

class CajasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }



    /** 📌 Ver caja actual e historial */
    public function VerCaja()
    {
        $ajustes = Ajustes::find(1);
        $cajas   = Cajas::orderBy('fecha', 'desc')->get();

        $zonaHoraria = $ajustes->zona_horaria ?? 'UTC';
        if (!in_array($zonaHoraria, timezone_identifiers_list())) {
            $zonaHoraria = 'UTC';
        }
        date_default_timezone_set($zonaHoraria);

        // Caja actual del día (la más reciente de hoy)
        $fechaHoy = date('Y-m-d');
        $caja = Cajas::whereDate('fecha', $fechaHoy)
                    ->orderBy('fecha', 'desc')
                    ->first();

        // 🔥 Nuevo: ingresos por tienda (solo ventas finalizadas)
        $ingresosPorTienda = DB::table('ventas')
            ->select('id_cliente', DB::raw('SUM(total) as total'))
            ->whereDate('fecha', $fechaHoy)
            ->where('estado', 'like', 'Finalizada%')
            ->groupBy('id_cliente')
            ->get();
        return view('modulos.cajas.caja', compact('ajustes', 'cajas', 'caja', 'ingresosPorTienda'));
}





    /** 📌 Abrir nueva caja */
    public function AbrirCaja(Request $request, $donde)
    {
        // Cerrar cualquier caja abierta
        Cajas::where('estado', 'Abierta')->update(['estado' => 'Cerrada']);

        // ✅ Usamos función privada para crear la caja con fecha + hora
        $this->abrirNuevaCaja($request->saldo_inicial);

        return redirect('/' . $donde);
    }

    /** 📌 Abrir / Cerrar caja existente */
    public function AbrirCerrarCaja(Request $request)
    {
        Cajas::findOrFail($request->id_caja)->update(['estado' => $request->estado]);
        return redirect('/' . $request->donde);
    }

    /** 📌 Movimientos combinados de ventas y compras */
    public function MovimientosCaja()
    {
        $ventas  = Ventas::select('id', 'fecha', 'total')
                        ->orderBy('fecha', 'desc')
                        ->get();

        $compras = Compras::select('id', 'fecha_env as fecha', 'total')
                        ->orderBy('fecha_env', 'desc')
                        ->get();

        $movimientos = $ventas->map(function($v) {
            return [
                'id'     => $v->id,
                'fecha'  => $v->fecha,
                'tipo'   => 'Venta',
                'total'  => $v->total,
            ];
        })->merge(
            $compras->map(function($c) {
                return [
                    'id'     => $c->id,
                    'fecha'  => $c->fecha,
                    'tipo'   => 'Compra',
                    'total'  => $c->total,
                ];
            })
        )->sortByDesc('fecha');

        return view('modulos.cajas.movimientos', compact('movimientos'));
    }

    /** 📌 Informes */
    public function Informes()
    {
        $users     = User::count();
        $productos = Productos::count();
        $clientes  = Clientes::count();
        $ventas    = Ventas::count();
        $compras   = Compras::count();

        $ingresos = number_format(Ventas::sum('total'), 2, '.', ',');
        $egresos  = number_format(Compras::sum('total'), 2, '.', ',');

        $ajustes = Ajustes::find(1);
        $zonaHoraria = $ajustes->zona_horaria ?? 'UTC';
        date_default_timezone_set($zonaHoraria);

        $añoActual = date('Y');
        $mesActual = date('m');
        $mesActual2= date('n');

        $fecha = new \DateTime("{$añoActual}-{$mesActual}-01");

        $fecha->modify('-1 month'); $mesD  = $fecha->format('m');
        $fecha->modify('-1 month'); $mesT  = $fecha->format('m');
        $fecha->modify('-1 month'); $mesC  = $fecha->format('m');
        $fecha->modify('-1 month'); $mesCi = $fecha->format('m');
        $fecha->modify('-1 month'); $mesS  = $fecha->format('m');
        $fecha->modify('-1 month'); $mesSi = $fecha->format('m');

        // Ventas por mes
        $mesUno    = Ventas::where('fecha', 'LIKE', "{$añoActual}-{$mesActual}-%")->sum('total');
        $mesDos    = Ventas::where('fecha', 'LIKE', "{$añoActual}-{$mesD}-%")->sum('total');
        $mesTres   = Ventas::where('fecha', 'LIKE', "{$añoActual}-{$mesT}-%")->sum('total');
        $mesCuatro = Ventas::where('fecha', 'LIKE', "{$añoActual}-{$mesC}-%")->sum('total');
        $mesCinco  = Ventas::where('fecha', 'LIKE', "{$añoActual}-{$mesCi}-%")->sum('total');
        $mesSeis   = Ventas::where('fecha', 'LIKE', "{$añoActual}-{$mesS}-%")->sum('total');
        $mesSiete  = Ventas::where('fecha', 'LIKE', "{$añoActual}-{$mesSi}-%")->sum('total');

        // Compras por mes
        $mesUnoEg    = Compras::where('fecha_env', 'LIKE', "{$añoActual}-{$mesActual}-%")->sum('total');
        $mesDosEg    = Compras::where('fecha_env', 'LIKE', "{$añoActual}-{$mesD}-%")->sum('total');
        $mesTresEg   = Compras::where('fecha_env', 'LIKE', "{$añoActual}-{$mesT}-%")->sum('total');
        $mesCuatroEg = Compras::where('fecha_env', 'LIKE', "{$añoActual}-{$mesC}-%")->sum('total');
        $mesCincoEg  = Compras::where('fecha_env', 'LIKE', "{$añoActual}-{$mesCi}-%")->sum('total');
        $mesSeisEg   = Compras::where('fecha_env', 'LIKE', "{$añoActual}-{$mesS}-%")->sum('total');
        $mesSieteEg  = Compras::where('fecha_env', 'LIKE', "{$añoActual}-{$mesSi}-%")->sum('total');

        return view('modulos.informes.informes', compact(
            'users',
            'productos',
            'clientes',
            'ventas',
            'compras',
            'ingresos',
            'egresos',
            'ajustes',
            'mesUno',
            'mesDos',
            'mesTres',
            'mesCuatro',
            'mesCinco',
            'mesSeis',
            'mesSiete',
            'mesActual2',
            'mesUnoEg',
            'mesDosEg',
            'mesTresEg',
            'mesCuatroEg',
            'mesCincoEg',
            'mesSeisEg',
            'mesSieteEg',
        ));
    }

    // ================================
    // 🔹 Función privada reutilizable
    // ================================
    private function abrirNuevaCaja($saldoInicial = 0): Cajas
    {
        $fechaAhora = Carbon::now()->format('Y-m-d H:i:s');

        return Cajas::create([
            'fecha'         => $fechaAhora,
            'saldo_inicial' => $saldoInicial,
            'ingresos'      => 0,
            'egresos'       => 0,
            'estado'        => 'Abierta'
        ]);
    }
}
