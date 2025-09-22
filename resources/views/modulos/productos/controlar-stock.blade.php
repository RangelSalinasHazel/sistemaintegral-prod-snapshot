@extends('welcome')

@section('contenido')
<div class="content-wrapper">
  <section class="content-header">
    <h1>
      <i class="fa fa-cart-plus"></i> Control de stock — Pedidos
      <small>Inicio</small>
    </h1>
  </section>

  <section class="content">
    <div class="box">
      <div class="box-body">
        <table class="table table-bordered table-hover table-striped dt-responsive">
          <thead>
            <tr>
              <th>ID</th>
              <th>Salida / Llegada</th>
              <th>Nota</th>
              <th class="text-center" style="width:140px">Acción</th>
            </tr>
          </thead>
          <tbody>
            @forelse($compras as $compra)
              <tr>
                <td>{{ $compra->id }}</td>
                <td>{{ $compra->fecha_env }} / {{ $compra->fecha_ent }}</td>

                {{-- Si la nota viene de CKEditor y quieres renderizar HTML, usa {!! $compra->nota !!} --}}
                <td>{!! $compra->nota !!}</td>
                {{-- Si prefieres texto plano:
                <td>{{ \Illuminate\Support\Str::limit(strip_tags($compra->nota), 120) }}</td>
                --}}

                <td class="text-center">
                  <a href="{{ url('Controlar/'.$compra->id) }}"
                     class="btn btn-primary btn-sm"
                     title="Controlar compra #{{ $compra->id }}">
                    Controlar
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center text-muted">No hay compras para controlar.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>
</div>
@endsection
