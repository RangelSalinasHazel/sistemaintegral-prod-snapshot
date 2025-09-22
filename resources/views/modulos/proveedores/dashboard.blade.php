@extends('layouts.app')

@section('title', 'Panel del Proveedor')

@section('content')
@php
  /** @var \App\Models\Proveedor|null $prov */
  $prov = auth('proveedores')->user();
  $estatus = $prov->estatus ?? 'pendiente';
  $badge = [
    'aprobado'  => 'label-success',
    'pendiente' => 'label-warning',
    'rechazado' => 'label-danger',
  ][$estatus] ?? 'label-default';

  // Carrito de proveedor (conteo)
  $carrito   = session('carrito_proveedor_' . ($prov->id ?? 'guest'), []);
  $items     = $carrito['items'] ?? [];
  $cartCount = 0;
  if (is_array($items)) {
      foreach ($items as $it) { $cartCount += (int)($it['cantidad'] ?? 0); }
  }
@endphp

<section class="content-header">
  <h1>Panel del Proveedor <small>Bienvenido</small></h1>
</section>

<section class="content">
  {{-- Mensajes flash --}}
  @if (session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif
  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="m-0">
        @foreach ($errors->all() as $e)
          <li>{{ $e }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="box">
    <div class="box-header with-border">
      <h3 class="box-title">
        Hola, {{ $prov->nombre ?? $prov->Email ?? 'Proveedor' }}
      </h3>

      <div class="box-tools">
        {{-- Botón Carrito / Ir a tienda --}}
        <a href="{{ route('proveedor.tienda') }}" class="btn btn-primary btn-sm" style="margin-right:6px;">
          <i class="fa fa-shopping-cart"></i>
          Ir a tienda
          @if($cartCount > 0)
            <span class="badge" style="background:#fff;color:#0d6efd;margin-left:6px;">{{ $cartCount }}</span>
          @endif
        </a>

        {{-- Salir --}}
        <form action="{{ route('proveedores.logout') }}" method="POST" style="display:inline;">
          @csrf
          <button type="submit" class="btn btn-danger btn-sm">
            <i class="fa fa-sign-out"></i> Salir
          </button>
        </form>
      </div>
    </div>

    <div class="box-body">
      <ul class="list-unstyled">
        <li><strong>Empresa:</strong> {{ $prov->nombre ?? '—' }}</li>
        <li><strong>RFC:</strong> {{ $prov->RFC ?? '—' }}</li>
        <li><strong>Correo:</strong> {{ $prov->Email ?? '—' }}</li>
        <li><strong>Teléfono:</strong> {{ $prov->telefono ?? '—' }}</li>
        <li>
          <strong>Estatus:</strong>
          <span class="label {{ $badge }}">{{ ucfirst($estatus) }}</span>
        </li>
      </ul>

      <hr>

      {{-- Módulos rápidos --}}
      <div class="row">
        <div class="col-sm-6">
          <div class="small-box bg-aqua">
            <div class="inner">
              <h4>Mis documentos</h4>
              <p>Sube constancias y comprobantes</p>
            </div>
            <div class="icon"><i class="fa fa-file-text-o"></i></div>
            <a href="#" class="small-box-footer">Ver/gestionar <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <div class="col-sm-6">
          <div class="small-box bg-green">
            <div class="inner">
              <h4>Mi estatus</h4>
              <p>Revisión y notificaciones</p>
            </div>
            <div class="icon"><i class="fa fa-check-circle-o"></i></div>
            <a href="#" class="small-box-footer">Ver detalles <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>

      {{-- Condiciones de descuentos --}}
      <div class="card mt-4">
        <div class="card-header bg-info text-white">
          <h4 class="mb-0">Condiciones de descuentos para proveedores</h4>
        </div>
        <div class="card-body">
          <ul class="list-group">
            <li class="list-group-item">
              <strong>De 10 a 19 productos:</strong> 5% de descuento
            </li>
            <li class="list-group-item">
              <strong>De 20 a 25 productos:</strong> 10% de descuento
            </li>
            <li class="list-group-item">
              <strong>Más de 25 productos:</strong> 15% de descuento
            </li>
          </ul>

          <div class="alert alert-info mt-3">
            <i class="fa fa-info-circle"></i>
            El descuento se aplica automáticamente al finalizar la compra.
          </div>
        </div>
      </div>
      {{-- /Condiciones de descuentos --}}
    </div>
  </div>
</section>
@endsection
