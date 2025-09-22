@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Botón Logout para proveedor --}}
<div class="d-flex justify-content-end mb-3">
    <form method="POST" action="{{ route('proveedores.logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger">
            <i class="fa fa-sign-out-alt"></i> Cerrar sesión
        </button>
    </form>
</div>

    <h2 class="mb-3">Tienda para Proveedores</h2>

    {{-- Mensajes flash --}}
    @if(session('ok'))    <div class="alert alert-success">{{ session('ok') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    {{-- Buscador --}}
    <form method="GET" action="{{ route('proveedor.tienda') }}" class="mb-3">
        <div class="input-group">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar productos...">
            <button class="btn btn-primary" type="submit">Buscar</button>
        </div>
    </form>

    {{-- Productos en tarjetas --}}
    <div class="row">
        @forelse($productos as $p)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    
                    {{-- Imagen del producto --}}
                    @if(!empty($p->imagen))
                        <img src="{{ Storage::url($p->imagen) }}" class="card-img-top" alt="{{ $p->nombre }}" style="object-fit:cover;max-height:180px;">
                    @else
                        <img src="{{ asset('storage/Productos/producto.png') }}" class="card-img-top" alt="Sin imagen" style="object-fit:cover;max-height:180px;">
                    @endif

                    <div class="card-body d-flex flex-column">
                        {{-- Nombre --}}
                        <h5 class="card-title text-truncate">{{ $p->nombre }}</h5>

                        {{-- Descripción segura --}}
                        @if(isset($p->descripcion) && $p->descripcion)
                            <p class="card-text text-muted small">
                                {{ \Illuminate\Support\Str::limit(strip_tags($p->descripcion), 100) }}
                            </p>
                        @endif

                        {{-- Precio --}}
                        <p class="fw-bold text-primary mb-1">
                            {{ $moneda }}{{ number_format($p->precio_venta ?? $p->precio ?? 0, 2) }}
                        </p>

                        {{-- Stock --}}
                        @if(isset($p->stock))
                            <p class="small mb-2">
                                <strong>Stock:</strong>
                                <span class="{{ $p->stock > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $p->stock }}
                                </span>
                            </p>
                        @endif

                        {{-- Botón agregar --}}
                        <form method="POST" action="{{ route('proveedor.tienda.add') }}" class="mt-auto d-flex gap-2">
                            @csrf
                            <input type="hidden" name="producto_id" value="{{ $p->id }}">
                            <input type="number" name="cantidad" class="form-control" min="1" value="1" style="max-width: 90px;">
                            <button class="btn btn-success w-100" type="submit">
                                <i class="fa fa-cart-plus"></i> Agregar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning">No hay productos para mostrar.</div>
            </div>
        @endforelse
    </div>

    <hr class="my-4">

    {{-- Carrito --}}
    <h4 class="mb-3">Carrito del Proveedor</h4>
    @php $items = $carrito['items'] ?? []; @endphp

    @if(empty($items))
        <div class="alert alert-info">Tu carrito está vacío.</div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th class="text-end" style="width:140px;">Precio</th>
                        <th class="text-center" style="width:120px;">Cant.</th>
                        <th class="text-end" style="width:160px;">Subtotal</th>
                        <th style="width:140px;"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $it)
                        <tr>
                            <td>
                                {{-- Miniatura --}}
                                @if(!empty($it['imagen']))
                                    <img src="{{ Storage::url($it['imagen']) }}" alt="{{ $it['nombre'] }}" style="width:40px;height:40px;object-fit:cover;border-radius:4px;margin-right:6px;">
                                @else
                                    <img src="{{ asset('storage/Productos/producto.png') }}" alt="Sin imagen" style="width:40px;height:40px;object-fit:cover;border-radius:4px;margin-right:6px;">
                                @endif
                                {{ $it['nombre'] }}
                            </td>
                            <td class="text-end">{{ $moneda }}{{ number_format($it['precio'], 2) }}</td>
                            <td class="text-center">{{ $it['cantidad'] }}</td>
                            <td class="text-end">{{ $moneda }}{{ number_format($it['subtotal'], 2) }}</td>
                            <td>
                                {{-- Botones de control --}}
                                <form method="POST" action="{{ route('proveedor.tienda.remove') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="producto_id" value="{{ $it['id'] }}">
                                    <input type="hidden" name="cantidad" value="1">
                                    <button class="btn btn-outline-secondary btn-sm" type="submit">-1</button>
                                </form>
                                <form method="POST" action="{{ route('proveedor.tienda.remove') }}" class="d-inline ms-1">
                                    @csrf
                                    <input type="hidden" name="producto_id" value="{{ $it['id'] }}">
                                    <input type="hidden" name="eliminar" value="1">
                                    <button class="btn btn-outline-danger btn-sm" type="submit">Quitar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    <tr>
                        <td colspan="3" class="text-end"><strong>Subtotal</strong></td>
                        <td class="text-end"><strong>{{ $moneda }}{{ number_format($carrito['subtotal'], 2) }}</strong></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end"><strong>Impuestos</strong></td>
                        <td class="text-end"><strong>{{ $moneda }}{{ number_format($carrito['impuestos'], 2) }}</strong></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-end fs-5"><strong>Total</strong></td>
                        <td class="text-end fs-5"><strong>{{ $moneda }}{{ number_format($carrito['total'], 2) }}</strong></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Checkout --}}
        <form method="POST" action="{{ route('proveedor.tienda.finalizar') }}" class="row g-3 mt-2">
            @csrf
            <div class="col-md-4">
                <label class="form-label">Método de pago</label>
                <select id="metodo_pago" name="metodo_pago" class="form-select" required>
                    <option value="mercado_pago" selected>Mercado Pago</option>
                    <option value="efectivo">Efectivo</option>
                    <option value="tarjeta">Tarjeta</option>
                    <option value="transferencia">Transferencia</option>
                </select>
            </div>
            <div class="col-md-4" id="montoRow">
                <label class="form-label">Monto</label>
                <input id="monto" type="number" step="0.01" name="monto" class="form-control"
                       value="{{ number_format($carrito['total'], 2, '.', '') }}">
                <small class="text-muted">Solo requerido si NO pagas con Mercado Pago.</small>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-primary w-100" type="submit">Finalizar compra</button>
            </div>
        </form>

        {{-- Mostrar/ocultar campo Monto según método --}}
        <script>
          (function(){
            var sel = document.getElementById('metodo_pago');
            var row = document.getElementById('montoRow');
            function toggle(){ row.style.display = (sel.value === 'mercado_pago') ? 'none' : 'block'; }
            if (sel && row){ sel.addEventListener('change', toggle); toggle(); }
          })();
        </script>
    @endif
</div>
@endsection
