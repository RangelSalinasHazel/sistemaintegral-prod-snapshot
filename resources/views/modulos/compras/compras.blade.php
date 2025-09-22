@extends('welcome')
@section('contenido')
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-cart-plus" >Compras - Pedidos</i></h1>
    </section>
    <section class="content">
        <div class="box">
            <div class="box-header">
                @if($caja == null)
                    <div class="bg-red">
                        <h4>Debe Abrir Caja para hacer un Pedido</h4>
                        <button class="btn btn-success" data-toggle="modal" data-target="#AbrirCaja">
                            Abrir Caja
                        </button>
                    </div>
                @else
                    @if($caja->estado != 'Abierta')

                    @else
                        <form method="post">
                            @csrf
                            <div class="col-md-3">
                                <h4>Salida</h4>
                                <input type="date" class="form-control" name="fecha_env" required>
                            </div>

                            <div class="col-md-3">
                                <h4>Llegada</h4>
                                <input type="date" class="form-control" name="fecha_ent" required>
                            </div>

                            <div class="col-md-3">
                                <br><br>
                                <button class="btn btn-warning" type="button" data-toggle="modal" data-target="#Nota">
                                    Agregar Nota
                                </button>



                                <div id="Nota" class="modal fade">
                                    <div class="modal-dialog">
                                        <div class="modal-content">

                                                <div class="modal-body">
                                                    <div class="box-body">
                                                       <textarea name="nota" id="editor"></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-warning" type="submit">Listo </button>

                                                </div>

                                        </div>
                                    </div>
                                </div>



                            </div>
                            <br> <br>
                            <button  type="submit" class="btn btn-primary">Crear pedido </button>

                        </form>
                    @endif
                @endif
            </div>


            <div class="box-body">
                <table class="table table-bordered table-hover table-striped dt-responsive">
                    <thead>
                        <tr>
                            <th>Salida</th>
                            <th>Llegada</th>
                            <th>Nota</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($compras as $compra)
                        <tr>
                            <td>{{ $compra->fecha_env }}</td>
                            <td>{{ $compra->fecha_ent }}</td>
                            <td>{!! $compra->nota !!}</td>

                            @php
                            $total = floatval($compra->total);
                            $totalFinal = number_format($total, 2, '.', ',');
                            @endphp

                            <td>{{ $moneda }} {{ $totalFinal }}</td>

                            @if($compra->estado == 'Solicitado')
                                <td>
                                    <button class="btn btn-primary btn-xs">{{ $compra->estado }}</button>
                                </td>
                            @elseif($compra->estado == 'En Camino')
                                <td>
                                    <button class="btn btn-warning btn-xs">{{ $compra->estado }}</button>
                                </td>
                            @else
                                <td>
                                    <button class="btn btn-success btn-xs">{{ $compra->estado }}</button>
                                </td>
                            @endif

                            <td>
                                <a href="{{ url('Compra/' . $compra->id) }}">
                                    <button class="btn btn-primary">Gestionar</button>
                                </a>

                                @if($compra->estado != 'Recibido' && $compra->estado != 'Recibido-check')

                                    <button type="button" class="btn btn-danger CancelarCompra"
                                            Cid="{{ $compra->id }}">
                                        <i class="fa fa-times"></i>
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
            <form method="post" action="{{ url('AbrirCaja/Compras') }}">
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
