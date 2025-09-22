@extends('welcome')

@section('contenido')

<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-cubes"></i> Gestor de Productos</h1>
    </section>

    <section class="content">

        <div class="box">

            <div class="box-header">
                <button class="btn btn-primary" data-toggle="modal" data-target="#AgregarProducto">
                    Agregar Producto
                </button>
            </div>

            <div class="box-body">
                <table class="table table-bordered table-hover table-striped dt-responsive">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Código</th>
                            <th>Imagen</th>
                            <th>Descripción</th>
                            <th>Precio Compra</th>
                            <th>Precio Venta</th>
                            <th>Stock</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($productos as $producto)
                        <tr>
                            <td>{{ $producto->nombre }}</td>
                            <td>{{ $producto->codigo }}</td>

                            <td>
                                <img
                                  src="{{ $producto->imagen ? url('storage/'.$producto->imagen) : url('storage/Productos/producto.png') }}"
                                  width="50" alt="Img">
                            </td>

                            <td>{!! $producto->descripcion !!}</td>

                            <td>{{ $ajustes->moneda }} {{ number_format($producto->precio_compra, 2, '.', ',') }}</td>
                            <td>{{ $ajustes->moneda }} {{ number_format($producto->precio_venta, 2, '.', ',') }}</td>

                            <td>
                                @if($producto->stock <= 10)
                                    <button class="btn btn-danger">{{ $producto->stock }}</button>
                                @elseif($producto->stock < 20)
                                    <button class="btn btn-warning">{{ $producto->stock }}</button>
                                @else
                                    <button class="btn btn-success">{{ $producto->stock }}</button>
                                @endif
                            </td>

                            <td>
                                {{-- EDITAR --}}
                                <button type="button"
                                        class="btn btn-success btnEditarProducto"
                                        data-toggle="modal"
                                        data-target="#EditarProducto"
                                        data-id="{{ $producto->id }}">
                                    <i class="fa fa-pencil"></i>
                                </button>

                                {{-- ELIMINAR (usa handler genérico del welcome) --}}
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

{{-- ==================== MODAL: AGREGAR ==================== --}}
<div id="AgregarProducto" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data" action="{{ url('Productos') }}">
                @csrf

                <div class="modal-body">
                    <div class="box-body">

                        <div class="form-group">
                            <h2>Nombre</h2>
                            <input type="text" class="form-control input-lg" name="nombre" required>
                        </div>

                        <div class="form-group">
                            <h2>Categoría</h2>
                            <select class="form-control input-lg select2" name="id_categoria" required style="width:100%;">
                                <option value="">Seleccionar...</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <h2>Código</h2>
                                <input type="text" class="form-control input-lg" name="codigo" required>
                            </div>

                            <div class="form-group col-md-6">
                                <h2>Stock</h2>
                                <input type="number" class="form-control input-lg" name="stock" min="0" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <h2>Imagen</h2>
                            <input type="file" class="form-control input-lg" name="imagen">
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <h2>Precio Compra</h2>
                                <input type="text" class="form-control input-lg" name="precio_compra" required>
                            </div>

                            <div class="form-group col-md-6">
                                <h2>Precio Venta</h2>
                                <input type="text" class="form-control input-lg" name="precio_venta" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <h2>Descripción</h2>
                            <textarea name="descripcion" id="editor"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-primary" type="submit">Agregar</button>
                    <button class="btn btn-danger" type="button" data-dismiss="modal">Cerrar</button>
                </div>

            </form>
        </div>
    </div>
</div>

{{-- ==================== MODAL: EDITAR ==================== --}}
<div id="EditarProducto" class="modal fade">
    <div class="modal-dialog">
        <div class="modal-content">

            {{-- El action va a: Actualizar-Producto (sin id) y mandamos id oculto --}}
            <form method="post" enctype="multipart/form-data" id="formEditarProducto" action="{{ url('Actualizar-Producto') }}">
                @csrf
                @method('put')
                <input type="hidden" name="id_producto" id="idProductoE">

                <div class="modal-body">
                    <div class="box-body">

                        <div class="form-group">
                            <h2>Nombre</h2>
                            <input type="text" class="form-control input-lg" name="nombre" id="nombreE" required>
                        </div>

                        <div class="form-group">
                            <h2>Categoría</h2>
                            <select class="form-control input-lg" name="id_categoria" id="id_categoriaE" required style="width:100%;">
                                <option value="">Seleccionar...</option>
                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <h2>Código</h2>
                                <input type="text" class="form-control input-lg" name="codigo" id="codigoE" required>
                            </div>

                            <div class="form-group col-md-6">
                                <h2>Stock</h2>
                                <input type="number" class="form-control input-lg" name="stock" id="stockE" min="0" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <h2>Imagen</h2>
                            <input type="file" class="form-control input-lg" name="imagen">
                            <img src="" id="imagenE" style="max-height:70px;margin-top:6px" alt="Prev">
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <h2>Precio Compra</h2>
                                <input type="text" class="form-control input-lg" name="precio_compra" id="precio_compraE" required>
                            </div>

                            <div class="form-group col-md-6">
                                <h2>Precio Venta</h2>
                                <input type="text" class="form-control input-lg" name="precio_venta" id="precio_ventaE" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <h2>Descripción</h2>
                            <textarea name="descripcion" id="editor2"></textarea>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-success" type="submit">Editar Producto</button>
                    <button class="btn btn-danger" type="button" data-dismiss="modal">Cancelar</button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
  // Abrir modal de edición: carga datos por AJAX y llena el form
  $(document).on('click', '.btnEditarProducto', function () {
    const id = $(this).data('id');

    // Usamos tu ruta existente: GET Editar-Producto/{id}
    $.get(`{{ url('Editar-Producto') }}/${id}`)
      .done(function (p) {
        // Guarda id para el update (POST->PUT sin id en URL)
        $('#idProductoE').val(p.id);

        $('#nombreE').val(p.nombre);
        $('#codigoE').val(p.codigo);
        $('#stockE').val(p.stock);

        $('#id_categoriaE').val(p.id_categoria).trigger('change');

        $('#precio_compraE').val(p.precio_compra);
        $('#precio_ventaE').val(p.precio_venta);

        if (p.imagen_url) { $('#imagenE').attr('src', p.imagen_url); }
        else { $('#imagenE').attr('src',''); }

        if (window.CKEDITOR) {
          if (CKEDITOR.instances.editor2) {
            CKEDITOR.instances.editor2.setData(p.descripcion || '');
          } else {
            CKEDITOR.replace('editor2');
            CKEDITOR.instances.editor2.setData(p.descripcion || '');
          }
        } else {
          $('#editor2').val(p.descripcion || '');
        }
      })
      .fail(function(){
        Swal.fire('Error','No se pudo cargar el producto','error');
      });
  });
</script>
@endpush
