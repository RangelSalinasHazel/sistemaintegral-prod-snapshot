<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Sistema Integral</title>

  <!-- Responsive -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <!-- CSRF para formularios/AJAX -->
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="{{ url('bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ url('bower_components/font-awesome/css/font-awesome.min.css') }}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{ url('bower_components/Ionicons/css/ionicons.min.css') }}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{ url('dist/css/AdminLTE.min.css') }}">
  <!-- AdminLTE Skins -->
  <link rel="stylesheet" href="{{ url('dist/css/skins/_all-skins.min.css') }}">
  <!-- Morris chart -->
  <link rel="stylesheet" href="{{ url('bower_components/morris.js/morris.css') }}">
  <!-- jvectormap -->
  <link rel="stylesheet" href="{{ url('bower_components/jvectormap/jquery-jvectormap.css') }}">
  <!-- Date Picker -->
  <link rel="stylesheet" href="{{ url('bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css') }}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{ url('bower_components/bootstrap-daterangepicker/daterangepicker.css') }}">

  <!-- DataTables -->
  <link rel="stylesheet" href="{{ url('bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ url('bower_components/datatables.net-bs/css/responsive.bootstrap.min.css') }}">

  <!-- Select2 -->
  <link rel="stylesheet" href="{{ url('bower_components/select2/dist/css/select2.min.css') }}">

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

  @stack('head')

  <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
</head>

@php
  $isAuth = request()->routeIs('login','password.request','password.email','password.reset','register');
  $isHome = request()->routeIs('home');
@endphp
<body class="hold-transition skin-green {{ $isAuth ? 'login-page' : ($isHome ? 'layout-top-nav' : 'sidebar-mini') }}">

@php
  $seg3 = request()->segment(3) ?? '';
@endphp

@if (Auth::check())
  {{-- Usuario autenticado: layout completo --}}
  <div class="wrapper">
    @include('modulos.cabecera')
    @include('modulos.menu')
    @yield('contenido')
  </div>
@elseif (request()->routeIs('home'))
  {{-- Home público en "/" --}}
  @yield('contenido')
@else
  {{-- Páginas de auth (login/remember/reset) --}}
  @yield('ingresar')
@endif

<!-- jQuery 3 -->
<script src="{{ url('bower_components/jquery/dist/jquery.min.js') }}"></script>
<!-- jQuery UI 1.11.4 -->
<script src="{{ url('bower_components/jquery-ui/jquery-ui.min.js') }}"></script>
<script>
  // Bridge jQuery UI para AdminLTE
  if (window.jQuery && $.ui && $.ui.button) {
    $.widget.bridge('uibutton', $.ui.button);
  }
  // CSRF para todas las peticiones AJAX
  (function () {
    var t = document.querySelector('meta[name="csrf-token"]');
    if (window.jQuery && t) {
      $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': t.content } });
    }
  })();
</script>

<!-- Bootstrap 3.3.7 -->
<script src="{{ url('bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<!-- Raphael & Morris -->
<script src="{{ url('bower_components/raphael/raphael.min.js') }}"></script>
<script src="{{ url('bower_components/morris.js/morris.min.js') }}"></script>
<!-- Sparkline -->
<script src="{{ url('bower_components/jquery-sparkline/dist/jquery.sparkline.min.js') }}"></script>
<!-- jQuery Knob -->
<script src="{{ url('bower_components/jquery-knob/dist/jquery.knob.min.js') }}"></script>
<!-- moment + daterangepicker -->
<script src="{{ url('bower_components/moment/min/moment.min.js') }}"></script>
<script src="{{ url('bower_components/bootstrap-daterangepicker/daterangepicker.js') }}"></script>
<!-- datepicker -->
<script src="{{ url('bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js') }}"></script>
<!-- Slimscroll -->
<script src="{{ url('bower_components/jquery-slimscroll/jquery.slimscroll.min.js') }}"></script>
<!-- FastClick -->
<script src="{{ url('bower_components/fastclick/lib/fastclick.js') }}"></script>
<!-- AdminLTE -->
<script src="{{ url('dist/js/adminlte.min.js') }}"></script>
<script src="{{ url('dist/js/pages/dashboard.js') }}"></script>
<script src="{{ url('dist/js/demo.js') }}"></script>

<!-- Inputmask -->
<script src="{{ url('bower_components/input-mask/jquery.inputmask.js') }}"></script>

<!-- DataTables -->
<script src="{{ url('bower_components/datatables.net/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ url('bower_components/datatables.net-bs/js/dataTables.responsive.min.js') }}"></script>
<script src="{{ url('bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js') }}"></script>

<!-- Select2 -->
<script src="{{ url('bower_components/select2/dist/js/select2.min.js') }}"></script>

<!-- CKEditor -->
<script src="{{ url('bower_components/ckeditor/ckeditor.js') }}"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Chart.js -->
<script src="{{ url('bower_components/Chart.js/Chart.js') }}"></script>

<script>
  // Inicializaciones globales (con guards para no romper páginas sin esos elementos)
  (function () {

    if ($('.sidebar-menu').length && $.fn.tree) {
      $('.sidebar-menu').tree();
    }
    if ($('[data-mask]').length && $.fn.inputmask) {
      $("[data-mask]").inputmask();
    }

    const dtOptions = {
      language: {
        sSearch: "Buscar:",
        sEmptyTable: "No hay datos en la Tabla",
        sZeroRecords: "No se encontraron resultados",
        sInfo: "Mostrando registros del _START_ al _END_ de un total _TOTAL_",
        sInfoEmpty: "Mostrando registros del 0 al 0 de un total de 0",
        sInfoFiltered: "(filtrando de un total de _MAX_ registros)",
        oPaginate: {
          sFirst: "Primero",
          sLast: "Último",
          sNext: "Siguiente",
          sPrevious: "Anterior"
        },
        sLoadingRecords: "Cargando...",
        sLengthMenu: "Mostrar _MENU_ registros"
      }
    };
    

    if ($('.table').length && $.fn.DataTable) {
      $(".table").DataTable(dtOptions);
    }
    if ($('.select2').length && $.fn.select2) {
      $(".select2").select2();
    }
    if (document.getElementById('editor') && window.CKEDITOR) {
      CKEDITOR.replace('editor');
    }
  })();
</script>


<script>
  @if(session('UsuarioCreado') == 'OK')
    Swal.fire('El Usuario ha sido creado','','success')
  @elseif(session('UsuarioActualizado') == 'OK')
    Swal.fire('El Usuario ha sido actualizado','','success')
  @elseif(session('ClienteAgregado') == 'OK')
    Swal.fire('El Cliente ha sido agregado','','success')
  @elseif(session('ClienteActualizado') == 'OK')
    Swal.fire('El Cliente ha sido actualizado','','success')
  @elseif(session('CategoriaAgregada') == 'OK')
    Swal.fire('La Categoría ha sido agregada','','success')
  @elseif(session('CategoriaEditada') == 'OK')
    Swal.fire('La Categoría ha sido actualizada','','success')
  @elseif(session('ProductoAgregado') == 'OK')
    Swal.fire('El Producto ha sido agregado','','success')
  @elseif(session('ProductoActualizado') == 'OK')
    Swal.fire('El Producto ha sido actualizado','','success')
  @elseif(session('ProductoEliminado') == 'OK')
    Swal.fire('Producto eliminado','','success')
  @elseif(session('CompraCreada') == 'OK')
    Swal.fire('La Compra ha sido creada','','success')
  @elseif(session('StockEditado') == 'OK')
    Swal.fire('El Stock ha sido editado','','success')
  @elseif(session('StockCheck') == 'OK')
    Swal.fire('El Stock ha sido agregado al producto','','success')
  @endif
</script>


@if ($seg3 === 'Informes')
<script>
  var mesAtual   = $("#mesActual").val();

  var mesUnoIng    = $("#mesUno").val();
  var mesDosIng    = $("#mesDos").val();
  var mesTresIng   = $("#mesTres").val();
  var mesCuatroIng = $("#mesCuatro").val();
  var mesCincoIng  = $("#mesCinco").val();
  var mesSeisIng   = $("#mesSeis").val();
  var mesSieteIng  = $("#mesSiete").val();

  var mesUnoEgr    = $("#mesUnoEg").val();
  var mesDosEgr    = $("#mesDosEg").val();
  var mesTresEgr   = $("#mesTresEg").val();
  var mesCuatroEgr = $("#mesCuatroEg").val();
  var mesCincoEgr  = $("#mesCincoEg").val();
  var mesSeisEgr   = $("#mesSeisEg").val();
  var mesSieteEgr  = $("#mesSieteEg").val();

  var mes = mesAtual - 1;
  var meses = "Enero,Febrero,Marzo,Abril,Mayo,Junio,Julio,Agosto,Septiembre,Octubre,Noviembre,Diciembre";
  var listaMeses = meses.split(',');

  var cantidadMesesAtras = 6;
  var mesesAtras = [];
  for (var i = cantidadMesesAtras; i >= 0; i--) {
    var indice = (mes - i + listaMeses.length) % listaMeses.length;
    mesesAtras.push(listaMeses[indice]);
  }

  var areaChartData = {
    labels: mesesAtras,
    datasets: [
      {
        label: 'Ingresos',
        fillColor: 'rgba(210,214,222,1)',
        strokeColor: 'rgba(210,214,222,1)',
        pointColor: 'rgba(210,214,222,1)',
        pointStrokeColor: '#c1c7d1',
        pointHighlightFill: '#fff',
        pointHighlightStroke: 'rgba(220,220,220,1)',
        data: [mesSieteIng, mesSeisIng, mesCincoIng, mesCuatroIng, mesTresIng, mesDosIng, mesUnoIng]
      },
      {
        label: 'Egresos',
        fillColor: 'rgba(60,141,188,0.9)',
        strokeColor: 'rgba(60,141,188,0.8)',
        pointColor: '#3b8bba',
        pointStrokeColor: 'rgba(60,141,188,1)',
        pointHighlightFill: '#fff',
        pointHighlightStroke: 'rgba(60,141,188,1)',
        data: [mesSieteEgr, mesSeisEgr, mesCincoEgr, mesCuatroEgr, mesTresEgr, mesDosEgr, mesUnoEgr]
      }
    ]
  };

  var barChartCanvas = $('#barChart').get(0).getContext('2d');
  var barChart = new Chart(barChartCanvas);
  var barChartData = areaChartData;

  barChartData.datasets[0].fillColor   = '#00a65a';
  barChartData.datasets[0].strokeColor = '#00a65a';
  barChartData.datasets[0].pointColor  = '#00a65a';

  barChartData.datasets[1].fillColor   = '#e91507';
  barChartData.datasets[1].strokeColor = '#e91507';
  barChartData.datasets[1].pointColor  = '#e91507';

  var barChartOptions = {
    scaleBeginAtZero: true,
    scaleShowGridLines: true,
    scaleGridLineColor: 'rgba(0,0,0,.05)',
    scaleGridLineWidth: 1,
    scaleShowHorizontalLines: true,
    scaleShowVerticalLines: true,
    barShowStroke: true,
    barStrokeWidth: 2,
    barValueSpacing: 5,
    barDatasetSpacing: 1,
    responsive: true,
    maintainAspectRatio: true
  };

  barChartOptions.datasetFill = false;
  barChart.Bar(barChartData, barChartOptions);
</script>
@endif

@if ($seg3 === 'Editar-Usuario')
<script> $('#EditarUsuario').modal('toggle'); </script>
@elseif ($seg3 === 'Editar-Mascota')
<script> $('#EditarMascota').modal('toggle'); </script>
@endif

@stack('scripts')

<script>
  // Acciones varias con SweetAlert y AJAX (sin cambios)
  $(".table").on('click', '.EliminarUsuario', function () {
    var Uid = $(this).attr('Uid');
    var usuario = $(this).attr('usuario');

    Swal.fire({
      title: '¿Seguro que desea Eliminar el Usuario: ' + usuario + '?',
      icon: 'warning',
      showCancelButton: true,
      cancelButtonText: 'Cancelar',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Eliminar',
      confirmButtonColor: '#3085d6'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location = 'Eliminar-Usuario/' + Uid;
      }
    });
  });

  // ... (resto de tus handlers exactamente iguales)
</script>

</body>
</html>
