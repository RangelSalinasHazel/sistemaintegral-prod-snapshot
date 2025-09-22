@extends('welcome')

@section('contenido')

<div class="content-wrapper">

    <section class="content-header">
        <h1><i class="fa fa-check-square-o "></i> Inventario</h1>
    </section>

    <section class="content">

        <div class="box">
            <div class="box-header">
                <h3>Compras Recibidas sin Verificar Stock: {{ $NumeroCompras }}</h3>
                <a href="{{ url('Control-Stock') }}">
                    <button class="btn btn-primary">Controlar Stock Compras</button>
                </a>
            </div>

            <div class="box-body">

                <table class="table table-bordered table-hover table-striped dt-responsive">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Imagen</th>
                            <th>Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($productos as $producto)
                        <tr>
                            <td>{{ $producto->nombre }} - {{ $producto->codigo }}</td>

                            @if($producto->imagen == '')
                                <td><img src="{{ url('storage/Productos/producto.png') }}" width="50"></td>
                            @else
                                <td><img src="{{ url('storage/'.$producto->imagen) }}" width="50"></td>
                            @endif

                            <td>
                                @if($producto->stock >= 11 && $producto->stock < 20)
                                    <button class="btn btn-warning">{{ $producto->stock }}</button>
                                @elseif($producto->stock <= 10)
                                    <button class="btn btn-danger">{{ $producto->stock }}</button>
                                @else
                                    <button class="btn btn-success">{{ $producto->stock }}</button>
                                @endif
                            </td>

                            <td>
                                <button type="button"
                                        class="btn btn-primary btnEditarStock"
                                        data-id="{{ $producto->id }}">
                                    Editar Stock
                                </button>

                                {{-- Botón eliminar (usa el handler genérico del layout) --}}
                                <button type="button"
                                        class="btn btn-danger btn-delete"
                                        data-action="{{ url('Eliminar-Producto/'.$producto->id) }}"
                                        data-title='¿Eliminar "{{ $producto->nombre }}"?'
                                        style="margin-left:6px;">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>

        </div>

    </section>

</div>


{{-- Modal: Editar Stock --}}
<div class="modal fade" id="EditarStock" tabindex="-1" role="dialog" aria-labelledby="EditarStockLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form method="post" action="{{ url('Actualizar-Stock') }}">
                @csrf
                @method('put')

                <div class="modal-body">
                    <div class="box-body">
                        <div class="form-group">
                            <h2>Stock:</h2>
                            <input type="number" class="form-control input-lg" id="StockEditar" name="stock" min="0" step="any" required>
                            <input type="hidden" class="form-control input-lg" id="idProducto" name="id_producto" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Guardar</button>
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Cerrar</button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection


@push('scripts')
<script>
  // Abrir modal y precargar datos por AJAX
  $(document).on('click', '.btnEditarStock', function () {
    const id = $(this).data('id');

    $.get(`{{ url('Editar-Stock') }}/${id}`)
      .done(function (res) {
        // res esperado: { id, stock }
        $('#StockEditar').val(res.stock);
        $('#idProducto').val(res.id);
        $('#EditarStock').modal('show');
      })
      .fail(function () {
        Swal.fire('Error', 'No se pudo cargar la información del producto', 'error');
      });
  });
</script>
@endpush
