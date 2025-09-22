@extends('estructurabasica-cliente')

@section('contenido')
<style>
  .product-card { height:100%; border-radius:6px; }
  .product-card .panel-body{
    display:flex; flex-direction:column; height:100%; text-align:center; padding:14px;
  }
  .product-card .name{ font-size:15px; font-weight:600; line-height:1.2; }
  .product-card .desc{ margin-top:6px; color:#777; }
  .product-card .meta{ margin:12px 0; }
  .product-card .add-btn{ margin-top:auto; }
  .product-img{
    width:100%; max-height:140px; object-fit:cover; border-radius:4px; margin-bottom:10px;
  }
</style>

<div class="content-wrapper">
  <section class="content-header">
    <h1 class="fa fa-shopping-cart">
      <span>Tienda</span>
      <small>Carrito de compras</small>
    </h1>

    {{-- Mensajes flash --}}
    @if(session('ok'))   <div class="alert alert-success">{{ session('ok') }}</div> @endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul style="margin-bottom:0;">
          @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif
  </section>

  <section class="content">
    <div class="row">
      {{-- ===================== LISTA DE PRODUCTOS ===================== --}}
      <div class="col-md-8">
        <div class="box">
          <div class="box-header with-border" style="display:flex; align-items:center; gap:12px;">
            <h3 class="box-title" style="margin-right:auto;">Productos disponibles</h3>

            {{-- Buscador --}}
            <form method="GET" class="form-inline" style="margin:0;">
              <div class="input-group input-group-sm">
                <input type="text" name="q" class="form-control" placeholder="Buscar..." value="{{ request('q') }}">
                <span class="input-group-btn">
                  <button class="btn btn-default" type="submit"><i class="fa fa-search"></i></button>
                </span>
              </div>
            </form>
          </div>

          <div class="box-body">
            @if($productos->isEmpty())
              <p class="text-muted">No hay productos disponibles.</p>
            @else
              @php
                $singleCenter = $productos->count() === 1;
                $colClass = $singleCenter ? 'col-sm-6 col-md-4 col-md-offset-4' : 'col-sm-6 col-md-4';
              @endphp

              {{-- === GRID DE TARJETAS DE PRODUCTO === --}}
              <div class="row">
                @foreach($productos as $p)
                  <div class="{{ $colClass }}" style="margin-bottom:12px;">
                    <div class="panel panel-default product-card">
                      <div class="panel-body">
                        {{-- Imagen --}}
                        @if(!empty($p->imagen))
                          <img class="product-img" src="{{ Storage::url($p->imagen) }}" alt="{{ $p->nombre }}">
                        @else
                          <img class="product-img" src="{{ asset('storage/Productos/producto.png') }}" alt="Sin imagen">
                        @endif

                        {{-- Nombre --}}
                        <div class="name">{{ $p->nombre }}</div>

                        {{-- Descripción segura --}}
                        @if(isset($p->descripcion) && $p->descripcion)
                          <div class="desc">
                            {{ \Illuminate\Support\Str::limit(strip_tags($p->descripcion), 80) }}
                          </div>
                        @endif

                        {{-- Precio y stock (centro) --}}
                        <div class="meta">
                          <span class="label label-primary">
                            {{ $moneda }} {{ number_format($p->precio_venta ?? $p->precio ?? 0, 2) }}
                          </span>
                          @if(isset($p->stock))
                            <small class="text-muted" style="margin-left:8px;">
                              Stock: <span class="{{ $p->stock>0 ? 'text-success' : 'text-danger' }}">{{ $p->stock }}</span>
                            </small>
                          @endif
                        </div>

                        {{-- Botón rápido: +1 al carrito --}}
                        <form method="POST" action="{{ route('cliente.tienda.add') }}" class="add-btn">
                          @csrf
                          <input type="hidden" name="producto_id" value="{{ $p->id }}">
                          <input type="hidden" name="cantidad" value="1">
                          <button type="submit" class="btn btn-primary btn-block">
                            <i class="fa fa-plus"></i> Añadir
                          </button>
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

      {{-- ===================== CARRITO ===================== --}}
      <div class="col-md-4">
        <div class="box box-success">
          <div class="box-header with-border">
            <h3 class="box-title">Tu carrito</h3>
          </div>
          <div class="box-body">
            @php
              $items = $carrito['items'] ?? [];
              $subtotal = $carrito['subtotal'] ?? 0;
              $impuestos = $carrito['impuestos'] ?? 0;
              $total = $carrito['total'] ?? 0;
            @endphp

            @forelse($items as $it)
              <div class="well well-sm" style="margin-bottom:10px;">
                <div><strong>{{ $it['nombre'] }}</strong></div>
                <div class="text-muted">
                  Cant: {{ $it['cantidad'] }}
                  · Precio: {{ $moneda }} {{ number_format($it['precio'],2) }}
                </div>
                <div><small>Subtotal: <strong>{{ $moneda }} {{ number_format($it['subtotal'],2) }}</strong></small></div>

                <form method="POST" action="{{ route('cliente.tienda.remove') }}" class="form-inline" style="margin-top:6px;">
                  @csrf
                  <input type="hidden" name="producto_id" value="{{ $it['id'] }}">
                  <button class="btn btn-warning btn-xs" name="cantidad" value="1" title="Restar 1">
                    <i class="fa fa-minus"></i> 1
                  </button>
                  <button class="btn btn-danger btn-xs" name="eliminar" value="1" title="Quitar">
                    <i class="fa fa-trash"></i>
                  </button>
                </form>
              </div>
            @empty
              <p class="text-muted">Tu carrito está vacío.</p>
            @endforelse

            <hr>
            <p>Subtotal: <strong>{{ $moneda }} {{ number_format($subtotal,2) }}</strong></p>
            <p>Impuestos: <strong>{{ $moneda }} {{ number_format($impuestos,2) }}</strong></p>
            <p>Total: <strong>{{ $moneda }} {{ number_format($total,2) }}</strong></p>

            {{-- ===================== FINALIZAR COMPRA ===================== --}}
            <form method="POST" action="{{ route('cliente.tienda.finalizar') }}">
              @csrf

              <div class="form-group">
                <label for="metodo_pago">Método de pago</label>
                <select id="metodo_pago" name="metodo_pago" class="form-control" required>
                  <option value="mercado_pago" selected>Mercado Pago</option>
                  <option value="efectivo">Efectivo</option>
                  <option value="transferencia">Transferencia</option>
                  <option value="tarjeta">Tarjeta</option>
                </select>
              </div>

              <div class="form-group" id="montoRow">
                <label for="monto">Monto</label>
                <input id="monto" type="number" step="0.01" class="form-control"
                       name="monto" value="{{ number_format($total,2,'.','') }}">
                <small class="text-muted">Solo requerido si NO pagas con Mercado Pago.</small>
              </div>

              <button class="btn btn-success btn-block" type="submit" {{ empty($items) ? 'disabled' : '' }}>
                <i class="fa fa-check"></i> Finalizar compra
              </button>
            </form>

            @if(isset($cliente))
              <hr>
              <p class="text-muted" style="margin-bottom:0;">
                <i class="fa fa-user"></i> {{ $cliente->nombre ?? 'Cliente' }}
              </p>
            @endif
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

{{-- === Mostrar/ocultar monto según método === --}}
<script>
  (function(){
    var select = document.getElementById('metodo_pago');
    var montoRow = document.getElementById('montoRow');

    function toggleMonto(){
      if (!select || !montoRow) return;
      montoRow.style.display = (select.value === 'mercado_pago') ? 'none' : 'block';
    }

    if (select) {
      select.addEventListener('change', toggleMonto);
      toggleMonto();
    }
  })();
</script>
@endsection
