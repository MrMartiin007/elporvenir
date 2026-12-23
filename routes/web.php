<?php

use App\Http\Controllers\AuditoriaController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\EntradaController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VentaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Portada (banners, marcas, ofertas, novedades) y catálogo completo en /tienda
Route::get('/', [App\Http\Controllers\ShopController::class, 'home'])->name('home');
Route::get('/tienda', [App\Http\Controllers\ShopController::class, 'tienda'])->name('tienda');

// Rutas Legacy (antiguas) para SEO (Google Search Console 404s)
Route::get('/producto/{id}', function ($id) {
    if (is_numeric($id)) {
        $producto = \App\Models\Producto::find($id);
        if ($producto) {
            $hash = \App\Helpers\IdObfuscator::encode($producto->id);
            $newSlug = \Illuminate\Support\Str::slug($producto->detalle_producto);
            return redirect()->route('producto.show', ['hash' => $hash, 'slug' => $newSlug], 301);
        }
    }
    abort(404);
})->where('id', '[0-9]+');

Route::get('/producto/{hash}-{slug?}', [App\Http\Controllers\ShopController::class, 'showProduct'])
    ->name('producto.show');
Route::get('/buscar', [App\Http\Controllers\ShopController::class, 'sugerencias'])
    ->middleware('throttle:90,1')->name('tienda.buscar');
Route::get('/marcas',[App\Http\Controllers\ShopController::class, 'marcas'])->name('tienda.marcas');
Route::get('/marca/{id}-{slug?}', [App\Http\Controllers\ShopController::class, 'marca'])
    ->where('id', '[0-9]+')
    ->name('marca.show');
Route::get('/contacto',[App\Http\Controllers\ShopController::class, 'contact'])->name('contact');
Route::view('/terminos-y-condiciones', 'legal.terminos')->name('legal.terminos');
Route::view('/politica-de-devoluciones-y-cambios', 'legal.devoluciones')->name('legal.devoluciones');

// Rutas del carrito/shop (públicas - no requieren autenticación)
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CarritoController::class, 'index'])->name('index');
    Route::get('/resumen', [CarritoController::class, 'resumen'])->name('resumen');
    Route::post('/agregar', [CarritoController::class, 'agregar'])->name('agregar');
    Route::patch('/actualizar', [CarritoController::class, 'actualizar'])->name('actualizar');
    Route::delete('/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('eliminar');
    Route::delete('/vaciar', [CarritoController::class, 'vaciar'])->name('vaciar');

    // Rutas del checkout (dentro de shop)
    Route::prefix('checkout')->name('checkout.')->group(function () {
        Route::get('/', [CheckoutController::class, 'index'])->name('index');
        Route::post('/procesar', [CheckoutController::class, 'procesar'])->name('procesar');
        Route::get('/municipios/{departamento_id}', [CheckoutController::class, 'getMunicipios'])->name('municipios');
        Route::get('/confirmacion/{id}', [CheckoutController::class, 'confirmacion'])->middleware('signed:relative')->name('confirmacion');
    });
});



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');


Route::middleware(['auth', 'role:superadmin|venta'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::resource('productos', ProductoController::class);
        Route::post('/producto/generar-descripcion', [ProductoController::class, 'generarDescripcion'])->middleware('throttle:15,1')->name('productos.descripcion');
        Route::resource('marcas', MarcaController::class);
        Route::resource('entradas', EntradaController::class);
        Route::resource('ventas', VentaController::class);
        Route::post('/ventas/escanear', [VentaController::class, 'escanear'])->name('ventas.escanear');
        Route::get('/producto/consultar', [ProductoController::class, 'consultarProducto'])->name('productos.consultar');
        Route::get('/producto/codigo-disponible', [ProductoController::class, 'codigoDisponible'])->middleware('throttle:180,1')->name('productos.codigo');
        Route::get('/producto/sugerencias', [ProductoController::class, 'sugerencias'])->middleware('throttle:120,1')->name('productos.sugerencias');

        // Ubicaciones (Departamentos y Municipios)
        Route::get('/ubicaciones', [App\Http\Controllers\UbicacionController::class, 'index'])->name('ubicaciones.index');
        Route::post('/ubicaciones/departamento', [App\Http\Controllers\UbicacionController::class, 'storeDepartamento'])->name('ubicaciones.departamento.store');
        Route::put('/ubicaciones/departamento/{id}', [App\Http\Controllers\UbicacionController::class, 'updateDepartamento'])->name('ubicaciones.departamento.update');
        Route::delete('/ubicaciones/departamento/{id}', [App\Http\Controllers\UbicacionController::class, 'destroyDepartamento'])->name('ubicaciones.departamento.destroy');
        Route::post('/ubicaciones/municipio', [App\Http\Controllers\UbicacionController::class, 'storeMunicipio'])->name('ubicaciones.municipio.store');
        Route::put('/ubicaciones/municipio/{id}', [App\Http\Controllers\UbicacionController::class, 'updateMunicipio'])->name('ubicaciones.municipio.update');
        Route::delete('/ubicaciones/municipio/{id}', [App\Http\Controllers\UbicacionController::class, 'destroyMunicipio'])->name('ubicaciones.municipio.destroy');
        Route::patch('/ubicaciones/toggle/{tipo}/{id}', [App\Http\Controllers\UbicacionController::class, 'toggleActivo'])->name('ubicaciones.toggle');

        // Pedidos Online (Order Management)
        // Registrar pedidos que llegan por redes sociales (va antes del resource para que "crear" no se tome como un id)
        Route::get('pedidos/novedades', [App\Http\Controllers\PedidoController::class, 'novedades'])->name('pedidos.novedades');
    Route::get('pedidos/crear', [App\Http\Controllers\PedidoController::class, 'create'])->name('pedidos.create');
        Route::post('pedidos', [App\Http\Controllers\PedidoController::class, 'store'])->name('pedidos.store');
        Route::resource('pedidos', App\Http\Controllers\PedidoController::class)->only(['index', 'show']);
        Route::patch('pedidos/{id}/status', [App\Http\Controllers\PedidoController::class, 'updateStatus'])->name('pedidos.updateStatus');
        Route::post('pedidos/{pedido}/pago', [App\Http\Controllers\PedidoController::class, 'actualizarPago'])->name('pedidos.pago');
        Route::get('pedidos/productos/buscar', [App\Http\Controllers\PedidoController::class, 'searchProducts'])->name('pedidos.productos.buscar');
        Route::post('pedidos/{pedido}/detalles', [App\Http\Controllers\PedidoController::class, 'addDetail'])->name('pedidos.detalles.store');
        Route::post('pedidos/{pedido}/enviar', [App\Http\Controllers\PedidoController::class, 'markAsShipped'])->name('pedidos.enviar');

        // Auditoria Module
        Route::get('/auditoria', [AuditoriaController::class, 'index'])->name('auditoria.index');
        Route::get('/auditoria/iniciar', [AuditoriaController::class, 'iniciarAuditoria'])->name('auditoria.iniciar');
        Route::get('/auditoria/create', [AuditoriaController::class, 'create'])->name('auditoria.create');
        Route::get('/auditoria/ir/{codigo}', [AuditoriaController::class, 'irAuditarProducto'])->name('auditoria.ir');
        Route::post('/auditoria', [AuditoriaController::class, 'store'])->name('auditoria.store');
        Route::post('/auditoria/{auditoria}/cerrar', [AuditoriaController::class, 'cerrarAuditoria'])->name('auditoria.cerrar');
        Route::get('/auditoria/{id}', [AuditoriaController::class, 'show'])->name('auditoria.show');

    });
});

Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // Portada de la tienda: banners y video
        Route::resource('banners', App\Http\Controllers\BannerController::class)->except(['show']);
        Route::patch('banners/{banner}/toggle', [App\Http\Controllers\BannerController::class, 'toggle'])->name('banners.toggle');

        // Apariencia: ambientación de temporada (Navidad, Otoño...)
        Route::get('apariencia', [App\Http\Controllers\AparienciaController::class, 'index'])->name('apariencia.index');
        Route::post('apariencia/apagar', [App\Http\Controllers\AparienciaController::class, 'apagar'])->name('apariencia.apagar');
        Route::put('apariencia/{clave}', [App\Http\Controllers\AparienciaController::class, 'update'])->name('apariencia.update');

        Route::resource('empresas', App\Http\Controllers\EmpresaController::class);
        Route::resource('facturas', App\Http\Controllers\FacturaController::class);

        // Reportes Module
        Route::resource('reportes', App\Http\Controllers\ReporteController::class)->only(['index']);

        // Inventario Module
        Route::get('/inventario', [App\Http\Controllers\InventarioController::class, 'index'])->name('inventario.index');
        Route::get('/inventario/exportar', [App\Http\Controllers\InventarioController::class, 'exportarExcel'])->name('inventario.exportar');



        // Calendar Routes
        Route::get('/calendario', [App\Http\Controllers\CalendarioController::class, 'index'])->name('calendario.index');
        Route::patch('/cheques/{id}/confirmar', [App\Http\Controllers\CalendarioController::class, 'confirmarCheque'])->name('cheques.confirmar');
        Route::patch('/tarjetas/{id}/confirmar', [App\Http\Controllers\CalendarioController::class, 'confirmarTarjeta'])->name('tarjetas.confirmar');
        Route::patch('/cheques/{id}/anular', [App\Http\Controllers\CalendarioController::class, 'anularCheque'])->name('cheques.anular');
        Route::patch('/tarjetas/{id}/anular', [App\Http\Controllers\CalendarioController::class, 'anularTarjeta'])->name('tarjetas.anular');
        // Factura Liquidation & Routes
        Route::get('facturas/{id}/liquidar', [App\Http\Controllers\FacturaController::class, 'liquidar'])->name('facturas.liquidar');
        Route::post('facturas/{id}/pagar-efectivo', [App\Http\Controllers\FacturaController::class, 'pagarEfectivo'])->name('facturas.pagar_efectivo');
        Route::post('facturas/pagar-cheque', [App\Http\Controllers\FacturaController::class, 'pagarCheque'])->name('facturas.pagar_cheque');
        Route::post('facturas/pagar-tarjeta', [App\Http\Controllers\FacturaController::class, 'pagarTarjeta'])->name('facturas.pagar_tarjeta');
        Route::post('facturas/pagar-deposito', [App\Http\Controllers\FacturaController::class, 'pagarDeposito'])->name('facturas.pagar_deposito');

        // Payments Module
        Route::get('/pagos', [App\Http\Controllers\PagoController::class, 'index'])->name('pagos.index');



        // Configuración de Tarifas
        Route::post('configuracion/tarifa', [App\Http\Controllers\ConfiguracionController::class, 'storeTarifa'])->name('configuracion.tarifa.store');

        Route::patch('pedidos/{pedido}/detalles/{detalle}', [App\Http\Controllers\PedidoController::class, 'updateDetail'])->name('pedidos.detalles.update');
        Route::delete('pedidos/{pedido}/detalles/{detalle}', [App\Http\Controllers\PedidoController::class, 'destroyDetail'])->name('pedidos.detalles.destroy');

    });
});

require __DIR__ . '/auth.php';


// Acciones de ventas (mismas direcciones de siempre): solo con sesión iniciada y rol de administrador o ventas.
// verEliminados además exige superadmin dentro del controlador.
Route::middleware(['auth', 'role:superadmin|venta'])->group(function () {
    Route::get('/ventas/nueva', [VentaController::class, 'iniciarVenta'])->name('ventas.nueva');
    Route::patch('/ventas/{venta}/cerrar', [VentaController::class, 'cerrarVenta'])->name('ventas.cerrar');
    Route::patch('/ventas/{venta}/reabrir', [VentaController::class, 'reabrir'])->name('ventas.reabrir');
    Route::delete('/ventas/codigo/{id}', [VentaController::class, 'eliminarCodigoNoEncontrado'])->name('ventas.eliminar-codigo');
    Route::get('/ventas/{venta}/eliminados', [VentaController::class, 'verEliminados'])->name('ventas.eliminados');
});

// Feed de productos para Google Merchant Center
Route::get('/feeds/google-merchant.xml', [App\Http\Controllers\MerchantFeedController::class, 'google'])->name('feed.google-merchant');

// Sitemap for SEO
Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

// Route::get('/shop', [App\Http\Controllers\ShopController::class, 'shop'])->name('shop');
