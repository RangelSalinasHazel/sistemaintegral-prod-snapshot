@extends('welcome')
@section('contenido')

<div class="content-wrapper">

    <section class="content-header">
        <h1><i class="fa fa-th"></i> Gestor de Categorías</h1>
        <br>

        <div class="row">
            <form method="post">
                @csrf
                <div class="col-md-4">
                    <input type="text" name="nombre" class="form-control" required placeholder="Nombre de la Categoría">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">Agregar</button>
                </div>
            </form>
        </div>
    </section>




    <section class="content">
        <div class="box">

            <div class="box-body">
                <table class="table table-bordered table-hover  table-striped td-responsive ">

                    <thead>
                        <tr>
                            <th>Categoria</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categorias as $categoria)
                        <tr>
                            <td>
                                <p style="display:none">{{ $categoria->nombre }}</p>
                                <form method="post" action="{{ url('Editar-Categoria/' . $categoria->id) }}">
                                    @csrf
                                    @method('put')

                                    <input type="text" name="nombre" value="{{ $categoria->nombre }}" required class="form-control">
                                    <button type="submit" class="btn btn-success">Guardar</button>
                                    <a href="{{ url('Eliminar-Categoria/' . $categoria->id) }}">
                                        <button type="button" class="btn btn-danger">Borrar</button>
                                    </a>

                                </form>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>

            </div>
        </div>
    </section>
</div>

@endsection
