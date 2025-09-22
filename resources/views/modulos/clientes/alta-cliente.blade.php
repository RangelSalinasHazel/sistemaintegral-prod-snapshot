<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de nuevo cliente</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  {{-- Estilos --}}
  <link rel="stylesheet" href="{{ url('bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ url('bower_components/font-awesome/css/font-awesome.min.css') }}">
</head>
<body>
  <div class="container" style="margin-top:40px; max-width:700px;">
    <h2><i class="fa fa-user-plus"></i> Registro de nuevo cliente</h2>
    <hr>

    {{-- Mensajes del backend --}}
    @if(session('ok'))
      <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fa fa-check"></i> {{ session('ok') }}
      </div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fa fa-times"></i> {{ session('error') }}
      </div>
    @endif

    {{-- Errores de validación --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <strong>Corrige los siguientes campos:</strong>
        <ul>
          @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Formulario --}}
    <form id="formCliente" method="POST" action="{{ route('alta.cliente.store') }}" novalidate>
      @csrf

      <div class="form-group">
        <label for="nombre">Nombre y apellidos</label>
        <input class="form-control" type="text" id="nombre" name="nombre"
               value="{{ old('nombre') }}" required minlength="3" maxlength="255"
               placeholder="Ej. Juan Pérez">
      </div>

      <div class="form-group">
        <label for="email">Email</label>
        <input class="form-control" type="email" id="email" name="email"
               value="{{ old('email') }}" required maxlength="255"
               placeholder="correo@dominio.com">
      </div>

      <div class="form-group">
        <label for="telefono">Teléfono</label>
        <input class="form-control" type="text" id="telefono" name="telefono"
               value="{{ old('telefono') }}" required minlength="7" maxlength="15"
               placeholder="Ej. 5569690456">
      </div>

      <div class="form-group">
        <label for="direccion">Dirección</label>
        <input class="form-control" type="text" id="direccion" name="direccion"
               value="{{ old('direccion') }}" required maxlength="255"
               placeholder="Calle, número, colonia, ciudad">
      </div>

      {{-- === Password === --}}
      <div class="form-group">
        <label for="password">Contraseña <small class="text-muted">(mínimo 8 caracteres)</small></label>
        <div class="input-group">
          <input class="form-control" type="password" id="password" name="password"
                 required minlength="8" placeholder="Ingresa una contraseña segura">
          <span class="input-group-btn">
            <button class="btn btn-default" type="button" id="togglePass" title="Mostrar/Ocultar">
              <i class="fa fa-eye"></i>
            </button>
          </span>
        </div>
      </div>

      <div class="form-group">
        <label for="password_confirmation">Confirmar contraseña</label>
        <div class="input-group">
          <input class="form-control" type="password" id="password_confirmation" name="password_confirmation"
                 required minlength="8" placeholder="Repite la contraseña">
          <span class="input-group-btn">
            <button class="btn btn-default" type="button" id="togglePass2" title="Mostrar/Ocultar">
              <i class="fa fa-eye"></i>
            </button>
          </span>
        </div>
        <p id="msgMatch" class="help-block" style="display:none;"></p>
      </div>

      <button type="submit" id="btnGuardar" class="btn btn-success btn-block" style="font-weight:700;">
        <i class="fa fa-save"></i> REGISTRARSE
      </button>
    </form>
  </div>

  {{-- Scripts --}}
  <script src="{{ url('bower_components/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ url('bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>

  <script>
    (function () {
      var $form = $('#formCliente');

      // Solo dígitos/+, espacios y guiones para teléfono
      $('#telefono').on('input', function(){
        this.value = this.value.replace(/[^\d+\-\s]/g, '');
      });

      // Mostrar/ocultar password
      function toggle(id, btn){
        var $inp = $(id), $btn=$(btn), type = $inp.attr('type') === 'password' ? 'text' : 'password';
        $inp.attr('type', type);
        $btn.find('i').toggleClass('fa-eye fa-eye-slash');
      }
      $('#togglePass').on('click', function(){ toggle('#password', this); });
      $('#togglePass2').on('click', function(){ toggle('#password_confirmation', this); });

      // Validación de coincidencia
      function checkMatch(){
        var p = $('#password').val(), c = $('#password_confirmation').val();
        var $msg = $('#msgMatch');
        if (!p || !c) { $msg.hide(); return; }
        if (p !== c) {
          $msg.text('Las contraseñas no coinciden.').css('color','#a94442').show();
        } else {
          $msg.text('Las contraseñas coinciden.').css('color','#3c763d').show();
        }
      }
      $('#password, #password_confirmation').on('input', checkMatch);

      // Enviar
      $('#btnGuardar').on('click', function () {
        if (!$form[0].checkValidity()) {
          $form[0].reportValidity && $form[0].reportValidity();
          return;
        }
        if ($('#password').val() !== $('#password_confirmation').val()) {
          alert('Las contraseñas no coinciden.');
          return;
        }
        $form[0].submit();
      });
    })();
  </script>
</body>
</html>
