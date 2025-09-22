@extends('layouts.app')

@section('title', 'Portal de Proveedores')
@section('body_class', 'hold-transition login-page')
@section('wrapper_class', '')

@section('content')
<div class="login-box">
  <div class="login-logo">
    <a href="#"><b>Portal de</b> Proveedores</a>
  </div>

  <div class="login-box-body">
    {{-- Flash de éxito / error general --}}
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('ok'))
      <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    @if($errors->has('general'))
      <div class="alert alert-danger">{{ $errors->first('general') }}</div>
    @endif

    <p class="login-box-msg">
      Si eres proveedor y cumples con los requisitos establecidos, puedes registrarte o ingresar a tu cuenta.
    </p>

    <ul class="list-unstyled" style="margin-bottom:18px;">
      <li>✔ RFC válido y vigente</li>
      <li>✔ Constancia de situación fiscal (PDF)</li>
      <li>✔ Comprobante de domicilio (≤ 3 meses)</li>
      <li>✔ Identificación oficial del representante</li>
    </ul>

    <div class="row">
      <div class="col-xs-6">
        <button type="button" class="btn btn-success btn-block" data-toggle="modal" data-target="#modalRegistroProveedor">
          Registrar
        </button>
      </div>
      <div class="col-xs-6">
        {{-- Ir al login de proveedores --}}
        <a href="{{ route('proveedores.login') }}" class="btn btn-primary btn-block">Ingresar</a>
      </div>
    </div>
  </div>
</div>

{{-- === Modal de registro === --}}
<div class="modal fade" id="modalRegistroProveedor" tabindex="-1" role="dialog" aria-labelledby="modalRegistroProveedorLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">

      <div class="modal-header bg-success text-white">
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="modalRegistroProveedorLabel">
          <i class="fa fa-truck"></i> Registro de Proveedor
        </h4>
      </div>

      {{-- Enviamos al backend real --}}
      <form id="formRegistroProveedor" action="{{ route('proveedores.register') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
        @csrf
        <div class="modal-body">

          {{-- Errores de validación por campo y generales --}}
          @if ($errors->any())
            <div class="alert alert-danger">
              <ul class="m-0">
                @foreach ($errors->all() as $e)
                  <li>{{ $e }}</li>
                @endforeach
              </ul>
            </div>
          @endif

          <div class="row">
            {{-- Nombre --}}
            <div class="col-sm-6">
              <div class="form-group">
                <label for="nombre">Nombre de la empresa</label>
                <input type="text"
                       class="form-control"
                       id="nombre"
                       name="nombre"
                       value="{{ old('nombre') }}"
                       required
                       autofocus>
                @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>

            {{-- Logo --}}
            <div class="col-sm-6">
              <div class="form-group">
                <label for="logo">Logo de la empresa</label>
                <input type="file"
                       class="form-control"
                       id="logo"
                       name="logo"
                       accept="image/*">
                @error('logo') <small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>

            {{-- RFC --}}
            <div class="col-sm-6">
              <div class="form-group">
                <label for="rfc">RFC</label>
                <input type="text"
                       class="form-control"
                       id="rfc"
                       name="rfc"
                       value="{{ old('rfc') }}"
                       maxlength="13"
                       pattern="[A-Z0-9]{12,13}"
                       required
                       style="text-transform:uppercase"
                       oninput="this.value=this.value.toUpperCase();">
                @error('rfc') <small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>

            {{-- Email --}}
            <div class="col-sm-6">
              <div class="form-group">
                <label for="email">Correo electrónico</label>
                <input type="email"
                       class="form-control"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       required>
                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>

            {{-- Teléfono --}}
            <div class="col-sm-6">
              <div class="form-group">
                <label for="telefono">Teléfono</label>
                <input type="text"
                       class="form-control"
                       id="telefono"
                       name="telefono"
                       value="{{ old('telefono') }}"
                       placeholder="Opcional">
                @error('telefono') <small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>

            {{-- Contraseña --}}
            <div class="col-sm-6">
              <div class="form-group">
                <label for="password">Contraseña</label>
                <div class="input-group">
                  <input type="password"
                         class="form-control"
                         id="password"
                         name="password"
                         minlength="8"
                         required
                         autocomplete="new-password">
                  <span class="input-group-btn">
                    <button class="btn btn-default toggle-pass" type="button" data-target="#password">
                      <i class="fa fa-eye"></i>
                    </button>
                  </span>
                </div>
                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>

            {{-- Confirmación --}}
            <div class="col-sm-6">
              <div class="form-group">
                <label for="password_confirmation">Confirmar contraseña</label>
                <div class="input-group">
                  <input type="password"
                         class="form-control"
                         id="password_confirmation"
                         name="password_confirmation"
                         minlength="8"
                         required
                         autocomplete="new-password">
                  <span class="input-group-btn">
                    <button class="btn btn-default toggle-pass" type="button" data-target="#password_confirmation">
                      <i class="fa fa-eye"></i>
                    </button>
                  </span>
                </div>
                @error('password_confirmation') <small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>

            {{-- Términos --}}
            <div class="col-sm-12">
              <div class="checkbox">
                <label>
                  <input type="checkbox"
                         id="acepto"
                         name="acepto"
                         value="1"
                         {{ old('acepto') ? 'checked' : '' }}
                         required>
                  Acepto los términos y condiciones
                </label>
                @error('acepto') <br><small class="text-danger">{{ $message }}</small> @enderror
              </div>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Cerrar</button>
          <button type="submit" class="btn btn-success">Registrar proveedor</button>
        </div>
      </form>

    </div>
  </div>
</div>

{{-- Reabrir el modal si hubo errores al validar --}}
@if ($errors->any())
  @push('scripts')
  <script>
    $(function(){
      $('#modalRegistroProveedor').modal('show');
      setTimeout(function(){ document.getElementById('nombre')?.focus(); }, 300);
    });
  </script>
  @endpush
@endif

{{-- Script para mostrar/ocultar contraseñas y validar coincidencia --}}
@push('scripts')
<script>
  $(function(){
    $('.toggle-pass').on('click', function(){
      var target = $(this).data('target');
      var $input = $(target);
      var type = $input.attr('type') === 'password' ? 'text' : 'password';
      $input.attr('type', type);
      $(this).find('i').toggleClass('fa-eye fa-eye-slash');
    });

    // Validar coincidencia de contraseñas en tiempo real
    $('#password, #password_confirmation').on('keyup', function(){
      if ($('#password').val() !== '' && $('#password_confirmation').val() !== '') {
        if ($('#password').val() !== $('#password_confirmation').val()) {
          $('#password_confirmation')[0].setCustomValidity('Las contraseñas no coinciden');
        } else {
          $('#password_confirmation')[0].setCustomValidity('');
        }
      } else {
        $('#password_confirmation')[0].setCustomValidity('');
      }
    });
  });
</script>
@endpush

@endsection
