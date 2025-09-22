@extends('welcome')

@section('contenido')
<style>
  .main-sidebar,
  .sidebar-menu,
  .main-header .logo,
  .main-header .sidebar-toggle { display: none !important; }

  .content-wrapper,
  .main-footer { margin-left: 0 !important; }

  .main-header .navbar { margin-left: 0 !important; }

  .product-img {
    width: 100%;
    max-height: 160px;
    object-fit: cover;
    border-radius: 4px;
    margin-bottom: 10px;
  }
</style>

<script>
  document.addEventListener('click', function(e){
    if (e.target.closest('.sidebar-toggle, [data-widget="pushmenu"], [data-toggle="offcanvas"]')) {
      e.preventDefault();
      e.stopPropagation();
    }
  }, true);
</script>

<div class="content-wrapper">
  <section class="content-header">
    <h1>
      Tienda — Vendedor
      <small>Cliente: {{ $cliente->nombre }} | Vendedor: {{ Auth::user()->name }}</small>
    </h1>
  </section>

  <section class="content">
    {{-- ALERTAS --}}
    @if(session('ok'))    <div class="alert alert-success">{{ session('ok') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="row">
      {{-- LISTA DE PRODUCTOS --}}
      <div class="col-md-8">
        <div class="box">
          <div class="box-header with-border">
            <h3 class="box-title">Productos</h3>

            <form class="pull-right" method="get" action="{{ route('vendedor.tienda') }}">
              <input type="hidden" name="cliente_id" value="{{ $cliente->id }}">
              <div class="input-group" style="max-width:320px;">
                <input type="text" class="form-control" name="q" value="{{ request('q') }}" placeholder="Buscar producto...">
                <span class="input-group-btn">
                  <button class="btn btn-default" type="submit"><i class="fa fa-search"></i></button>
                </span>
              </div>
            </form>
          </div>

          <div class="box-body">
            @if($productos->isEmpty())
              <p class="text-muted">No hay productos que mostrar.</p>
            @else
              <div class="row">
                @foreach ($productos as $p)
                  <div class="col-sm-6 col-md-4">
                    <div class="panel panel-default h-100">
                      <div class="panel-body text-center d-flex flex-column">
                        {{-- Imagen --}}
                        @if(!empty($p->imagen))
                          <img class="product-img" src="{{ Storage::url($p->imagen) }}" alt="{{ $p->nombre }}">
                        @else
                          <img class="product-img" src="{{ asset('storage/Productos/producto.png') }}" alt="Sin imagen">
                        @endif

                        {{-- Nombre --}}
                        <h5 class="fw-bold">{{ $p->nombre }}</h5>

                        {{-- Descripción segura --}}
                        @if(isset($p->descripcion) && $p->descripcion)
                          <p class="text-muted small">
                            {{ \Illuminate\Support\Str::limit(strip_tags($p->descripcion), 80) }}
                          </p>
                        @endif

                        {{-- Precio --}}
                        <p class="lead text-primary mb-1">
                          {{ $moneda }}{{ number_format($p->precio_venta ?? $p->precio ?? 0, 2) }}
                        </p>

                        {{-- Stock --}}
                        @if(isset($p->stock))
                          <p class="text-muted mb-2">Stock: {{ $p->stock }}</p>
                        @endif

                        {{-- Formulario agregar --}}
                        <form method="post" action="{{ route('vendedor.tienda.add') }}" class="mt-auto">
                          @csrf
                          <input type="hidden" name="cliente_id" value="{{ $cliente->id }}">
                          <input type="hidden" name="producto_id" value="{{ $p->id }}">
                          <div class="input-group">
                            <input type="number" class="form-control" name="cantidad" value="1" min="1">
                            <span class="input-group-btn">
                              <button class="btn btn-primary" type="submit">
                                <i class="fa fa-cart-plus"></i> Agregar
                              </button>
                            </span>
                          </div>
                        </form>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
            @endif
          </div>
        </div>
      </div>

      {{-- CARRITO --}}
      <div class="col-md-4">
        <div class="box box-success">
          <div class="box-header with-border">
            <h3 class="box-title">Carrito</h3>
          </div>
          <div class="box-body">
            @if(empty($carrito['items']))
              <p class="text-muted">Sin productos.</p>
            @else
              <table class="table table-condensed">
                <thead>
                  <tr>
                    <th>Producto</th>
                    <th class="text-right">Cant</th>
                    <th class="text-right">Subtotal</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($carrito['items'] as $it)
                    <tr>
                      <td>{{ $it['nombre'] }}</td>
                      <td class="text-right">{{ $it['cantidad'] }}</td>
                      <td class="text-right">{{ $moneda }}{{ number_format($it['subtotal'],2) }}</td>
                      <td class="text-right">
                        <form method="post" action="{{ route('vendedor.tienda.remove') }}" style="display:inline;">
                          @csrf
                          <input type="hidden" name="cliente_id" value="{{ $cliente->id }}">
                          <input type="hidden" name="producto_id" value="{{ $it['id'] }}">
                          <input type="hidden" name="cantidad" value="1">
                          <button class="btn btn-xs btn-warning" title="Quitar 1" type="submit">
                            <i class="fa fa-minus"></i>
                          </button>
                        </form>
                        <form method="post" action="{{ route('vendedor.tienda.remove') }}" style="display:inline;">
                          @csrf
                          <input type="hidden" name="cliente_id" value="{{ $cliente->id }}">
                          <input type="hidden" name="producto_id" value="{{ $it['id'] }}">
                          <input type="hidden" name="eliminar" value="1">
                          <button class="btn btn-xs btn-danger" title="Eliminar" type="submit">
                            <i class="fa fa-trash"></i>
                          </button>
                        </form>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
                <tfoot>
                  <tr>
                    <th class="text-right" colspan="2">Subtotal</th>
                    <th class="text-right">{{ $moneda }}{{ number_format($carrito['subtotal'],2) }}</th>
                    <th></th>
                  </tr>
                  <tr>
                    <th class="text-right" colspan="2">Impuestos</th>
                    <th class="text-right">{{ $moneda }}{{ number_format($carrito['impuestos'],2) }}</th>
                    <th></th>
                  </tr>
                  <tr>
                    <th class="text-right" colspan="2">Total</th>
                    <th class="text-right">{{ $moneda }}{{ number_format($carrito['total'],2) }}</th>
                    <th></th>
                  </tr>
                </tfoot>
              </table>

              {{-- FINALIZAR: MP u otros métodos --}}
              <form method="post" action="{{ route('vendedor.tienda.finalizar') }}">
                @csrf
                <input type="hidden" name="cliente_id" value="{{ $cliente->id }}">

                <div class="form-group">
                  <label for="metodo_pago">Método de pago</label>
                  <select id="metodo_pago" name="metodo_pago" class="form-control" required>
                    <option value="Efectivo">Efectivo</option>
                    <option value="Tarjeta">Tarjeta</option>
                    <option value="Transferencia">Transferencia</option>
                    <option value="mercado_pago">Mercado Pago</option>
                  </select>
                </div>

                <div id="monto_wrap" class="form-group">
                  <label for="monto">Monto</label>
                  <input
                    id="monto"
                    type="number"
                    step="0.01"
                    min="0"
                    class="form-control"
                    name="monto"
                    value="{{ number_format($carrito['total'] ?? 0, 2, '.', '') }}"
                    required
                  >
                  <small id="monto_hint" class="text-muted">Debe coincidir con el total.</small>
                </div>

                <button class="btn btn-success btn-block" type="submit">
                  <i class="fa fa-check"></i> Finalizar venta
                </button>
              </form>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var metodo = document.getElementById('metodo_pago');
    var wrap   = document.getElementById('monto_wrap');
    var monto  = document.getElementById('monto');

    function syncMontoVisibility(){
      if (!metodo) return;
      if (metodo.value === 'mercado_pago') {
        wrap.style.display = 'none';
        if (monto) monto.removeAttribute('required');
      } else {
        wrap.style.display = '';
        if (monto) monto.setAttribute('required', 'required');
      }
    }

    if (metodo) {
      metodo.addEventListener('change', syncMontoVisibility);
      syncMontoVisibility();
    }
  });
</script>
@endsection
