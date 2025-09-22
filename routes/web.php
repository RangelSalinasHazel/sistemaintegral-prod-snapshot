<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\{
    HomeController,
    UsersController,
    ClientesController,
    CategoriasController,
    ProductosController,
    OpcionesController,
    CajasController,
    PagoMPController,
    ComprasController,
    InventarioController,
    VentasController,
    TiendaClienteController,
    TiendaVendedorController,
    TiendaProveedorController,
    Auth\LoginClientesController,
    Auth\LoginVendedoresController,
    Auth\ProveedoresLoginController,
    ProveedoresPortalController
};
use App\Models\Clientes;

/*
|--------------------------------------------------------------------------
| HOME / AUTH BASE
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'home'])->name('home');
Route::get('/home', [HomeController::class, 'index'])->name('dashboard');
Auth::routes(['register' => false]);

// Admin login
Route::get('/login-admin', fn () => view('modulos.users.ingresar'))->name('login.admin');

// Alta cliente público
Route::view('/alta-cliente', 'modulos.clientes.alta-cliente')->name('alta.cliente');
Route::post('/alta-cliente', [ClientesController::class, 'storePublic'])->name('alta.cliente.store');


/*
|--------------------------------------------------------------------------
| FACTURAS (PDF según rol)
|--------------------------------------------------------------------------
*/
// 🔹 Admin y Vendedor → usan el mismo guard:web
Route::middleware('auth:web')->group(function () {
    // Admin (puede ver todas las facturas)
    Route::get('/venta/{id}/pdf', [VentasController::class, 'FacturaPDF'])
        ->name('venta.factura')
        ->whereNumber('id');

    // Vendedor (solo ve facturas de sus ventas)
    Route::get('/vendedor/venta/{id}/pdf', [VentasController::class, 'FacturaPDF'])
        ->name('vendedor.venta.factura')
        ->whereNumber('id');
});

// 🔹 Clientes → ahora van a su controlador
Route::middleware('auth:clientes')->get(
    '/cliente/factura/{id}',
    [TiendaClienteController::class, 'facturaCliente']
)->name('cliente.factura')->whereNumber('id');

// 🔹 Proveedores → ahora van a su controlador
Route::middleware('auth:proveedores')->get(
    '/proveedor/factura/{id}',
    [TiendaProveedorController::class, 'facturaProveedor']
)->name('proveedor.factura')->whereNumber('id');


/*
|--------------------------------------------------------------------------
| ÁREA ADMIN (guard web)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:web')->group(function () {
    // Ajustes
    Route::get('Inicio', [UsersController::class,'Ajustes']);
    Route::post('Inicio', [UsersController::class,'ActualizarAjustes']);

    Route::get('/Mis-Datos', fn () => view('modulos.users.mis-datos'));
    
    Route::put('Mis-Datos', [UsersController::class, 'ActualizarMisDatos']);

    // Usuarios
    Route::get('Usuarios', [UsersController::class, 'index']);
    Route::post('Usuarios', [UsersController::class, 'store']);
    Route::get('Editar-Usuario/{id_usuario}', [UsersController::class, 'edit'])->whereNumber('id_usuario');
    Route::put('Actualizar-Usuario/{id_usuario}', [UsersController::class, 'update'])->whereNumber('id_usuario');
    Route::get('Eliminar-Usuario/{id_usuario}', [UsersController::class, 'destroy'])->whereNumber('id_usuario');

    // Clientes
    Route::get('Clientes', [ClientesController::class, 'index']);
    Route::get('Crear-Cliente', [ClientesController::class, 'create']);
    Route::post('Crear-Cliente', [ClientesController::class, 'store']);
    Route::get('Editar-Cliente/{id_cliente}', [ClientesController::class, 'edit'])->whereNumber('id_cliente');
    Route::put('Actualizar-Cliente/{id_cliente}', [ClientesController::class, 'update'])->whereNumber('id_cliente');

    // Categorías
    Route::get('Categorias', [CategoriasController::class, 'index']);
    Route::post('Categorias', [CategoriasController::class, 'store']);
    Route::put('Editar-Categoria/{id_categoria}', [CategoriasController::class, 'update'])->whereNumber('id_categoria');
    Route::get('Eliminar-Categoria/{id_categoria}', [CategoriasController::class, 'destroy'])->whereNumber('id_categoria');

    // Productos
    Route::get  ('Productos', [ProductosController::class, 'index'])->name('productos.index');
    Route::post ('Productos', [ProductosController::class, 'store'])->name('productos.store');
    Route::get  ('Producto-JSON/{id}', [ProductosController::class, 'edit'])->name('productos.json')->whereNumber('id');
    Route::get  ('Editar-Producto/{id_producto}', [ProductosController::class, 'edit'])->name('productos.edit')->whereNumber('id_producto');
    Route::put  ('Actualizar-Producto/{id_producto}', [ProductosController::class, 'update'])->name('productos.update')->whereNumber('id_producto');
    Route::put  ('Actualizar-Producto', [ProductosController::class, 'update']);
    Route::delete('Eliminar-Producto/{id_producto}', [ProductosController::class, 'destroy'])->name('productos.destroy')->whereNumber('id_producto');
    //Route::get('Eliminar-Producto/{id_producto}', [ProductosController::class, 'destroy']);

    // Cajas
    Route::get('Cajas', [CajasController::class, 'VerCaja']);
    Route::post('AbrirCaja/{donde}', [CajasController::class, 'AbrirCaja']);
    Route::post('Cajas', [CajasController::class, 'AbrirCerrarCaja']);
    


    // Compras
    Route::get('Compras', [ComprasController::class, 'index']);
    Route::post('Compras', [ComprasController::class, 'CrearCompra']);
    Route::get('Compra/{id_compra}', [ComprasController::class, 'VerCompra'])->whereNumber('id_compra');
    Route::post('Compra/{id_compra}', [ComprasController::class, 'AgregarProductoCompra'])->whereNumber('id_compra');
    Route::get('Quitar-Producto/{id_compra}/{id_productoCompra}', [ComprasController::class, 'QuitarProductoCompra'])->whereNumber('id_compra')->whereNumber('id_productoCompra');
    Route::put('Cambiar-Estado-Pedido/{id_compra}', [ComprasController::class, 'CambiarEstado'])->whereNumber('id_compra');
    Route::get('Cancelar-Compra/{id_compra}', [ComprasController::class, 'CancelarCompra'])->whereNumber('id_compra');

    // Inventario
    Route::get('Inventario', [InventarioController::class, 'VerInventario']);
    Route::get('Editar-Stock/{id_producto}', [InventarioController::class, 'EditarStock'])->whereNumber('id_producto');
    Route::put('Actualizar-Stock', [InventarioController::class, 'ActualizarStock']);
    Route::get('Control-Stock', [InventarioController::class, 'ControlStock']);
    Route::get('Controlar/{id_compra}', [InventarioController::class, 'ControlarProductosStock'])->whereNumber('id_compra');
    Route::get('Check-Stock/{id_prod_compra}/{id_producto}/{cantidad}/{id_compra}', [InventarioController::class, 'CheckProductoStock'])
        ->whereNumber('id_prod_compra')->whereNumber('id_producto')->whereNumber('cantidad')->whereNumber('id_compra');

    // Ventas
    Route::get('ventas', [VentasController::class, 'index']);
    Route::post('Ventas', [VentasController::class, 'CrearVenta']);
    Route::get('Eliminar-Venta/{id_venta}', [VentasController::class, 'EliminarVenta'])->whereNumber('id_venta');
    Route::get('Venta/{id_venta}', [VentasController::class, 'VerVenta'])->whereNumber('id_venta');
    Route::post('Agregar-Producto-Venta', [VentasController::class, 'AgregarProductoVenta']);
    Route::get('Quitar-Producto/{id_venta}/{id_producto_venta}/{id_producto}/{cantidad}', [VentasController::class, 'QuitarProductoVenta'])
        ->whereNumber('id_venta')->whereNumber('id_producto_venta')->whereNumber('id_producto')->whereNumber('cantidad');

    // Pagos tienda
    Route::post('AgregarPagosTienda', [VentasController::class, 'AgregarPagosTienda']);
    Route::get('Quitar-Pago-Tienda/{id_venta}/{id_pago}/{total}', [VentasController::class, 'QuitarPagoTienda'])->whereNumber('id_venta')->whereNumber('id_pago');
    Route::post('Finalizar-Venta', [VentasController::class, 'FinalizarVenta']);

    // Informes
    Route::get('/facturas', [VentasController::class, 'facturas'])->name('facturas.index');
    Route::get('/informes', [CajasController::class, 'Informes'])->name('informes.index');
    Route::redirect('/Informes', '/informes', 301);
    Route::get('/informes/kpis', [App\Http\Controllers\KpiController::class, 'index'])
     ->name('informes.kpis');

    // Opciones
    Route::get('/opciones', [OpcionesController::class, 'index'])->name('opciones.index');
});

/*
|--------------------------------------------------------------------------
| AUTH CLIENTES (guard clientes)
|--------------------------------------------------------------------------
*/
Route::get('/login-cliente',  [LoginClientesController::class, 'show'])->name('login.cliente');
Route::post('/login-cliente', [LoginClientesController::class, 'authenticate'])->name('login.cliente.post');
Route::post('/logout-cliente', [LoginClientesController::class, 'logout'])->name('logout.cliente');

Route::middleware('auth:clientes')->group(function () {
    // 📄 Factura cliente
    Route::get('/cliente/factura/{id}', [TiendaClienteController::class, 'facturaCliente'])
        ->name('cliente.factura')->whereNumber('id');

    // 📦 Tienda del cliente
    Route::get('/tienda', [TiendaClienteController::class, 'tiendaCliente'])->name('cliente.tienda');

    // ➕ Agregar producto
    Route::post('/tienda/agregar', [TiendaClienteController::class, 'agregarProductoCliente'])->name('cliente.tienda.add');

    // ➖ Quitar producto
    Route::post('/tienda/quitar', [TiendaClienteController::class, 'quitarProductoCliente'])->name('cliente.tienda.remove');

    // ✅ Finalizar compra
    Route::post('/tienda/finalizar', [TiendaClienteController::class, 'finalizarVentaCliente'])->name('cliente.tienda.finalizar');
    Route::get('/tienda/finalizar', fn () => redirect()->route('cliente.tienda')->with('error', 'Acceso inválido.'));

    // 📄 Resumen de compra
    Route::get('/cliente/compra/{id}/ok', [TiendaClienteController::class, 'resumenCompraCliente'])
        ->name('cliente.compra.ok')->whereNumber('id');

    // 💳 Pago con MercadoPago
    Route::match(['get','post'], '/cliente/compra/{venta}/pagar-mp', [PagoMPController::class, 'crearPreferencia'])
        ->name('cliente.pagar-mp')->whereNumber('venta');
});

/*
|--------------------------------------------------------------------------
| VENDEDORES (auth:web)
|--------------------------------------------------------------------------
*/
Route::middleware('guest:web')->group(function () {
    Route::get('/login-vendedor', [LoginVendedoresController::class, 'show'])->name('login.vendedor');
    Route::post('/login-vendedor', [LoginVendedoresController::class, 'authenticate'])->name('login.vendedor.post');
});

Route::post('/logout-vendedor', [LoginVendedoresController::class, 'logout'])
    ->middleware('auth:web')
    ->name('logout.vendedor');

// Dashboard inicial para vendedores
Route::middleware('auth:web')->get('/vendedor', function () {
    $clientes = Clientes::select('id','nombre')->orderBy('nombre')->get();
    return view('modulos.vendedores.vendedores-dashboard', compact('clientes'));
})->name('vendedor.dashboard');

// Tienda Vendedor
Route::prefix('vendedor')->middleware('auth:web')->group(function () {
    Route::post('/seleccionar-cliente', [TiendaVendedorController::class, 'seleccionarClienteVendedor'])->name('vendedor.seleccionar');

    Route::get ('/tienda',           [TiendaVendedorController::class, 'tiendaVendedor'])->name('vendedor.tienda');
    Route::post('/tienda/agregar',   [TiendaVendedorController::class, 'agregarProductoVendedor'])->name('vendedor.tienda.add');
    Route::post('/tienda/quitar',    [TiendaVendedorController::class, 'quitarProductoVendedor'])->name('vendedor.tienda.remove');
    Route::post('/tienda/finalizar', [TiendaVendedorController::class, 'finalizarVentaVendedor'])->name('vendedor.tienda.finalizar');

    Route::get('/tienda/finalizar', fn () => redirect()->route('vendedor.tienda')->with('error', 'Acceso inválido.'));

    // Resumen de compra
    Route::get('/compra/{id}/ok', [TiendaVendedorController::class, 'resumenCompraVendedor'])->name('vendedor.compra.ok')->whereNumber('id');

    // Factura PDF
    Route::get('/compra/{id}/factura', [TiendaVendedorController::class, 'facturaVendedor'])->name('vendedor.compra.factura')->whereNumber('id');

    // Checkout Pro (MercadoPago)
    Route::match(['get','post'], '/compra/{venta}/pagar-mp', [PagoMPController::class, 'crearPreferencia'])->name('vendedor.pagar-mp')->whereNumber('venta');
});

/*
|--------------------------------------------------------------------------
| PROVEEDORES (portal + auth)
|--------------------------------------------------------------------------
*/
Route::get('/proveedores', [ProveedoresPortalController::class, 'showPortal'])->name('proveedores');
Route::post('/proveedores/registro', [ProveedoresPortalController::class, 'register'])->name('proveedores.register');

// Login proveedores
Route::middleware('guest')->group(function () {
    Route::get('/proveedores/ingresar',  [ProveedoresLoginController::class, 'show'])->name('proveedores.login');
    Route::post('/proveedores/ingresar', [ProveedoresLoginController::class, 'authenticate'])->name('proveedores.login.post');
});
Route::post('/proveedores/salir', [ProveedoresLoginController::class, 'logout'])->middleware('auth:proveedores')->name('proveedores.logout');

// Tienda Proveedores
Route::middleware('auth:proveedores')->group(function () {
    // 📄 Factura proveedor
    Route::get('/proveedor/factura/{id}', [TiendaProveedorController::class, 'facturaProveedor'])->name('proveedor.factura')->whereNumber('id');

    // Panel
    Route::get('/proveedores/panel', [ProveedoresPortalController::class, 'dashboard'])->name('proveedores.panel');

    // Tienda
    Route::get('/proveedor/tienda', [TiendaProveedorController::class, 'tiendaProveedor'])->name('proveedor.tienda');
    Route::post('/proveedor/tienda/agregar-producto', [TiendaProveedorController::class, 'agregarProductoProveedor'])->name('proveedor.tienda.add');
    Route::post('/proveedor/tienda/quitar-producto',  [TiendaProveedorController::class, 'quitarProductoProveedor'])->name('proveedor.tienda.remove');
    Route::post('/proveedor/tienda/finalizar',        [TiendaProveedorController::class, 'finalizarVentaProveedor'])->name('proveedor.tienda.finalizar');
    Route::get('/proveedor/tienda/finalizar', fn () => redirect()->route('proveedor.tienda')->with('error', 'Acceso inválido.'));

    // Resumen de compra
    Route::get('/proveedor/compra/{id}/ok', [TiendaProveedorController::class, 'resumenCompraProveedor'])->name('proveedor.compra.ok')->whereNumber('id');

    // Checkout Pro (MercadoPago)
    Route::match(['get','post'], '/proveedor/compra/{venta}/pagar-mp', [PagoMPController::class, 'crearPreferencia'])->name('proveedor.pagar-mp')->whereNumber('venta');
});

/*
|--------------------------------------------------------------------------
| MERCADO PAGO: webhook + back_urls
|--------------------------------------------------------------------------
*/
Route::post('/mp/webhook', [PagoMPController::class, 'webhook'])->name('mp.webhook');
Route::get('/mp/success/{venta}', [PagoMPController::class, 'success'])->name('mp.success')->whereNumber('venta');
Route::get('/mp/failure/{venta}', [PagoMPController::class, 'failure'])->name('mp.failure')->whereNumber('venta');
Route::get('/mp/pending/{venta}', [PagoMPController::class, 'pending'])->name('mp.pending')->whereNumber('venta');
