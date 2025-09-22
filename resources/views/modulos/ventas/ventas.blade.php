@extends('welcome')
@section('contenido')
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-shopping-cart"></i> Ventas</h1>
    </section>

    <section class="content">
        <div class="box">
            <div class="box-header">

                @if($caja == null)
                    <div class="bg-red">
                        <h4>Debe Abrir Caja para hacer un Pedido</h4>
                        <button class="btn btn-success" data-toggle="modal" data-target="#AbrirCaja">Abrir Caja</button>
                    </div>
                @else
                    @if($caja->estado != 'Abierta')
                        <div class="bg-red">
                            <h4>Debe Abrir Caja para hacer un Pedido</h4>
                            <form method="post" action="{{ url('Cajas') }}">
                                @csrf
                                <input type="hidden" name="id_caja" value="{{ $caja->id }}">
                                <input type="hidden" name="estado" value="Abierta">
                                <input type="hidden" name="donde" value="Ventas">
                                <button type="submit" class="btn btn-success">Abrir Caja de nuevo</button>
                            </form>
                        </div>
                    @else
                        <form action="" method="post">
                            @csrf
                            <div class="form-group">
                                <h2>Cliente: </h2>
                                <select name="id_cliente" class="form-control select2" style="width:30%" required>
                                    <option value="">Seleccionar....</option>
                                    @foreach ($clientes as $cliente)
                                        <option value="{{ $cliente->id }}">{{ $cliente->nombre }} - {{ $cliente->documento }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-primary">Crear Venta</button>
                            </div>
                        </form>
                    @endif
                @endif

                <div class="col-md-4">
                    <h3>Fecha Inicial:</h3>
                    <input type="date" id="fechaI" class="form-control">
                </div>
                <div class="col-md-4">
                    <h3>Fecha Final:</h3>
                    <input type="date" id="fechaF" class="form-control">
                </div>

                <div class="col-md-4 filtrarVentas">
                    <h3>&nbsp;</h3>
                    <button type="button" class="btn btn-warning btnFiltrarVentas">Filtrar</button>
                    <a href="{{ url('Ventas-PDF') }}" target="_blank" rel="noopener">
                        <button type="button" class="btn btn-default">Generar PDF</button>
                    </a>
                </div>
            </div>

            <div class="box-body">
                <table class="table table-bordered table-hover table-striped dt-responsive">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th style="width:210px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ventas as $venta)
                            @php
                                $totalFmt = number_format((float) $venta->total, 2, '.', ',');
                            @endphp
                            <tr>
                                <td>{{ $venta->fecha }}</td>

                                {{-- Relación segura al cliente (ajusta si usas $venta->CLIENTE) --}}
                                <td>{{ data_get($venta, 'cliente.nombre', data_get($venta, 'CLIENTE.nombre', 'Sin cliente')) }}</td>

                                <td>{{ $moneda }} {{ $totalFmt }}</td>

                                <td>
                                    <button class="btn btn-xs {{ $venta->estado === 'Creada' ? 'btn-warning' : 'btn-success' }}">
                                        {{ $venta->estado }}
                                    </button>
                                </td>

                                <td>
                                    <a href="{{ url('Venta/'.$venta->id) }}" class="btn btn-primary btn-xs">
                                        Ver Venta
                                    </a>

                                    {{-- Botón Factura PDF (solo cuando está finalizada y con total > 0) --}}
                                    @if ($venta->estado === 'Finalizada' && (float) $venta->total > 0)
                                        <a href="{{ route('venta.factura', $venta->id) }}"
                                           class="btn btn-xs btn-default"
                                           target="_blank" rel="noopener"
                                           title="Factura PDF">
                                            <i class="fa fa-file-pdf-o"></i>
                                        </a>
                                    @endif

                                    {{-- Eliminar solo si está creada y sin monto --}}
                                    @if ($venta->estado === 'Creada' && (float) $venta->total === 0.0)
                                        <button class="btn btn-danger btn-xs btnEliminarVenta">
                                            Eliminar
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </section>
</div>

<div id="AbrirCaja" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" action="{{ url('AbrirCaja/Ventas') }}">
                @csrf
                <div class="modal-body">
                    <div class="box-body">
                        <div class="form-group">
                            <h2>Saldo Inicial:</h2>
                            <input type="text" class="form-control input-lg" name="saldo_inicial" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success" type="submit">Abrir Caja</button>
                    <button class="btn btn-danger" type="button" data-dismiss="modal">Cerrar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
