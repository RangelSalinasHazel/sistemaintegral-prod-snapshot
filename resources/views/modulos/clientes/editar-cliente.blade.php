@extends('welcome')
@section('contenido')

<div class="content-wrapper">
  <section class="content-header">
    <h1><i class="fa fa-user-plus"></i> Registrar nuevo cliente</h1>
  </section>

  <section class="content">
    @if(session('ok'))
      <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">
        <ul style="margin:0 0 0 20px;">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="box">
      <div class="box-body">
        <form action="{{ route('alta.cliente.store') }}" method="post">
          @csrf

          <div class="form-group">
            <h2>Nombre y Apellidos</h2>
            <input class="form-control" type="text" name="nombre" value="{{ old('nombre') }}" required>
          </div>

          <div class="form-group">
            <h2>Documento</h2>
            <input class="form-control" type="text" name="documento" value="{{ old('documento') }}" required>
            @error('documento') <div class="alert alert-danger">El Documento ya está registrado.</div> @enderror
          </div>

          <div class="form-group">
            <h2>Email</h2>
            <input class="form-control" type="email" name="email" value="{{ old('email') }}" required>
            @error('email') <div class="alert alert-danger">El Email ya está registrado.</div> @enderror
          </div>

          <div class="form-group">
            <h2>Teléfono</h2>
            <input class="form-control" type="text" name="telefono" value="{{ old('telefono') }}" required>
          </div>

          <div class="form-group">
            <h2>Dirección</h2>
            <input class="form-control" type="text" name="direccion" value="{{ old('direccion') }}" required>
          </div>

          <div class="text-right">
            <button type="submit" class="btn btn-primary">Registrar</button>
            <a href="{{ url('/') }}" class="btn btn-default">Cancelar</a>
          </div>
        </form>
      </div>
    </div>
  </section>
</div>

@endsection
