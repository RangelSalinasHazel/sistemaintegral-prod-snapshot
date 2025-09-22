@extends('welcome')

@section('ingresar')

<div class="login-box">
    <div class="login-logo">
      <a href="#"><b>Engima Liderz</b></a>
    </div>
    <!-- /.login-logo -->
    <div class="login-box-body">
      <p class="login-box-msg">Bienvenido</p>

      <form action="{{ route('login') }}" method="post">
        @csrf

        {{-- Campo email --}}
        <div class="form-group has-feedback">
          <input type="email" class="form-control" name="email" required placeholder="Email">
          <span class="glyphicon glyphicon-envelope form-control-feedback"></span>
          @error('email')
            <br>
            <div class="alert alert-danger">Error en Email o password</div>
          @enderror
        </div>

        {{-- Campo contraseña con botón mostrar/ocultar --}}
        <div class="form-group has-feedback">
          <div class="input-group">
            <input type="password" class="form-control" id="password" name="password" placeholder="Contraseña" required>
            <span class="glyphicon glyphicon-lock form-control-feedback"></span>
            <span class="input-group-btn">
              <button class="btn btn-default" type="button" id="togglePassword">
                <i class="fa fa-eye"></i>
              </button>
            </span>
          </div>
        </div>

        {{-- Botón ingresar --}}
        <div class="row">
          <div class="col-xs-12">
            <button type="submit" class="btn btn-primary btn-block btn-flat">Ingresar</button>
          </div>
        </div>
      </form>
    </div>
    <!-- /.login-box-body -->
</div>

{{-- Script para alternar visibilidad de la contraseña --}}
<script>
  document.getElementById('togglePassword').addEventListener('click', function () {
    const passwordInput = document.getElementById('password');
    const icon = this.querySelector('i');

    if (passwordInput.type === "password") {
      passwordInput.type = "text";
      icon.classList.remove('fa-eye');
      icon.classList.add('fa-eye-slash');
    } else {
      passwordInput.type = "password";
      icon.classList.remove('fa-eye-slash');
      icon.classList.add('fa-eye');
    }
  });
</script>

@endsection
