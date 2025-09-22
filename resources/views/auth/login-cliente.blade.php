<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Cliente</title>
  <link rel="stylesheet" href="{{ url('bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ url('bower_components/font-awesome/css/font-awesome.min.css') }}">
</head>
<body>
<div class="container" style="max-width:420px;margin-top:60px;">

  <!-- Botón Home -->
  <div class="clearfix" style="margin-bottom:10px;">
    <a href="{{ url('/') }}" class="btn btn-default btn-sm pull-right">
      <i class="fa fa-home"></i> Home
    </a>
  </div>

  <h3 class="text-center"><i class="fa fa-user"></i> Acceso Clientes</h3>

  <div class="panel panel-default">
    <div class="panel-body">
      <form method="POST" action="{{ route('login.cliente.post') }}">
        @csrf

        <!-- Email -->
        <div class="form-group">
          <label>Email</label>
          <input
            class="form-control @error('email') is-invalid @enderror"
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            autofocus>
          @error('email')
            <span class="text-danger small">{{ $message }}</span>
          @enderror
        </div>

        <!-- Contraseña -->
        <div class="form-group">
          <label>Contraseña</label>
          <div class="input-group">
            <input
              class="form-control @error('password') is-invalid @enderror"
              type="password"
              id="pwd"
              name="password"
              required>
            <span class="input-group-btn">
              <button class="btn btn-default" type="button" onclick="pwd.type = (pwd.type==='password'?'text':'password')">
                <i class="fa fa-eye"></i>
              </button>
            </span>
          </div>
          @error('password')
            <span class="text-danger small">{{ $message }}</span>
          @enderror
        </div>

        <!-- Remember -->
        <div class="checkbox">
          <label><input type="checkbox" name="remember"> Recuérdame</label>
        </div>

        <!-- Botón login -->
        <button class="btn btn-primary btn-block" type="submit">Ingresar</button>

        <!-- Error general -->
        @if ($errors->any())
          <div class="alert alert-danger" style="margin-top:10px;">
            {{ $errors->first() }}
          </div>
        @endif
      </form>
    </div>
  </div>
</div>
</body>
</html>
