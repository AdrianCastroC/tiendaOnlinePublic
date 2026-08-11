<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\CaracteristicaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\ValoracionController;
use App\Http\Controllers\PromocionController;

/*
|--------------------------------------------------------------------------
| RUTAS FRONTEND - PÚBLICAS
|--------------------------------------------------------------------------
*/

// Ruta para mostrar los productos en la vista index
Route::get('/', [ProductoController::class, 'index'])->name('productos.index');

// Ruta para mostrar un producto en la vista index
Route::get('/producto/{id}', [ProductoController::class, 'showIndex'])->name('producto.showIndex');

// Ruta para mostrar los productos de una categoria en la vista index
Route::get('/categoria/{id}', [CategoriaController::class, 'showIndex'])->name('categoria.showIndex');

//Ruta para mostrar la vista busqueda
Route::post('/productos/search', [ProductoController::class, 'search'])->name('productos.search');

//Ruta para ver los productos de una promocion
Route::get('/promocion/{nombre}', [PromocionController::class, 'showProductos'])->name('promocion.showProductos');

// Ruta politicas de privacidad
Route::get('/privacidad', function () { return view('index/privacidad');})->name('privacidad');
// Ruta politicas de devolucion
Route::get('/devoluciones', function () { return view('index/devoluciones');})->name('devoluciones');
// Ruta politicas de cookies
Route::get('/cookies', function () { return view('index/cookies');})->name('cookies');

/*
|--------------------------------------------------------------------------
| AUTENTICACIÓN
|--------------------------------------------------------------------------
|
| Gestión de inicio y cierre de sesión.
| El grupo protegido requiere usuario autenticado.
|
*/

// Ruta para mostrar formulario de login
Route::view('/login', 'auth.login')->name('login.view'); 

// Ruta para procesar el login (envio del formulario)
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login');


/*
|--------------------------------------------------------------------------
| RUTAS FRONTEND - USUARIO AUTENTICADO
|--------------------------------------------------------------------------
|
| Acciones relacionadas con carrito, pedidos, pagos y perfil.
|
*/

Route::middleware(['auth'])->group(function (){

    // Ruta para cerrar la sesion del usuario autenticado
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    
    // Ruta para mostrar el perfil del usuario autenticado
    Route::view('profile', 'profile')->name('profile');

    //Ruta para mostrar la vista de perfil
    Route::get('/perfil', [UserController::class, 'showProfile'])->name('perfil');

    /*
    |--------------------------------------------------------------------------
    | RUTAS CARRITO
    |--------------------------------------------------------------------------
    */
    
    // Ruta para agregar un producto al carrito
    Route::post('/carrito/agregar', [CarritoController::class, 'addToCarrito'])->name('carrito.agregar');
   
    // Ruta para borrar una unidad de producto del carrito
    Route::patch('/carrito/{id}', [CarritoController::class, 'remove'])->name('carrito.remove');
    
    // Ruta para borrar un producto del carrito
    Route::delete('/carrito/delete/{id}', [CarritoController::class, 'delete'])->name('carrito.delete');
    
    // Ruta para mostrar la vista cesta
    Route::get('/cesta', [CarritoController::class, 'mostrarCesta'])->name('cesta');
    
    Route::middleware(['verified'])->group(function (){

        /*
        |--------------------------------------------------------------------------
        | RUTA DIRECCIONES
        |--------------------------------------------------------------------------
        */

        // Ruta para actualizarlas direcciones de una persona
        Route::put('/persona/direcciones/{id}', [PersonaController::class, 'updateDirecciones'])->name('persona.updateDirecciones');
    
        /*
        |--------------------------------------------------------------------------
        | RUTAS CARRITO
        |--------------------------------------------------------------------------
         */
        
        // Ruta para mostrar la vista envio
        Route::get('/envio', [CarritoController::class, 'mostrarEnvio'])->name('envio');
        
        // Ruta para mostrar la vista pago
        Route::get('/pago', [CarritoController::class, 'mostrarPago'])->name('pago');
    
        /*
        |--------------------------------------------------------------------------
        | RUTAS PAGO
        |--------------------------------------------------------------------------
         */
        
         // Ruta para procesar el pago
        Route::post('/procesar-pago', [PagoController::class, 'procesarPago'])->name('procesarPago');
        
        // Ruta para mostrar la vista de compra exitosa
        Route::get('/compraExitosa', [PagoController::class, 'compraExitosa'])->name('compraExitosa');
        
        // Ruta para mostrar la vista de compra cancelada
        Route::get('/compraCancelada', [PagoController::class, 'compraCancelada'])->name('compraCancelada');
    
        /*
        |--------------------------------------------------------------------------
        | RUTAS PEDIDOS
        |--------------------------------------------------------------------------
         */
        
        // Ruta para obtener un pedido
        Route::get('/pedidos/{id}/detalles', [PedidoController::class, 'show'])->name('pedido.detalles');
        
        // Ruta para descargar la factura de un pedido
        Route::get('/pedidos/{id}/factura', [PedidoController::class, 'descargarFactura'])->name('pedido.factura');
    
        /*
        |--------------------------------------------------------------------------
        | RUTAS VALORACIONES
        |--------------------------------------------------------------------------
         */
        
        // Ruta para crear una valoración de un producto
        Route::post('/valoraciones', [ValoracionController::class, 'store'])->name('valoraciones.store');
        
        // Ruta para modificar la valoracion de un producto
        Route::put('/valoraciones/{id}', [ValoracionController::class, 'update'])->name('valoraciones.update');
    
    });
});


/*
|--------------------------------------------------------------------------
| RUTAS PRIVADAS - PANEL ADMIN
|--------------------------------------------------------------------------
|
| Funcionalidades internas del dashboard.
| Deberían estar protegidas con auth + verified + admin.
|
*/

Route::prefix('dashboard')
 ->middleware(['auth', 'verified', 'admin'])
 ->group(function () {

    // Ruta principal del Dashboard
    Route::get('/', [CategoriaController::class, 'mostrarCategorias'])
        ->name('dashboard');

    // Rutas del Nav de Dashboard
    Route::get('/pedidos', [DashboardController::class, 'pedidos'])
        ->name('dashboard.pedidos');

    Route::get('/productos', [DashboardController::class, 'productos'])
        ->name('dashboard.productos');

    Route::get('/promociones', [DashboardController::class, 'promociones'])
        ->name('dashboard.promociones');

    Route::get('/categorias', [DashboardController::class, 'categorias'])
        ->name('dashboard.categorias');

    Route::get('/caracteristicas', [DashboardController::class, 'caracteristicas'])
        ->name('dashboard.caracteristicas');

    Route::get('/usuarios', [DashboardController::class, 'usuarios'])
        ->name('dashboard.usuarios');
        
    /*
    |--------------------------------------------------------------------------
    | RUTAS PROMOCIONES
    |--------------------------------------------------------------------------
    */

    Route::prefix('promocion')->group(function () {
        //Ruta para ver una promocion
        Route::get('/info/{id}', [PromocionController::class, 'mostrar'])->name('promocion.mostrar');
        
        //Ruta para mostrar la vista de crear una promocion
        Route::get('/create', [PromocionController::class, 'create'])->name('promocion.create');
        
        //Ruta para crear una promocion
        Route::post('/', [PromocionController::class, 'store'])->name('promocion.store');
        
        //Ruta para borra una promocion
        Route::delete('/{id}', [PromocionController::class, 'destroy'])->name('promocion.destroy');
        
        //Ruta para activar o desactivar una promocion
        Route::post('/{id}/toggle', [PromocionController::class, 'toggle'])->name('promocion.toggle');
        
        //Ruta para mostrar la vista de editar una promocion
        Route::get('/{id}/edit', [PromocionController::class, 'edit'])->name('promocion.edit');
        
        //Ruta para actualizar una promocion
        Route::put('/{id}', [PromocionController::class, 'update'])->name('promocion.update');
        
        //Ruta para actualizar los productos de una promocion
        Route::post('/{id}/actualizarProductos', [PromocionController::class, 'actualizarProductos'])->name('promocion.actualizarProductos');
        
        //Ruta para resetear los productos de una promocion
        Route::post('/{id}/reset', [PromocionController::class, 'resetearProductos'])->name('promocion.reset');
    });
        

    /*
    |--------------------------------------------------------------------------
    | RUTAS PEDIDOS
    |--------------------------------------------------------------------------
    */
    
    //Ruta para actualizar una linea de pedido
    Route::post('/actualizar-estado-pedido', [PedidoController::class, 'actualizarEstadoPedido'])->name('actualizar.estado.pedido');
    
    // Ruta para enviar el pedido
    Route::post('/pedidos/{pedido}/enviar', [PedidoController::class, 'enviarPedido'])->name('pedidos.enviar');

    /*
    |--------------------------------------------------------------------------
    | RUTAS PRODUCTOS
    |--------------------------------------------------------------------------
    */

    //Ruta para borra un producto
    Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])->name('producto.destroy');
    
    //Ruta para ver un producto
    Route::get('/productos/{id}', [ProductoController::class, 'show'])->name('producto.show');
    
    //Ruta para actualizar un producto
    Route::put('/productos/{id}', [ProductoController::class, 'update'])->name('producto.update');
    
    //Ruta para mostrar la vista de crear un producto
    Route::get('/addProd', [ProductoController::class, 'create'])->name('producto.create');
    
    
    //Ruta para mostrar la vista de editar un producto
    Route::get('/productos/{id}/edit', [ProductoController::class, 'edit'])->name('producto.edit');
    
    //Ruta para crear un producto
    Route::post('/productos', [ProductoController::class, 'store'])->name('producto.store');

    /*
    |--------------------------------------------------------------------------
    | RUTAS CATEGORIAS
    |--------------------------------------------------------------------------
    */

    // Ruta para obtener subcategorías por categoría
    Route::get('/subcategorias/{id}', [CategoriaController::class, 'getSubcategorias'])->name('subcategorias');
    
    // Ruta para eliminar una categoría
    Route::delete('/categorias/{id}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');
    
    // Ruta para eliminar una subcategoría
    Route::delete('/subcategorias/{id}', [CategoriaController::class, 'destroy'])->name('subcategorias.destroy');
    
    // Ruta para crear una nueva categoría
    Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');
    
    // Ruta para crear una nueva subcategoría
    Route::post('/subcategorias', [CategoriaController::class, 'store'])->name('subcategorias.store');

    /*
    |--------------------------------------------------------------------------
    | RUTAS CARACTERISTICAS
    |--------------------------------------------------------------------------
    */

    // Rutas para obtener las características de una subcategoría
    Route::get('/caracteristicas/{subcategoriaId}', [CaracteristicaController::class, 'getBySubcategoria']);
    
    //Eliminar una característica de la base de datos a traves de dashboard de categorías
    Route::delete('/caracteristica/{id}', [CaracteristicaController::class, 'destroy'])->name('caracteristica.destroy');
    
    //Crear una nueva característica en la base de datos a traves de dashboard de categorías
    Route::post('/caracteristicas', [CaracteristicaController::class, 'store'])->name('caracteristicas.store');

    /*
    |--------------------------------------------------------------------------
    | RUTAS USUARIOS
    |--------------------------------------------------------------------------
    */

    // Rutas para mostrar un usuario con su correspondiente persona
    Route::get('/usuarios/{id}', [UserController::class, 'show'])->name('usuario.show');
    
    // Rutas para mostrar todos los usuarios con su correspondiente persona
    Route::get('/usuarios/listado', [UserController::class, 'showAll']);
    
    // Ruta para eliminar un usuario específico
    Route::delete('/usuarios/{id}', [UserController::class, 'destroy']);
    
    // Ruta para actualizar un usuario específico
    Route::put('/usuarios/{id}', [UserController::class, 'update'])->name('usuarios.update');

 });

 
require __DIR__.'/auth.php';
