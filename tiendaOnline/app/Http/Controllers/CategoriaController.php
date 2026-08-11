<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

// Controlador de la entidad 'Categoria'
class CategoriaController extends Controller
{
    // Método para obtener todas las categorías, incluyendo sus subcategorías relacionadas.
    public function index()
    {
        // Obtener todas las categorías con sus subcategorías
        $categorias = Categoria::with('subcategorias')->whereNull('fk_id_categoria_padre')->get();

        // Estructura de la respuesta
        $respuesta = $categorias->map(function($categoria) {
            return [
                'id_categoria' => $categoria->id_categoria,
                'nombre' => $categoria->nombre,
                'subcategorias' => $categoria->subcategorias->map(function($subcategoria) {
                    return [
                        'id_categoria' => $subcategoria->id_categoria,
                        'nombre' => $subcategoria->nombre,
                    ];
                })
            ];
        });

        return response()->json($respuesta);
    }

    // Método para crear una nueva categoría en la base de datos.
    public function store(Request $request)
    {
        // Crea una nueva categoría con los datos recibidos del formulario (request)
        $categoria = Categoria::create($request->all());
        
        // Devuelve los datos de la nueva categoría en formato JSON, con un código de estado HTTP 201 (creado)
        return response()->json($categoria, 201);
    }

    // Método para obtener los detalles de una categoría específica, junto con sus subcategorías.
    public function show($id)
    {
        // Busca la categoría por su ID y carga las subcategorías asociadas
        $categoria = Categoria::with('subcategorias')->findOrFail($id);
        
        // Devuelve los datos de la categoría en formato JSON
        return response()->json($categoria);
    }

    public function showIndex($id)
    {
        //Obten la categoria con id = $id
        $categoria = Categoria::findOrFail($id);

        $subcategorias = collect(); // por defecto vacío

        // Si es una categoría PADRE (no tiene padre)
        if (is_null($categoria->fk_id_categoria_padre)) {

            // Traer subcategorías (para pintarlas en tarjetas)
            $subcategorias = Categoria::where('fk_id_categoria_padre', $id)->get();

            $subcategoriasIds = $subcategorias->pluck('id_categoria');

            // ✅ Añadir a cada subcategoría una imagen aleatoria de uno de sus productos
            $subcategorias->each(function ($sub) {
                $img = Producto::where('fk_id_categoria', $sub->id_categoria)
                    ->whereNotNull('img1')
                    ->inRandomOrder()
                    ->value('img1');

                $sub->imagen_banner = $img ? asset($img) : asset('images/sin_imagen.webp');
            });

            $productos = Producto::whereIn('fk_id_categoria', $subcategoriasIds)
                ->withCount([
                    'valoraciones as total_valoraciones',
                    'valoraciones as promedio_valoracion' => function ($query) {
                        $query->select(DB::raw('coalesce(avg(valoracion), 0)'));
                    }
                ])
                ->inRandomOrder()
                ->paginate();

        } else {
            // Si es SUBCATEGORÍA: productos directos de esa subcategoría
            $productos = Producto::where('fk_id_categoria', $id)
                ->withCount([
                    'valoraciones as total_valoraciones',
                    'valoraciones as promedio_valoracion' => function ($query) {
                        $query->select(DB::raw('coalesce(avg(valoracion), 0)'));
                    }
                ])
                ->inRandomOrder()
                ->paginate();
        }

        //Devuelve una vista con la categoria y sus productos
        return view('index.categoria', compact('categoria', 'subcategorias', 'productos'));
    }

    // Método para actualizar una categoría existente en la base de datos.
    public function update(Request $request, $id)
    {
        // Encuentra la categoría por su ID, si no existe lanza una excepción
        $categoria = Categoria::findOrFail($id);
        
        // Actualiza la categoría con los nuevos datos recibidos del formulario (request)
        $categoria->update($request->all());
        
        // Devuelve los datos actualizados de la categoría en formato JSON
        return response()->json($categoria);
    }

    // Método para eliminar una categoría de la base de datos.
    public function destroy($id)
    {
        // Encuentra la categoría por su ID, si no existe lanza una excepción
        $categoria = Categoria::findOrFail($id);
        
        // Elimina la categoría
        $categoria->delete();
        
        // Devuelve una respuesta vacía con un código de estado HTTP 204 (sin contenido)
        return response()->json(null, 204);
    }

    public function mostrarCategorias()
    {
        // Obtener todas las categorías padre (suponiendo que tienen un campo para identificarlas)
        $categorias = Categoria::whereNull('fk_id_categoria_padre')->get();
        $subcategorias = Categoria::whereNotNull('fk_id_categoria_padre')->get(); // Subcategorías
        return view('dashboard', compact('categorias', 'subcategorias'));
    }

    // Método para obtener subcategorías de una categoría
    public function getSubcategorias($id)
    {
        // Obtener subcategorías para una categoría dada
        $subcategorias = Categoria::where('fk_id_categoria_padre', $id)->get();

        // Devolver las subcategorías en formato JSON
        return response()->json($subcategorias);
    }
}

