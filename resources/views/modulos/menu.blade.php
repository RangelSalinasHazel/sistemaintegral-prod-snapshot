 <aside class="main-sidebar">
    <section class="sidebar">
      <ul class="sidebar-menu">
        <li>
            <a href="{{ url('Inicio') }}">
              <i class="fa fa-home"></i> <span>Inicio</span>
            </a>
        </li>
        @if(auth()->user()->rol=='Administrador')
            <li>
                <a href="{{ url('Usuarios') }}">
                <i class="fa fa-user"></i> <span>Usuarios</span>
                </a>
            </li>
        @endif

        <li>
            <a href="{{ url('Clientes') }}">
              <i class="fa fa-user-plus"></i> <span>Clientes</span>
            </a>
        </li>


        <li class="treeview">
            <a href="#">
                <i class="fa fa-list-ul"></i> <span>Lista</span>
                <span class="pull-right-container">
                    <i class="fa fa-angle-left pull-right"></i>
                </span>
            </a>

            <ul class="treeview-menu">



                <li>
                    <a href="{{ url('Inventario') }}">
                      <i class="fa  fa-check-square-o"></i> <span>Inventario</span>
                    </a>
                </li>












            </ul>
        </li>
        <hr>
        <li class="treeview">
          <a href="#">
              <i class="fa fa-list-ul"></i> <span>Productos</span>
              <span class="pull-right-container">
                  <i class="fa fa-angle-left pull-right"></i>
              </span>
          </a>

          <ul class="treeview-menu">

              <li>
                  <a href="{{ url('Categorias') }}">
                    <i class="fa fa-th"></i> <span>Categorias</span>
                  </a>
              </li>
              <li>
                <a href="{{ url('Productos') }}">
                  <i class="fa fa-th"></i> <span>Productos</span>
                </a>
            </li>

              <li>
                <a href="{{ url('Cajas') }}">
                  <i class="fa  fa-fax"></i> <span>Cajas</span>
                </a>
            </li>






              <hr>

              <li>
                <a href="{{ url('Compras') }}">
                  <i class="fa  fa-cart-plus"></i> <span>Compras-pedidos</span>
                </a>
            </li>

            <li>
              <a href="{{ url('ventas') }}">
                <i class="fa  fa-shopping-cart"></i> <span>Ventas/Facturas </span>
              </a>
          </li>

          <li>
            <a href="{{ url('Informes') }}">
              <i class="fa  fa-bar-chart"></i> <span>Informes</span>
            </a>
        </li>
        <li>
          <a href="{{ route('informes.kpis') }}">
              <i class="fa fa-line-chart"></i> <span>KPIs</span>
          </a>
      </li>
      

        <li class="{{ request()->routeIs('facturas.*') ? 'active' : '' }}">
          <a href="{{ route('facturas.index') }}">
            <i class="fa fa-file-text-o"></i> <span>Facturas</span>
          </a>
        </li>

      </li>





      <li class="{{ request()->is('opciones') ? 'active' : '' }}">
        <a href="{{ url('opciones') }}">
          <i class="fa fa-cogs"></i> <span>Ajustes</span>
        </a>
      </li> 
    
    <!-- /.sidebar -->
  </aside>
