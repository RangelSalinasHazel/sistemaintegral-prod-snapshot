@extends('welcome')
@section('contenido')

  <div class="content-wrapper">
    <section class="content-header">
      <h1>Enigma Líderz</h1>
    </section>

    <section class="content">
      <div class="box">
        <div class="box-body">




          <div class="row" style="margin-top:10px;">
            <!-- Administrador -->
            <div class="col-sm-6 col-md-3">
              <div class="small-box bg-green">
                <div class="inner">
                  <h3 style="margin:0;">Administrador</h3>
                  <p>Panel y configuración</p>
                </div>
                <div class="icon"><i class="fa fa-cogs"></i></div>
                
                <a href="{{ route('login.admin') }}" class="small-box-footer">
                  Elegir <i class="fa fa-arrow-circle-right"></i>
                </a>


              </div>
          </div>


            <!-- Vendedor -->
            <div class="col-sm-6 col-md-3">
              <div class="small-box bg-aqua">
                <div class="inner">
                  <h3 style="margin:0;">Vendedor</h3>
                  <p>Gestión de ventas</p>
                </div>
                <div class="icon"><i class="fa fa-shopping-cart"></i></div>
                <a href="{{ route('login.vendedor') }}" class="small-box-footer">
                  Elegir <i class="fa fa-arrow-circle-right"></i>
                </a>
              </div>
            </div>


            <!-- Cliente -->
            <div class="col-sm-6 col-md-3">
              <div class="small-box bg-yellow">
                <div class="inner">
                  <h3 style="margin:0;">Cliente</h3>
                  <p>Mi cuenta</p>
                </div>
                <div class="icon"><i class="fa fa-user"></i></div>
                <a href="{{ route('login.cliente') }}" class="small-box-footer">
                  Elegir <i class="fa fa-arrow-circle-right"></i>
                </a>
              </div>
            </div>

            <!-- Proveedor -->
            <div class="col-sm-6 col-md-3">
              
              <div class="small-box bg-red">
                  <div class="inner">
                    <h3 style="margin:0;">Proveedor</h3>
                      <p>
                        Portal de proveedores
                      </p>
                  </div>
              <div class="icon"><i class="fa fa-truck"></i></div>
                
                <!-- proveedores. el href -->
                <a href="{{ route('proveedores') }}" class="small-box-footer">
                  Elegir <i class="fa fa-arrow-circle-right"></i>
                </a>

                  </div>
              </div>

          <hr>
          <hr>

          <p class="text-muted" style="font-size:14px; margin-bottom:8px;">
            ¿Eres nuevo cliente? Da clic en <strong>Registrarse</strong>.
          </p>
          
          <a href="{{ route('alta.cliente') }}"
            class="btn btn-success btn-lg btn-flat"
            style="text-transform: uppercase; font-weight:700; letter-spacing:.5px; padding:.75em 1.5em;">
            <i class="fa fa-user-plus"></i> REGISTRARSE
          </a>
          

          {{-- ===== GALERÍA / COLECCIÓN DE PRODUCTOS ===== --}}
<hr>
<section id="galeria" class="gallery">
  <h3 class="text-center" style="margin-bottom:20px;">Conoce nuestros productos. </h3>

  <div class="row">
    @forelse($destacados as $p)
      <div class="col-sm-6 col-md-4">
        <div class="thumbnail">
          <img
            src="{{ $p->imagen ? asset('storage/'.$p->imagen) : asset('storage/Productos/producto.png') }}"
            class="img-responsive"
            alt="{{ e($p->nombre) }}"
            loading="lazy">
          <div class="caption">
            <h4>{{ $p->nombre }}</h4>
            <p>{{ \Illuminate\Support\Str::limit(strip_tags($p->descripcion), 120) }}</p>
          </div>
        </div>
      </div>
    @empty
      <div class="col-xs-12">
        <p class="text-muted">Aún no hay productos para mostrar.</p>
      </div>
    @endforelse
  </div>
</section>



          {{-- Estilos rápidos para la galería --}}
          <style>
            .thumbnail{border:0; box-shadow:0 2px 6px rgba(0,0,0,.08);}
            .thumbnail .caption{padding:12px 15px;}
            .gallery .thumbnail img{width:100%; height:180px; object-fit:cover;}
          </style>

        </div>
      </div>
    </section>
  </div>

  {{-- Footer público --}}
  <footer class="main-footer no-print" id="contacto">
    <div class="container">
      <div class="row">
        <!-- Contacto -->
        <div class="col-sm-6 col-md-4">
          <h4 class="text-green" style="margin-top:0">Contacto</h4>
          <p><i class="fa fa-phone"></i> +52 55 0000 0000</p>
          <p><i class="fa fa-whatsapp"></i> +52 55 1111 1111</p>
          <p><i class="fa fa-envelope"></i> contacto@enigmaliderz.com</p>
          <p><i class="fa fa-clock-o"></i> Lun–Vie: 9:00–18:00</p>
        </div>

        <!-- Ubicación -->
        <div class="col-sm-6 col-md-4">
          <h4 class="text-green" style="margin-top:0">Ubicación</h4>
          <p><i class="fa fa-map-marker"></i> Carretera federal mexico  Puebla , Col. Centro<br>EDOMEX, México</p>
        </div>

        <!-- Sobre la empresa -->
        <div class="col-sm-12 col-md-4">
          <h4 class="text-green" style="margin-top:0">Enigma Líderz</h4>
          <p style="margin-bottom:8px;">
            Fabricantes de diversos modelos de escaleras, para uso  domestico y industrial uso interior y  esterior,
            <br>maxima calidad en  construccion y durabilidad 
          </p>
          <p class="small text-muted" style="margin:0;">
            © {{ date('Y') }} Enigma Líderz — Todos los derechos reservados.
          </p>
        </div>
      </div>
    </div>
  </footer>

  @if (request()->routeIs('home'))
    <style>.main-footer{margin-left:0 !important}</style>
  @endif

@endsection
