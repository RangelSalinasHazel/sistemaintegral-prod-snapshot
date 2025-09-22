@extends('welcome')
@section('contenido')
<div class="content-wrapper">
  <section class="content-header">
    <h1><i class="fa fa-file-pdf-o"></i> Facturas</h1>
  </section>

  <section class="content">
    <div class="box">
      <div class="box-header with-border">
    
      </div>

      <div class="box-body">
        <table class="table table-bordered table-hover table-striped dt-responsive">
          <thead>
            <tr>
              <th>Fecha</th>
              <th>Origen</th>
              <th>Nombre</th>
              <th>Hecha por</th>
              <th>Total</th>
              <th style="width:170px;">Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($facturas as $v)
              @php
                $origen = $v->id_cliente ? 'Cliente' : ($v->id_proveedor ? 'Proveedor' : '—');
                $nombre = optional($v->cliente)->nombre
                          ?? optional($v->proveedor)->nombre_empresa
                          ?? optional($v->proveedor)->email
                          ?? '—';
                $totalFmt = number_format((float)$v->total, 2, '.', ',');
              @endphp
              <tr>
                <td>{{ $v->fecha }}</td>
                <td>{{ $origen }}</td>
                <td>{{ $nombre }}</td>
                <td>—</td> {{-- “Hecha por”: si luego tienes usuario/creador, lo pones aquí --}}
                <td>{{ $moneda }} {{ $totalFmt }}</td>
                <td>
                  <a href="{{ url('Venta/'.$v->id) }}" class="btn btn-xs btn-primary">
                    Ver Venta
                  </a>
                  <a href="{{ route('venta.factura', $v->id) }}" class="btn btn-xs btn-default" target="_blank" title="PDF">
                    <i class="fa fa-file-pdf-o"></i>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center">No hay facturas emitidas.</td>
              </tr>
            @endforelse
          </tbody>
          
        </table>

       
      </div>


      
    </div>
  </section>
</div>
@endsection
