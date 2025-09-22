<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Tienda – GrupoEnigma MC4</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  {{-- CSRF para formularios y AJAX --}}
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <!-- Bootstrap -->
  <link rel="stylesheet" href="{{ url('bower_components/bootstrap/dist/css/bootstrap.min.css') }}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ url('bower_components/font-awesome/css/font-awesome.min.css') }}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{ url('bower_components/Ionicons/css/ionicons.min.css') }}">
  <!-- AdminLTE -->
  <link rel="stylesheet" href="{{ url('dist/css/AdminLTE.min.css') }}">
  <link rel="stylesheet" href="{{ url('dist/css/skins/_all-skins.min.css') }}">
</head>

<body class="hold-transition skin-green layout-top-nav">
<div class="wrapper">

  {{-- 👉 Cabecera de tienda --}}
  @include('cabecera-tienda')

  {{-- Contenido principal --}}
  <div class="content-wrapper">
    <div class="container">
      <section class="content">
        @yield('contenido')
      </section>
    </div>
  </div>

  {{-- Footer opcional --}}
  <footer class="main-footer text-center">
    <strong>MC4 GrupoEnigma</strong>
  </footer>
</div>

<!-- JS -->
<script src="{{ url('bower_components/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ url('bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
<script src="{{ url('dist/js/adminlte.min.js') }}"></script>

{{-- Inyecta el header CSRF automáticamente en peticiones AJAX (jQuery) --}}
<script>
  (function () {
    var meta = document.querySelector('meta[name="csrf-token"]');
    if (window.jQuery && meta) {
      $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': meta.getAttribute('content') }
      });
    }
  })();
</script>
</body>
</html>
