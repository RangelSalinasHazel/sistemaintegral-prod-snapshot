@extends('welcome')

@section('contenido')

<div class="content-wrapper">

    <section class="content-header">
        <h1>Gestionar la Compra ID: {{ $compra->id }}</h1>
        <h4>Fecha de Salida: {{ $compra->fecha_env }}</h4>
        <h4>Fecha de Llegada: {{ $compra->fecha_ent }}</h4>

        @if($compra->estado == 'Solicitado')
            <h3>Estado Actual: <button class="btn btn-primary">Solicitado</button></h3>
            <br>
            <form method="post" action="{{ url('Cambiar-Estado-Pedido/'.$compra->id) }}">
                @csrf
                @method('put')
                <input type="hidden" name="totalCompra" value="{{ $totalCompra }}">
                Cambiar a: <button type="submit" class="btn btn-warning">En Camino</button>
            </form>
        @elseif($compra->estado == 'En Camino')

           <h3>Estado Actual: <button class="btn btn-warning">En Camino</button></h3>
            <br>
            <form method="post" action="{{ url('Cambiar-Estado-Pedido/'.$compra->id) }}">
                @csrf
                @method('put')
                Cambiar a: <button type="submit" class="btn btn-success">Recibido</button>
            </form>

        @else


        <h3>Estado Actual: <button class="btn btn-success">Recibido</button></h3>
        @endif

        <br>
        @php
            $tot=floatval($totalCompra);
            $total=number_format($tot, 2, '.',',');
        @endphp
        <h3>Total: {{ $moneda }} {{ $totalCompra }}</h3>
    </section>

    <section class="content">
        <div class="box">
            <div class="box-body">
                @if($compra->estado != 'Recibido' && $compra->estado != 'Recibido-check')
                    <h2>Agregar Productos</h2>
                    <h4>Registrados:</h4>

                    <form method="post">
                        @csrf
                        <div class="col-md-3">
                            <select name="id_producto" class="form-control select2" required>
                                @foreach($productos as $producto)
                                    <option value="{{ $producto->id }}">{{ $producto->nombre }}</option>
                                @endforeach



                            </select>
                        </div>

                        <div class="col-md-4">
                            <input type="number" name="cantidad" class="form-control" min="1" placeholder="Cantidad" required>
                            <input type="hidden" name="id_compra" value="{{ $compra->id }}">
                        </div>
                        <button type="submit"  class="btn btn-primary"> Agregar A la compra </button>
                    </form>
                    <hr>

                @endif

                <table class="table table-bordered table-hover table-striped dt-responsive">

                    <thead>

                        <tr>
                            <th>Producto</th>
                            <th>Imagen</th>
                            <th>Cantidad</th>
                            <th>Precio Compra / u</th>
                            <th>Total</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($productosCompra as $prodCompra)

                        <tr>
                            <td>{{ $prodCompra->PRODUCTO->nombre }}</td>
                            @if($prodCompra->PRODUCTO->imagen == '')
                                <td><img src="{{ url('storage/Productos/producto.png') }}" width="50px"></td>
                            @else
                                <td><img src="{{ url('storage/'. $prodCompra->PRODUCTO->imagen) }}" width="50px"></td>
                            @endif

                            <td>{{ $prodCompra->cantidad }}</td>

                            @php
                                $tot = floatval($prodCompra->PRODUCTO->precio_compra);
                                $precio_compra = number_format($tot, 2, '.', ',');
                            @endphp
                            <td>{{ $moneda }} {{ $precio_compra }}</td>

                            @php
                                $tot = floatval($prodCompra->PRODUCTO->precio_compra * $prodCompra->cantidad);
                                $total = number_format($tot, 2, '.', ',');
                            @endphp
                            <td>{{ $moneda }} {{ $total }}</td>

                            <td>
                                @if($compra->estado != 'Recibido' && $compra->estado != 'Recibido-check')
                                    <button type="button" class="btn btn-danger QuitarProductoCompra"
                                            Pid="{{ $prodCompra->id }}"
                                            Cid="{{ $compra->id }}"
                                            ruta="{{ url('') }}">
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
@endsection
