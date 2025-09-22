@extends('layouts.app')

@section('title', 'Ingresar – Proveedores')
@section('body_class', 'hold-transition login-page')
@section('wrapper_class', '')

@section('content')
<div class="login-box">
  <div class="login-logo"><b>Acceso</b> Proveedores</div>

  <div class="login-box-body">

    {{-- Botón Home (puertita) --}}
    <div class="text-right" style="margin-bottom:10px;">
      <a href="{{ url('/') }}" class="btn btn-default btn-sm">
        <i class="fa fa-home"></i> Home
      </a>
    </div>

    {{-- Flashes de éxito y avisos --}}
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('ok'))
      <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    {{-- Error general (por ejemplo, credenciales inválidas) --}}
    @if($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('proveedores.login.post') }}" autocomplete="off">
      @csrf

      <div class="form-group">
        <label for="email">Correo electrónico</label>
        <input
          type="email"
          id="email"
          name="email"
          value="{{ old('email') }}"
          class="form-control"
          required
          autofocus
        >
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="form-group">
        <label for="password">Contraseña</label>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control"
          required
        >
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="checkbox">
        <label>
          <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
          Recordarme
        </label>
      </div>

      <button class="btn btn-primary btn-block" type="submit">Ingresar</button>
    </form>

    <hr>
    <a href="{{ route('proveedores') }}" class="btn btn-default btn-block">Volver al portal</a>
  </div>
</div>
@endsection
