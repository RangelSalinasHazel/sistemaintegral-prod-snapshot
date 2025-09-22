@extends('welcome')

@section('contenido')
<div class="content-wrapper">
  <section class="content-header">
    <h1 class="fa fa-check-circle text-success">
      Venta finalizada
      <small>Resumen de la compra del cliente</small>
    </h1>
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

    <div class="box box-success">
      <div class="box-body">
        <h3>Gracias por tu compra, {{ $cliente->nombre ?? 'Cliente' }} 🎉</h3>

        <p><strong>Folio de venta:</strong> {{ $venta->id }}</p>
        <p><strong>Fecha:</strong> {{ $venta->fecha }}</p>

        <hr>

        <h4>Productos</h4>
        <div class="table-responsive">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Producto</th>
                <th class="text-center">Cantidad</th>
                <th class="text-right">Precio</th>
                <th class="text-right">Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @foreach($items as $it)
                @php
                  $cant = max(1, (int)$it['cantidad']);
                  $precioUnit = (float)$it['total'] / $cant;
                @endphp
                <tr>
                  <td>{{ $it['producto'] }}</td>
                  <td class="text-center">{{ $it['cantidad'] }}</td>
                  <td class="text-right">{{ $moneda }} {{ number_format($precioUnit, 2) }}</td>
                  <td class="text-right">{{ $moneda }} {{ number_format($it['total'], 2) }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="row">
          <div class="col-sm-6">
            <p class="text-muted">
              Si necesitas factura o soporte, contáctanos. ¡Gracias por tu preferencia!
            </p>
          </div>
          <div class="col-sm-6">
            <table class="table">
              <tr>
                <th class="text-right" style="width:60%;">Subtotal:</th>
                <td class="text-right">{{ $moneda }} {{ number_format($subtotal ?? ($venta->subtotal ?? 0), 2) }}</td>
              </tr>
              <tr>
                <th class="text-right">Impuestos:</th>
                <td class="text-right">{{ $moneda }} {{ number_format($impuestos ?? ($venta->impuestos ?? 0), 2) }}</td>
              </tr>
              <tr>
                <th class="text-right">Total:</th>
                <td class="text-right"><strong>{{ $moneda }} {{ number_format($total ?? ($venta->total ?? 0), 2) }}</strong></td>
              </tr>
            </table>
          </div>
        </div>

        <hr>

        <div class="btn-group">
          {{-- Botón de factura PDF --}}
          <a href="{{ route('vendedor.venta.factura', ['id' => $venta->id]) }}"
             class="btn btn-primary"
             target="_blank" rel="noopener">
            <i class="fa fa-file-pdf-o"></i> Ver factura PDF
          </a>

          <button class="btn btn-default" disabled>
            <i class="fa fa-whatsapp"></i> Enviar por WhatsApp
          </button>
          <button class="btn btn-default" disabled>
            <i class="fa fa-envelope"></i> Enviar por Email
          </button>

          <a href="{{ route('vendedor.tienda') }}" class="btn btn-success">
            <i class="fa fa-shopping-cart"></i> Seguir vendiendo
          </a>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
