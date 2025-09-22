<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', config('app.name', 'Sistema Integral'))</title>

  {{-- ================= CSS ================= --}}
  {{-- Bootstrap primero (requerido por AdminLTE 2) --}}
  <link rel="stylesheet" href="{{ asset('bower_components/bootstrap/dist/css/bootstrap.min.css') }}">

  {{-- Iconos (opcional, inclúyelos si existen en public/) --}}
  <link rel="stylesheet" href="{{ asset('bower_components/font-awesome/css/font-awesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('bower_components/Ionicons/css/ionicons.min.css') }}">

  {{-- AdminLTE después de Bootstrap --}}
  <link rel="stylesheet" href="{{ asset('dist/css/AdminLTE.min.css') }}">
  <link rel="stylesheet" href="{{ asset('dist/css/skins/_all-skins.min.css') }}">

  {{-- Estilos adicionales por página --}}
  @stack('styles')
  @yield('head') {{-- Por si alguna vista necesita meter algo extra en <head> --}}
</head>

{{-- Nota: para login usa "hold-transition login-page"
         para panel usa "hold-transition skin-blue sidebar-mini" --}}
<body class="@yield('body_class', 'hold-transition skin-blue sidebar-mini')">

  {{-- Si la vista define wrapper_class, lo usamos. Para login suele ser '' (vacío). --}}
  @hasSection('wrapper_class')
    <div class="@yield('wrapper_class')">
      @yield('content')
    </div>
  @else
    {{-- Sin wrapper (ej. login) --}}
    @yield('content')
  @endif

  {{-- ================= JS ================= --}}
  <script src="{{ asset('bower_components/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('bower_components/bootstrap/dist/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

  {{-- Scripts adicionales por página --}}
  @stack('scripts')
</body>
</html>
