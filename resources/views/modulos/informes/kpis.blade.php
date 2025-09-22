@extends('welcome')

@section('contenido')
<div class="content-wrapper">
    <section class="content-header">
        <h1><i class="fa fa-bar-chart"></i> KPIs</h1>
    </section>

    <section class="content">
        <div class="row">

            <div class="col-md-3">
                <div class="small-box bg-green">
                    <div class="inner">
                        <h3>{{ $ajustes->moneda ?? '$' }} {{ number_format($ingresosHoy, 2) }}</h3>
                        <p>Ingresos del Día</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="small-box bg-blue">
                    <div class="inner">
                        <h3>{{ $ventasHoy }}</h3>
                        <p>Ventas del Día</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="small-box bg-yellow">
                    <div class="inner">
                        <h3>{{ $ajustes->moneda ?? '$' }} {{ number_format($ticketPromedio, 2) }}</h3>
                        <p>Ticket Promedio</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="small-box bg-red">
                    <div class="inner">
                        <h3>{{ $clienteTop->id_cliente ?? 'N/A' }}</h3>
                        <p>Cliente Top Hoy</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="content">
        <h3 class="text-center">Productos más vendidos</h3>
        <div style="max-width: 600px; margin: 20px auto;">
            <canvas id="graficaProductos" style="height: 300px;"></canvas>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('graficaProductos');
        new Chart(ctx, {
            type: 'bar', // 🔥 gráfica de barras
            data: {
                labels: @json($topProductos->pluck('PRODUCTO.nombre')),
                datasets: [{
                    label: 'Unidades vendidas',
                    data: @json($topProductos->pluck('total_vendidos')),
                    backgroundColor: 'rgba(54, 162, 235, 0.7)', // azul suave
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</div>
@endsection
