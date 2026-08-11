<?php

namespace App\Http\Controllers;

use App\Models\ImagenProducto;
use Illuminate\Http\Request;

// Controlador de la entidad 'ImagenProducto'
class ImagenProductoController extends Controller
{
    // Método para listar todas las imágenes de productos
    public function index()
    {
        // Recupera todas las imágenes de productos
        $imagenes = ImagenProducto::with('producto')->get();
        
        // Devuelve los datos en formato JSON
        return response()->json($imagenes);
    }

    // Método para crear una nueva imagen de producto en la base de datos
    public function store(Request $request)
    {
        // Valida la solicitud de entrada
        $request->validate([
            'fk_id_producto' => 'required|exists:productos,id_producto', // Validar que el producto exista
            'guid' => 'required|string|unique:imagenes_productos,guid', // Validar el GUID
            'es_portada' => 'nullable|boolean', // Validar que es_portada sea un booleano
        ]);

        // Crea una nueva imagen de producto con los datos recibidos
        $imagen = ImagenProducto::create($request->all());
        
        // Devuelve los datos de la nueva imagen en formato JSON, con un código de estado HTTP 201 (creado)
        return response()->json($imagen, 201);
    }

    // Método para obtener los detalles de una imagen de producto específica
    public function show($id)
    {
        // Busca la imagen por su ID y carga el producto asociado
        $imagen = ImagenProducto::with('producto')->findOrFail($id);
        
        // Devuelve los datos de la imagen en formato JSON
        return response()->json($imagen);
    }

    // Método para actualizar una imagen de producto existente en la base de datos
    public function update(Request $request, $id)
    {
        // Encuentra la imagen por su ID, si no existe lanza una excepción
        $imagen = ImagenProducto::findOrFail($id);
        
        // Valida la solicitud de entrada
        $request->validate([
            'fk_id_producto' => 'sometimes|required|exists:productos,id_producto', // Validar que el producto exista
            'guid' => 'sometimes|required|string|unique:imagenes_productos,guid,' . $imagen->id_imagen, // Validar el GUID (excluyendo la imagen actual)
            'es_portada' => 'nullable|boolean', // Validar que es_portada sea un booleano
        ]);

        // Actualiza la imagen con los nuevos datos recibidos
        $imagen->update($request->all());
        
        // Devuelve los datos actualizados de la imagen en formato JSON
        return response()->json($imagen);
    }

    // Método para eliminar una imagen de producto de la base de datos
    public function destroy($id)
    {
        // Encuentra la imagen por su ID, si no existe lanza una excepción
        $imagen = ImagenProducto::findOrFail($id);
        
        // Elimina la imagen
        $imagen->delete();
        
        // Devuelve una respuesta vacía con un código de estado HTTP 204 (sin contenido)
        return response()->json(null, 204);
    }
}
