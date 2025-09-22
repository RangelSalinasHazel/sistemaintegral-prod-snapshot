<header class="main-header" style="background-color:#00a65a; color:#fff;">
  <!-- Logo -->
  <a href="{{ url('/tienda') }}" class="logo" style="color:#fff; text-decoration:none;">
    <span class="logo-mini"><b>MC4</b></span>
    <span class="logo-lg"><b>GrupoEnigma MC4</b></span>
  </a>

  <!-- Navbar -->
  <nav class="navbar navbar-static-top" role="navigation" style="background-color:#00a65a;">
    <div class="navbar-custom-menu">
      <ul class="nav navbar-nav">

        {{-- Cuenta del cliente --}}
        <li class="dropdown user user-menu">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="color:#fff;">
            <i class="fa fa-user"></i>
            <span class="hidden-xs">
              {{ Auth::guard('clientes')->user()->nombre ?? 'Cliente' }}
            </span>
          </a>
          <ul class="dropdown-menu">
            <li class="user-footer">
              <div class="pull-left">
                <a href="#" class="btn btn-default btn-flat">Mi Perfil</a>
              </div>
              <div class="pull-right">
                <a href="{{ route('logout.cliente') }}" class="btn btn-danger btn-flat"
                   onclick="event.preventDefault(); document.getElementById('logout-form-cliente').submit();">
                  Salir
                </a>
              </div>
              <form id="logout-form-cliente" action="{{ route('logout.cliente') }}" method="POST" style="display:none;">
                @csrf
              </form>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>
</header>
