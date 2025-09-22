@extends('welcome')

@section('contenido')
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-fax"></i> Caja</h1>
    </section>
    <section class="content">
        <div class="box">
            <div class="box-body">
                
                @if($caja)
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                @php
                                    $ingresos = number_format(floatval($caja->ingresos), 2, '.', ',');
                                @endphp
                                <td class="bg-green"><h4>INGRESOS</h4></td>
                                <td class="bg-green" style="font-size: 20px">
                                    {{ $ajustes->moneda }} {{ $ingresos }}
                                </td>
                            </tr>

                            <tr>
                                @php
                                    $egresos = number_format(floatval($caja->egresos), 2, '.', ',');
                                @endphp
                                <td class="bg-red"><h4>EGRESOS</h4></td>
                                <td class="bg-red" style="font-size: 20px">
                                    {{ $ajustes->moneda }} {{ $egresos }}
                                </td>
                            </tr>

                            <tr>
                                @php
                                    $total = number_format(
                                        floatval($caja->ingresos - $caja->egresos),
                                        2, '.', ','
                                    );
                                @endphp
                                <td class="bg-primary"><h4>TOTAL</h4></td>
                                <td class="bg-primary" style="font-size: 20px">
                                    {{ $ajustes->moneda }} {{ $total }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <div class="alert alert-info">
                        No hay caja abierta ni movimientos registrados en la fecha actual.
                    </div>
                @endif

                <hr>

                <h3>Historial de Cajas</h3>

                <table class="table table-bordered table-hover table-striped dt-responsive">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Ingresos</th>
                            <th>Egresos</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($cajas as $cajaItem)
                            <tr>
                                <td>{{ $cajaItem->fecha }}</td>
                                <td>{{ $ajustes->moneda }} {{ number_format(floatval($cajaItem->ingresos), 2, '.', ',') }}</td>
                                <td>{{ $ajustes->moneda }} {{ number_format(floatval($cajaItem->egresos), 2, '.', ',') }}</td>
                                <td>{{ $ajustes->moneda }} {{ number_format(floatval($cajaItem->ingresos - $cajaItem->egresos), 2, '.', ',') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">No hay registros de cajas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
            <hr>
        <h3>Ingresos por Tienda (Hoy)</h3>

        <table class="table table-bordered table-hover table-striped">
            <thead>
                <tr>
                    <th>Tienda / Cliente</th>
                    <th>Total Ingresos</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ingresosPorTienda as $row)
                    @php
                        $cliente = \App\Models\Clientes::find($row->id_cliente);
                    @endphp
                    <tr>
                        <td>{{ $cliente->nombre ?? 'Cliente #'.$row->id_cliente }}</td>
                        <td>{{ $ajustes->moneda }} {{ number_format($row->total, 2, '.', ',') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center">No hay ingresos registrados hoy.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        </div>
    </section>
</div>
@endsection
