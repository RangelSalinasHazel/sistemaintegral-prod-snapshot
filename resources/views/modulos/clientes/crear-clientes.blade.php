@extends('welcome')
@section('contenido')

<div class="content-wrapper">
    <section class="content-header">
        <h1 class="fa fa-user-plus" > <i  ></i> Gestor de clientes</h1>
    </section>

    <section class="content">
        <div class="box">
            <div class="box-header">
                <a href="{{ url('Crear-Cliente') }}">
                    <button class="btn btn-primary" >Agregar Nuevo cliente</button>
                </a>
            </div>

            <div class="box-body">
                <form action="" method="post">

                    @csrf

                    <div class="form-group">
                        <h2>Nombre y Apllidos</h2>
                        <input class="form-control"   type="text" name="nombre"  value="{{ old('nombre') }}" required>
                    </div>

                    <div class="form-group">
                        <h2>Documento</h2>
                        <input class="form-control"   type="text" name="documento" value="{{ old('documento') }}" required>
                        @error('documento')
                            <div class="alert alert-danger">El Documento ya esta regisrado </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <h2>Email</h2>
                        <input class="form-control"   type="text" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="alert alert-danger">El Email ya esta regisrado </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <h2>Telefono</h2>
                        <input class="form-control"   type="text" name="telefono" value="{{ old('telefono') }}" required>
                    </div>

                    <div class="form-group">
                        <h2>Direccion</h2>
                        <input class="form-control"   type="text" name="direccion" value="{{ old('direccion') }}" required>
                    </div>

                    <button type="submit" class="btn btn-primary" >Agregar</button>

                </form>
            </div>
        </div>
    </section>
</div>

@endsection
