<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Caracteristica;
use App\Models\ProductoCaracteristica;
use App\Models\Valoracion;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

// Controlador de la entidad 'Producto'
class ProductoController extends Controller
{
    // Método para obtener todos los productos, incluyendo su categoría relacionada.
    public function index()
    {
        // Recupera productos en orden aleatorio con sus valoraciones y los pagina
        $productos = Producto::withCount([
            'valoraciones as promedio_valoracion' => function ($query) {
                $query->select(DB::raw('avg(valoracion)'));
            },
            'valoraciones as total_valoraciones' // Contar las valoraciones asociadas
        ])
            ->with('promocion')
            ->inRandomOrder()
            ->paginate(15);
 
        // Devuelve la vista con los productos
        return view('index.productos', compact('productos'));
    }

    // Método para obtener los detalles de un producto específico, junto con su categoría.
    public function showIndex($id)
    {
        $producto = Producto::query()
            ->withAvg('valoraciones as promedio_valoracion', 'valoracion')
            ->withCount('valoraciones as total_valoraciones')
            ->findOrFail($id);
    
        $valoraciones = Valoracion::with('usuario')
            ->where('fk_id_producto', $id)
            ->get();
    
        return view('index.producto', compact('producto', 'valoraciones'));
    }

    // Método para obtener los detalles de un producto específico, junto con su categoría.
    public function show($id)
    {
        $producto = Producto::with('caracteristicas.caracteristica')->findOrFail($id);
        return view('dashboard.partials.productoInfo', compact('producto'));
    }

    // Método para buscar productos
    public function search(Request $request)
    {
        $query = $request->get('query');
        
        // Validar que el término no esté vacío
        if (!$query) {
            return redirect()->back()->with('error', 'El término de búsqueda es obligatorio.');
        }

        // Buscar productos con el promedio de valoraciones y el conteo de valoraciones
        $productos = Producto::withCount([
            'valoraciones as promedio_valoracion' => function ($queryValoraciones) {
                $queryValoraciones->select(DB::raw('avg(valoracion)'));
            },
            'valoraciones as total_valoraciones' // Contar las valoraciones asociadas
        ])
            ->with('promocion') // Incluir la relación de promociones
            ->where('nombre', 'like', "%{$query}%") // Filtrar por nombre
            ->paginate(15);

        return view('index.resultados', compact('productos', 'query'));
    }

    // Método para crear un nuevo producto en la base de datos.
    public function store(Request $request)
    {
        // Valida la solicitud para asegurarse de que los datos cumplen con las reglas definidas
        $request->validate([
            'nombre' => 'required|string|max:255', // Nombre requerido, tipo string y máximo 255 caracteres
            'fk_id_categoria' => 'nullable|exists:categorias,id_categoria', // La categoría puede ser nula, pero si se proporciona, debe existir
            'precio' => 'required|numeric', // Precio requerido, tipo numérico
            'stock' => 'required|integer', // Stock requerido, tipo entero
            'img1' => 'nullable|string', // Imagen principal opcional, tipo string
            'imagenes' => 'nullable|array|max:4', // Hasta 4 imágenes
            'imagenes.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048', // Validar cada archivo de imagen
        ]);

        // Crear el producto en la base de datos
        $producto = Producto::create([
            'nombre' => $request->nombre,
            'precio' => $request->precio,
            'stock' => $request->stock,
            'fk_id_categoria' => $request->subcategoria,
            'img1' => $request->img1,
            'img2' => $request->img2,
            'img3' => $request->img3,
            'img4' => $request->img4,
            'img5' => $request->img5,
            // Guardar otras columnas como imagenes, etc. si las tienes
        ]);

        // Procesar las características enviadas en el formulario
        if ($request->has('caracteristicas')) {
            foreach ($request->caracteristicas as $idCaracteristica => $valor) {
                ProductoCaracteristica::create([
                    'fk_id_producto' => $producto->id_producto,
                    'fk_id_caracteristica' => $idCaracteristica,
                    'valor' => $valor ?? null,
                ]);
            }
        }

        // Redirigir o responder según sea necesario
        return redirect()->route('dashboard.productos')->with('success', 'Producto y características guardados correctamente');
    }

    // Método para actualizar un producto existente en la base de datos.
    public function update(Request $request, $id)
    {
        try{
        // Valida la solicitud para asegurarse de que los datos cumplen con las reglas definidas
        $request->validate([
            'nombre' => 'required|string|max:255', // Nombre requerido, tipo string y máximo 255 caracteres
            'subcategoria' => 'required|exists:categorias,id_categoria', // La categoría puede ser nula, pero si se proporciona, debe existir
            'precio' => 'required|numeric', // Precio requerido, tipo numérico
            'stock' => 'required|integer', // Stock requerido, tipo entero
            'img1' => 'nullable|image|mimes:jpg,jpeg,png,bmp,gif,svg,webp|max:2048', // Imagen principal opcional
            'imagenes' => 'nullable|array|max:4', // Hasta 4 imágenes
            'imagenes.*' => 'image|mimes:jpg,jpeg,png,bmp,gif,svg,webp|max:2048', // Validar cada archivo de imagen
        ]);

        // Buscar el producto por su ID
        $producto = Producto::findOrFail($id);

        // Obtener el nombre de la categoría
        $categoria = Categoria::find($request->subcategoria);

        // Formatear el nombre de la categoría eliminando los espacios y convirtiéndolo en un formato adecuado
        $categoriaNombre = str_replace(' ', '', ucwords(strtolower($categoria->nombre)));

        // Eliminar acentos
        $categoriaNombre = iconv('UTF-8', 'ASCII//TRANSLIT', $categoriaNombre);

        // Asegurarse de que no haya caracteres no alfanuméricos
        $categoriaNombre = preg_replace('/[^A-Za-z0-9\-]/', '', $categoriaNombre);

        // Crear el directorio de la categoría si no existe
        $destinationPath = public_path('images/Productos/' . $categoriaNombre);

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true); // Crear el directorio si no existe
        }   

        // Manejo de imagen principal (img1)
        if ($request->hasFile('img1')) {
            // Eliminar la imagen anterior si existe
            $previousImagePath = public_path($producto->img1);
            if ($producto->img1 && file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }

            // Guardar la nueva imagen
            $originalName = $request->file('img1')->getClientOriginalName();
            $request->file('img1')->move($destinationPath, $originalName);

            // Guardar la ruta relativa en la base de datos
            $producto->img1  = 'images/Productos/'. $categoriaNombre . '/' . $originalName;
        }

        // Manejo de imágenes adicionales (img2, img3, img4, img5)
        if ($request->has('imagenes') && is_array($request->imagenes)) {
            foreach ($request->imagenes as $index => $imagen) {
                $campo = 'img' . ($index + 2); // img2, img3, img4, img5

                // Eliminar la imagen anterior si existe
                if ($producto->$campo) {
                    $previousImagePath = public_path($producto->$campo);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }

                // Guardar la nueva imagen
                $originalName = $imagen->getClientOriginalName();
                $imagen->move($destinationPath, $originalName);

                // Guardar la ruta relativa en la base de datos
                $producto->$campo  = 'images/Productos/'. $categoriaNombre . '/' . $originalName;
            }
        }

        // Actualizar los datos del producto
        $producto->update([
            'nombre' => $request->nombre,
            'fk_id_categoria' => $request->subcategoria,
            'precio' => $request->precio,
            'stock' => $request->stock,
        ]);

        // Actualizar las características si se enviaron
        if ($request->has('caracteristicas')) {
            foreach ($request->caracteristicas as $caracteristicaId => $valor) {
                $productoCaracteristica = ProductoCaracteristica::where('fk_id_producto', $producto->id_producto)
                                                                ->where('fk_id_caracteristica', $caracteristicaId)
                                                                ->first();

                if ($productoCaracteristica) {
                    // Si ya existe la relación, actualizamos el valor
                    $productoCaracteristica->update(['valor' => $valor]);
                } else {
                    // Si no existe, creamos una nueva relación
                    ProductoCaracteristica::create([
                        'fk_id_producto' => $producto->id_producto,
                        'fk_id_caracteristica' => $caracteristicaId,
                        'valor' => $valor
                    ]);
                }
            }
        }

        // Redirigir al usuario con un mensaje de éxito
        return redirect()->route('producto.edit', $producto->id_producto)->with('success', 'Producto actualizado correctamente');
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    // Método para eliminar un producto de la base de datos.
    public function destroy($id)
    {
        // Encuentra el producto por su ID, si no existe lanza una excepción
        $producto = Producto::findOrFail($id);
        
        // Elimina el producto
        $producto->delete();
        
        // Devuelve una respuesta vacía con un código de estado HTTP 204 (sin contenido)
        return response()->json(null, 204);
    }

    // Método para mostrar el formulario de creación de un nuevo producto.
    public function create()
    {
        $categorias = Categoria::whereNull('fk_id_categoria_padre')->get();
        $subcategorias = Categoria::whereNotNull('fk_id_categoria_padre')->get();
        $caracteristicas = Caracteristica::all();

        return view('dashboard.partials.createProducto', compact('categorias', 'subcategorias', 'caracteristicas'));
    }

    // Método para mostrar el formulario de edición de un producto existente.
    public function edit($id)
    {
        /*
        // Obtener el producto a editar por su ID
        $producto = Producto::findOrFail($id);

        // Obtener las categorías y subcategorías
        $categorias = Categoria::whereNull('fk_id_categoria_padre')->get();
        $subcategorias = Categoria::whereNotNull('fk_id_categoria_padre')->get();

        $subcategoriaProducto = $producto->fk_id_categoria->id_categoria;
        dd($subcategoriaProducto);

        $categoriaProducto = $producto->fk_id_categoria->fk_id_categoria_padre

        // Obtener todas las características
        $caracteristicas = Caracteristica::all();

        // Pasar los datos a la vista
        return view('dashboard.partials.editProducto', compact('producto', 'categorias', 'subcategorias', 'caracteristicas'));*/

       
        // Obtener el producto junto con su subcategoría y la categoría padre
        $producto = Producto::with('categoria.categoriaPadre')->findOrFail($id);

        // Obtener todas las categorías principales
        $categorias = Categoria::whereNull('fk_id_categoria_padre')->get();

        // Obtener todas las subcategorías
        $subcategorias = Categoria::whereNotNull('fk_id_categoria_padre')->get();

        // Subcategoría y categoría asignadas al producto
        $subcategoriaProducto = $producto->categoria; // Subcategoría del producto
        $categoriaProducto = $subcategoriaProducto ? $subcategoriaProducto->categoriaPadre : null; // Categoría padre de la subcategoría

        // Obtener todas las características
        $caracteristicas = Caracteristica::all();

        // Pasar los datos a la vista
        return view('dashboard.partials.editProducto', compact(
            'producto',
            'categorias',
            'subcategorias',
            'subcategoriaProducto',
            'categoriaProducto',
            'caracteristicas'
        ));


    }
}

