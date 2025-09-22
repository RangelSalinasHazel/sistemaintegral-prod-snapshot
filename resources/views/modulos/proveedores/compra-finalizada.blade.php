{{-- resources/views/modulos/proveedores/compra-finalizada.blade.php --}}
@extends('layouts.app')

@section('title', 'Compra finalizada - Proveedor')

@section('content')
<section class="content-header">
  <h1>Compra finalizada <small>Proveedor</small></h1>
</section>

<section class="content">
  @if (session('ok')) 
    <div class="alert alert-success">{{ session('ok') }}</div> 
  @endif

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="m-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <div class="box">     
    <div class="box-header with-border">
      <h3 class="box-title">
        Folio: #{{ $venta->id }} —
        Fecha: {{ $venta->fecha }} —
        Proveedor: {{ $prov->nombre_empresa ?? $prov->email ?? 'Proveedor' }}
      </h3>
      <div class="box-tools">
        <a href="{{ route('proveedor.tienda') }}" class="btn btn-primary btn-sm">
          <i class="fa fa-shopping-cart"></i> Volver a la tienda
        </a>

        @if (Route::has('proveedor.factura'))
          <a href="{{ route('proveedor.factura', $venta->id) }}"
             class="btn btn-success btn-sm"
             target="_blank" rel="noopener">
            <i class="fa fa-file-pdf-o"></i> Descargar factura
          </a>
        @endif
      </div>
    </div>

    <div class="box-body">
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>Producto</th>
              <th class="text-right">Precio</th>
              <th class="text-center">Cant.</th>
              <th class="text-right">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($items as $it)
              @php
                $precioUnit = $it['cantidad'] > 0 ? ($it['total'] / $it['cantidad']) : 0;
              @endphp
              <tr>
                <td>{{ $it['producto'] }}</td>
                <td class="text-right">{{ $moneda }}{{ number_format($precioUnit, 2) }}</td>
                <td class="text-center">{{ $it['cantidad'] }}</td>
                <td class="text-right">{{ $moneda }}{{ number_format($it['total'], 2) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <hr>

      <div class="row">
        <div class="col-sm-6">
          <p class="text-muted">
            Gracias por su compra. Si necesita ayuda, contacte a soporte.
          </p>
        </div>
        <div class="col-sm-6">
          <table class="table">
            <tr>
              <th class="text-right" style="width:60%;">Subtotal:</th>
              <td class="text-right">{{ $moneda }}{{ number_format($subtotal, 2) }}</td>
            </tr>
            <tr>
              <th class="text-right">
                Descuento:
                <small>
                  ({{ number_format($subtotal > 0 ? ($descuento / $subtotal * 100) : 0, 0) }}%)
                </small>
              </th>
              <td class="text-right">- {{ $moneda }}{{ number_format($descuento, 2) }}</td>
            </tr>
            <tr>
              <th class="text-right">Base:</th>
              <td class="text-right">{{ $moneda }}{{ number_format($base, 2) }}</td>
            </tr>
            <tr>
              <th class="text-right">Impuestos:</th>
              <td class="text-right">{{ $moneda }}{{ number_format($impuestos, 2) }}</td>
            </tr>
            <tr>
              <th class="text-right">Total:</th>
              <td class="text-right"><strong>{{ $moneda }}{{ number_format($total, 2) }}</strong></td>
            </tr>
          </table>
        </div>
      </div>

      {{-- Botón extra --}}
      @if (Route::has('proveedor.factura'))
        <div class="text-right">
          <a href="{{ route('proveedor.factura', $venta->id) }}"
             class="btn btn-success"
             target="_blank" rel="noopener">
            <i class="fa fa-file-pdf-o"></i> Descargar factura
          </a>
        </div>
      @endif
    </div>
  </div>
</section>
@endsection
