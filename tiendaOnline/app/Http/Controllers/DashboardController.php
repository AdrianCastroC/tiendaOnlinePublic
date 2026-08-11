<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Promocion;
use App\Models\Categoria;
use App\Models\User;

class DashboardController extends Controller
{
    //Metodo para cargar los pedidos
    public function pedidos()
    {
        $pedidos = Pedido::with('lineasPedido.producto')->paginate(10);
        return view('dashboard.partials.pedidos', compact('pedidos')); // Vista parcial para Pedidos
    }

    // Método para cargar los productos
    public function productos()
    {
        $productos = Producto::paginate(13);
        return view('dashboard.partials.productos', compact('productos')); // Vista parcial para Productos
    }

    // Método para cargar las promociones
    public function promociones()
    {
        $promociones = Promocion::paginate(13);
        return view('dashboard.partials.promociones', compact('promociones')); // Vista parcial para Productos
    }

    // Método para cargar las categorías
    public function categorias()
    {
        $categorias = Categoria::whereNull('fk_id_categoria_padre')->get();
        $subcategorias = Categoria::whereNotNull('fk_id_categoria_padre')->get();
        return view('dashboard.partials.categorias', compact('categorias', 'subcategorias')); // Vista parcial para Caracteristicas
    }

    // Método para cargar las características
    public function caracteristicas()
    {   
        // Obtener todas las categorías
        $categorias = Categoria::whereNull('fk_id_categoria_padre')->get();
        $subcategorias = Categoria::whereNotNull('fk_id_categoria_padre')->get();

        // Retornar la vista pasando las categorías
        return view('dashboard.partials.caracteristicas', compact('categorias', 'subcategorias'));
    }


    // Método para cargar los usuarios
    public function usuarios()
    {
        $usuarios = User::with('persona')->paginate(13);

        return view('dashboard.partials.usuarios', compact('usuarios')); // Vista parcial para Usuarios
    }
}
