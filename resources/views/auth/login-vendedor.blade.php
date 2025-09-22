<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Vendedor</title>
  <link rel="stylesheet" href="{{ url('bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ url('bower_components/font-awesome/css/font-awesome.min.css') }}">
</head>

<body>
<div class="container" style="max-width:420px;margin-top:60px;">

  <!-- Botón Home (puertita) -->
  <div class="clearfix" style="margin-bottom:10px;">
    <a href="{{ url('/') }}" class="btn btn-default btn-sm pull-right">
      <i class="fa fa-home"></i> Home
    </a>
  </div>

  <h3 class="text-center"><i class="fa fa-briefcase"></i> Acceso Vendedores</h3>
  <div class="panel panel-default">
    <div class="panel-body">
      
      {{-- Importante: method POST + @csrf --}}
      <form method="POST" action="{{ route('login.vendedor.post') }}">
        @csrf

        {{-- Email --}}
        <div class="form-group">
          <label for="email">Correo electrónico</label>
          <input id="email" class="form-control" type="email" 
                 name="email" value="{{ old('email') }}" 
                 required autofocus autocomplete="email">
        </div>

        {{-- Password --}}
        <div class="form-group">
          <label for="pwd">Contraseña</label>
          <div class="input-group">
            <input id="pwd" class="form-control" type="password" 
                   name="password" required autocomplete="current-password">
            <span class="input-group-btn">
              <button class="btn btn-default" type="button" 
                      title="Mostrar/Ocultar contraseña"
                      onclick="pwd.type = (pwd.type==='password'?'text':'password')">
                <i class="fa fa-eye"></i>
              </button>
            </span>
          </div>
        </div>
        
        {{-- Remember --}}
        <div class="checkbox">
          <label><input type="checkbox" name="remember"> Recuérdame</label>
        </div>

        {{-- Submit --}}
        <button class="btn btn-primary btn-block" type="submit">Ingresar</button>

        {{-- Mensajes de error --}}
        @if ($errors->any())
          <div class="alert alert-danger" style="margin-top:10px;">
            <ul style="margin:0;padding-left:18px;">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

      </form>
    </div>
  </div>
</div>
</body>
</html>
