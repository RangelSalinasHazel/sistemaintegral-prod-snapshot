@extends('welcome')

@section('contenido')
<div class="content-wrapper">
  <section class="content-header">
    <h1>Gestionar Stock — Compra #{{ $compra->id }}</h1>
    <h4>Salida: {{ $compra->fecha_env ?? '—' }} &middot; Llegada: {{ $compra->fecha_ent ?? '—' }}</h4>
  </section>

  <section class="content">
    <div class="box">
      <div class="box-body">
        <table class="table table-bordered table-hover table-striped dt-responsive">
          <thead>
            <tr>
              <th>Producto</th>
              <th>Imagen</th>
              <th>Cantidad</th>
              <th class="text-center">Acción</th>
            </tr>
          </thead>
          <tbody>
            @foreach($productos as $row)
              @php
                $prod = $row->PRODUCTO;
                $img  = $prod->imagen ? Storage::url($prod->imagen) : url('storage/Productos/producto.png');
              @endphp
              <tr>
                <td>{{ $prod->nombre }} - {{ $prod->codigo }}</td>
                <td>
                  <img src="{{ $img }}" alt="img" width="50" height="50" style="object-fit:cover">
                </td>
                <td>{{ $row->cantidad }}</td>
                <td class="text-center" style="width:160px">
                  @if($row->estado === 'Recibido')
                    <button
                      type="button"
                      class="btn btn-success btn-confirmar-stock"
                      data-url="{{ url('') }}"
                      data-pcid="{{ $row->id }}"
                      data-pid="{{ $row->id_producto }}"
                      data-cant="{{ $row->cantidad }}"
                      data-cid="{{ $compra->id }}"
                    >
                      <i class="fa fa-check"></i> Confirmar
                    </button>
                  @else
                    <span class="label label-success">Check</span>
                  @endif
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

@push('scripts')
<script>
  // Evita doble click (duplicados) y mantiene tu endpoint GET
  $('.table').on('click', '.btn-confirmar-stock', function () {
    var $btn = $(this);
    if ($btn.data('busy')) return;       // ya en progreso
    $btn.data('busy', true).prop('disabled', true);

    var base = $btn.data('url');
    var pcid = $btn.data('pcid');
    var pid  = $btn.data('pid');
    var cant = $btn.data('cant');
    var cid  = $btn.data('cid');

    $.ajax({
      url: base + '/Check-Stock/' + pcid + '/' + pid + '/' + cant + '/' + cid,
      type: 'GET'
    }).done(function () {
      window.location = base + '/Controlar/' + cid;
    }).fail(function () {
      $btn.prop('disabled', false).data('busy', false);
      alert('No se pudo confirmar el stock. Intenta de nuevo.');
    });
  });
</script>
@endpush
