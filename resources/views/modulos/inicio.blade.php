@extends('welcome')
@section('contenido')

<div class="content-wrapper" >
    <section class="content-header">
        <h1>Inicio</h1>

    </section>

    <section class="content">
        <div class="box" >
            <div class="box-body">

                @if(auth()->user()->rol == 'Administrador')

                <form method="post" enctype="multipart/form-data">
                    @csrf
                        <div class="col-md-3">
                            <h2>Logo</h2>
                            <input type="file" class="form-control" name="logo">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo">
   
                        </div>


                        <div class="col-md-3">
                            <h2>Teléfono</h2>
                            <input type="text" class="form-control" name="telefono" required
                            data-inputmask="'mask': '+(99) 999-999999'" data-mask value="{{ $ajustes->telefono }}">
                        </div>


                        <div class="col-md-3">
                            <h2>Dirección</h2>
                            <input type="text" class="form-control" name="direccion"
                            value="{{ $ajustes->direccion }}" required>
                        </div>


                        <div class="col-md-3">
                            <h2>Moneda</h2>
                            <input type="text" class="form-control" name="moneda" value="{{ $ajustes->moneda }}" required>
                        </div>


                        <div class="col-md-3">
                            <h2>Zona Horaria:</h2>
                            <select class="form-control" name="zona_horaria" required>
                                <option value="{{ $ajustes->zona_horaria }}">{{ $ajustes->zona_horaria }}</option>
                                <option value="America/Argentina/Buenos_Aires">America/Argentina/Buenos_Aires</option>
                                <option value="America/Bogota">America/Bogota</option>
                            </select>
                        </div>

                        <div class="col-md-3">

                            <button type="submit" class="btn btn-primary" name="Moneda" required> Guardar </button>
                        </div>
                    </form>
                @endif
            </div>


        </div>
    </section>

</div>


@endsection