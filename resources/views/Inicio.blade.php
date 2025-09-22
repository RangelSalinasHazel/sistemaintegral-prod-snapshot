@extends('welcome')

@section('contenido')
<div class="content-wrapper">
  <section class="content-header">
    <h1>Inicio</h1>
  </section>

  <section class="content">
    <div class="box">
      <div class="box-body">

        {{-- Mensajes --}}
        @if(session('ok'))
          <div class="alert alert-success">{{ session('ok') }}</div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @if(auth()->user()->rol == 'Administrador')
        <form method="POST"
              action="{{ url('Inicio') }}"
              enctype="multipart/form-data"
              class="form-horizontal">
          @csrf

          <div class="row">
            {{-- Logo --}}
            <div class="col-md-3">
              <h2>Logo</h2>

              <input type="file" class="form-control" name="logo" accept="image/*">

              @php
                // Ruta guardada en BD (p.ej. 'logos/abc.png')
                $logoPath = $ajustes->logo ?? null;
                $hasBD    = $logoPath && Storage::disk('public')->exists($logoPath);

                // Compatibilidad con el método viejo (archivo fijo 'logo.png')
                $hasFixed = Storage::disk('public')->exists('logo.png');

                $logoUrl  = $hasBD
                            ? Storage::url($logoPath)
                            : ($hasFixed ? Storage::url('logo.png') : null);
              @endphp

              @if($logoUrl)
                <div class="thumbnail" style="margin-top:8px; max-width:260px;">
                  <img src="{{ $logoUrl }}" alt="Logo" class="img-responsive">
                </div>
              @else
                <p class="text-muted" style="margin-top:8px">No hay logo cargado.</p>
              @endif
            </div>

            {{-- Teléfono --}}
            <div class="col-md-3">
              <h2>Teléfono</h2>
              <input type="text"
                     class="form-control"
                     name="telefono"
                     data-inputmask="'mask': '+(99) 999-999999'"
                     data-mask
                     value="{{ old('telefono', $ajustes->telefono) }}">
            </div>

            {{-- Dirección --}}
            <div class="col-md-3">
              <h2>Dirección</h2>
              <input type="text"
                     class="form-control"
                     name="direccion"
                     value="{{ old('direccion', $ajustes->direccion) }}">
            </div>

            {{-- Moneda --}}
            <div class="col-md-3">
              <h2>Moneda</h2>
              <input type="text"
                     class="form-control"
                     name="moneda"
                     value="{{ old('moneda', $ajustes->moneda) }}">
            </div>

            {{-- Zona Horaria --}}
            <div class="col-md-3" style="margin-top:15px">
              <h2>Zona Horaria:</h2>
              @php $zh = old('zona_horaria', $ajustes->zona_horaria); @endphp
              <select class="form-control" name="zona_horaria">
                <option value="America/Mexico_City" {{ $zh=='America/Mexico_City' ? 'selected' : '' }}>America/Mexico_City</option>
                <option value="America/Argentina/Buenos_Aires" {{ $zh=='America/Argentina/Buenos_Aires' ? 'selected' : '' }}>America/Argentina/Buenos_Aires</option>
                <option value="America/Bogota" {{ $zh=='America/Bogota' ? 'selected' : '' }}>America/Bogota</option>
              </select>
            </div>
          </div>

          <div class="row" style="margin-top:15px">
            <div class="col-md-12">
              <button type="submit" class="btn btn-primary">Guardar</button>
            </div>
          </div>
        </form>
        @endif

      </div>
    </div>
  </section>
</div>
@endsection
