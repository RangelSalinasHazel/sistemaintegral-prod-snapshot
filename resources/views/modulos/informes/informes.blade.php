@extends('welcome')

@section('contenido')
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-bar-chart"></i> Informes</h1>
    </section>

    <section class="content">
        <div class="box">

            {{-- === Resumen General === --}}
            <div class="row">
                {{-- Ingresos --}}
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-green">
                            <i class="fa fa-mail-forward"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Ingresos</span>
                            <span class="info-box-number">{{ $ajustes->moneda }} {{ $ingresos }}</span>
                        </div>
                    </div>
                </div>

                {{-- Egresos --}}
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-red">
                            <i class="fa fa-mail-reply"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Egresos</span>
                            <span class="info-box-number">{{ $ajustes->moneda }} {{ $egresos }}</span>
                        </div>
                    </div>
                </div>

                {{-- Ventas --}}
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-purple">
                            <i class="fa fa-shopping-cart"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Ventas</span>
                            <span class="info-box-number">{{ $ventas }}</span>
                        </div>
                    </div>
                </div>

                {{-- Clientes --}}
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-aqua">
                            <i class="fa fa-user-plus"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Clientes</span>
                            <span class="info-box-number">{{ $clientes }}</span>
                        </div>
                    </div>
                </div>

                {{-- Usuarios --}}
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-navy">
                            <i class="fa fa-users"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Usuarios</span>
                            <span class="info-box-number">{{ $users }}</span>
                        </div>
                    </div>
                </div>

                {{-- Productos --}}
                <div class="col-md-3 col-sm-6 col-xs-12">
                    <div class="info-box">
                        <span class="info-box-icon bg-orange">
                            <i class="fa fa-cubes"></i>
                        </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Productos</span>
                            <span class="info-box-number">{{ $productos }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            {{-- Inputs ocultos para pasar datos a JS --}}
            @foreach(['Uno','Dos','Tres','Cuatro','Cinco','Seis','Siete'] as $i)
                <input type="hidden" id="mes{{ $i }}" value="{{ ${'mes'.$i} }}">
                <input type="hidden" id="mes{{ $i }}Eg" value="{{ ${'mes'.$i.'Eg'} }}">
            @endforeach
            <input type="hidden" id="mesActual" value="{{ $mesActual2 }}">

            {{-- === Gráficos === --}}
            <div class="box box-success">
                <div class="box-body">

                    {{-- Ventas (Barras) --}}
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Ventas mensuales (últimos 7 meses)</h3>
                        </div>
                        <div class="box-body">
                            <canvas id="ventasBarChart" style="height:260px"></canvas>
                        </div>
                    </div>

                    {{-- Ingresos vs Egresos (Línea) --}}
                    <div class="box box-info">
                        <div class="box-header with-border">
                            <h3 class="box-title">Ingresos vs Egresos</h3>
                        </div>
                        <div class="box-body">
                            <canvas id="ieLineChart" style="height:260px"></canvas>
                        </div>
                    </div>

                    {{-- Distribución (Dona) --}}
                    <div class="box box-success">
                        <div class="box-header with-border">
                            <h3 class="box-title">Distribución total</h3>
                        </div>
                        <div class="box-body">
                            <canvas id="ieDoughnut" style="height:220px"></canvas>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>
</div>

{{-- Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
(function () {
  function val(id) {
    var el = document.getElementById(id);
    return el ? parseFloat(el.value || 0) : 0;
  }

  // Ventas
  const ventas = [val('mesSiete'),val('mesSeis'),val('mesCinco'),val('mesCuatro'),val('mesTres'),val('mesDos'),val('mesUno')];
  // Egresos
  const egresos = [val('mesSieteEg'),val('mesSeisEg'),val('mesCincoEg'),val('mesCuatroEg'),val('mesTresEg'),val('mesDosEg'),val('mesUnoEg')];

  const mesActual = parseInt(document.getElementById('mesActual')?.value || '1', 10);
  const MES = [null,'Ene','Feb','Mar','Abr','May','Jun','Jul','Ago','Sep','Oct','Nov','Dic'];
  const labels = Array.from({length:7},(_,i)=>{
    let m = mesActual - (6-i);
    while(m<=0) m+=12;
    return MES[m];
  });

  // Chart Ventas (Barras)
  new Chart(document.getElementById('ventasBarChart'), {
    type: 'bar',
    data: { labels, datasets: [{ label: 'Ventas', data: ventas, borderWidth: 1 }] },
    options: { responsive:true, scales:{ y:{ beginAtZero:true } } }
  });

  // Chart Ingresos vs Egresos (Línea)
  new Chart(document.getElementById('ieLineChart'), {
    type: 'line',
    data: {
      labels,
      datasets: [
        { label: 'Ingresos (Ventas)', data: ventas, borderWidth:2, tension:0.25 },
        { label: 'Egresos (Compras)', data: egresos, borderWidth:2, tension:0.25 }
      ]
    },
    options: { responsive:true, interaction:{ mode:'index', intersect:false }, scales:{ y:{ beginAtZero:true } } }
  });

  // Chart Dona Distribución total
  new Chart(document.getElementById('ieDoughnut'), {
    type: 'doughnut',
    data: { labels:['Ingresos','Egresos'], datasets:[{ data:[ventas.reduce((a,b)=>a+b,0), egresos.reduce((a,b)=>a+b,0) ]}] },
    options: { responsive:true, plugins:{ legend:{ position:'bottom' } }, cutout:'60%' }
  });

})();
</script>
@endsection
