@extends('welcome')
@section('contenido')

<div class="content-wrapper">

  <section class="content-header">
    <h1><i class="fa fa-users"></i> Gestor de USUARIO</h1>
  </section>

  <section class="content">
    <div class="box">
      <div class="box-header">
        <button class="btn btn-primary btn-lg" data-toggle="modal" data-target="#CrearUsuario">Crear Usuario</button>
      </div>

      <div class="box-body">
        <table class="table table-bordered table-hover table-striped dt-responsive">
          <thead>
            <tr>
              <th>ID</th>
              <th>Usuario</th>
              <th>Email</th>
              <th>Foto</th>
              <th>Rol</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
          @foreach ($users as $user)
            <tr>
              <td>{{ $user->id }}</td>
              <td>{{ $user->name }}</td>
              <td>{{ $user->email }}</td>
              <td>
                @if (!empty($user->foto))
                  <img src="{{ url('storage/'.$user->foto) }}" width="50" alt="Foto">
                @else
                  <img src="{{ url('storage/defecto.png') }}" width="50" alt="Sin foto">
                @endif
              </td>
              <td>{{ ucfirst(strtolower($user->rol)) }}</td>
              <td>
                <a href="{{ url('Editar-Usuario/'.$user->id) }}" class="btn btn-success">
                  <i class="fa fa-pencil"></i>
                </a>

                <button class="btn btn-danger EliminarUsuario" usuario="{{ $user->name }}" Uid="{{ $user->id }}">
                  <i class="fa fa-trash"></i>
                </button>
              </td>
            </tr>
          @endforeach
          </tbody>
        </table>
      </div>

    </div>
  </section>
</div>

{{-- MODAL: Crear usuario --}}
<div id="CrearUsuario" class="modal fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="{{ url('Usuarios') }}">
        @csrf
        <div class="modal-body">
          <div class="box-body">

            <div class="form-group">
              <h2>Nombre y Apellido:</h2>
              <input type="text" class="form-control input-lg" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
              <h2>Rol:</h2>
              <select class="form-control input-lg" name="rol" required>
                <option value="admin"    @selected(old('rol')==='admin')>Administrador</option>
                <option value="vendedor" @selected(old('rol')==='vendedor')>Vendedor</option>
                {{-- Si de verdad manejas más roles en "users", descomenta:
                <option value="proveedor" @selected(old('rol')==='proveedor')>Proveedor</option>
                <option value="cliente"   @selected(old('rol')==='cliente')>Cliente</option>
                --}}
              </select>
            </div>

            <div class="form-group">
              <h2>Email</h2>
              <input type="email" class="form-control input-lg" name="email" value="{{ old('email') }}" required>
              @error('email')
                <div class="alert alert-danger">El Email ya existe.</div>
              @enderror
            </div>

            <div class="form-group">
              <h2>Password</h2>
              <input type="password" class="form-control input-lg" name="password" required>
              @error('password')
                <div class="alert alert-danger">La contraseña debe tener al menos 8 caracteres.</div>
              @enderror
            </div>

          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-primary" type="submit">Crear</button>
          <button class="btn btn-danger" type="button" data-dismiss="modal">Cerrar</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- MODAL: Editar usuario (solo si estamos en Editar-Usuario/{id}) --}}
@if (request()->is('Editar-Usuario/*') && isset($usuario))
<div id="EditarUsuario" class="modal fade">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="post" action="{{ url('Actualizar-Usuario/'.$usuario->id) }}">
        @csrf
        @method('put')
        <div class="modal-body">
          <div class="box-body">

            <div class="form-group">
              <h2>Nombre y Apellido:</h2>
              <input type="text" class="form-control input-lg" name="name" value="{{ $usuario->name }}" required>
            </div>

            <div class="form-group">
              <h2>Rol:</h2>
              @php $roles = ['admin' => 'Administrador', 'vendedor' => 'Vendedor']; @endphp
              <select class="form-control input-lg" name="rol" required>
                @foreach ($roles as $value => $label)
                  <option value="{{ $value }}" @selected($value === strtolower($usuario->rol))>{{ $label }}</option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <h2>Email:</h2>
              <input type="email" class="form-control input-lg" name="email" value="{{ $usuario->email }}" required>
              @error('email')
                <div class="alert alert-danger">El Email ya existe.</div>
              @enderror
            </div>

            <div class="form-group">
              <h2>Contraseña (dejar vacío para no cambiar):</h2>
              <input type="password" class="form-control input-lg" name="password" value="">
              @error('password')
                <div class="alert alert-danger">La contraseña debe tener al menos 8 caracteres.</div>
              @enderror
            </div>

          </div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-success" type="submit">Guardar</button>
          <a class="btn btn-danger" href="{{ url('Usuarios') }}">Cancelar</a>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Abre el modal automáticamente al estar en Editar-Usuario/{id} --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.$ && $('#EditarUsuario').length) {
    $('#EditarUsuario').modal('show');
  }
});
</script>
@endif

@endsection
