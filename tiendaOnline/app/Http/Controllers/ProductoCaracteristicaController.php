<?php

namespace App\Http\Controllers;

use App\Models\ProductoCaracteristica;
use Illuminate\Http\Request;

// Controlador de la entidad 'ProductoCaracteristica'
class ProductoCaracteristicaController extends Controller
{
    // Método para obtener todas las relaciones producto-característica
    public function index()
    {
        // Recupera todas las relaciones producto-característica
        $productoCaracteristicas = ProductoCaracteristica::with(['producto', 'caracteristica'])->get();
        
        // Devuelve los datos en formato JSON
        return response()->json($productoCaracteristicas);
    }

    // Método para crear una nueva relación producto-característica
    public function store(Request $request)
    {
        // Crea una nueva relación producto-característica con los datos recibidos
        $productoCaracteristica = ProductoCaracteristica::create($request->all());
        
        // Devuelve los datos de la nueva relación en formato JSON, con un código de estado HTTP 201 (creado)
        return response()->json($productoCaracteristica, 201);
    }

    // Método para obtener los detalles de una relación específica
    public function show($id_producto, $id_caracteristica)
    {
        // Busca la relación producto-característica por sus claves foráneas
        $productoCaracteristica = ProductoCaracteristica::where('fk_id_producto', $id_producto)
                                                       ->where('fk_id_caracteristica', $id_caracteristica)
                                                       ->with(['producto', 'caracteristica'])
                                                       ->firstOrFail();
        
        // Devuelve los datos de la relación en formato JSON
        return response()->json($productoCaracteristica);
    }

    // Método para actualizar una relación producto-característica
    public function update(Request $request, $id_producto, $id_caracteristica)
    {
        // Encuentra la relación por sus claves foráneas
        $productoCaracteristica = ProductoCaracteristica::where('fk_id_producto', $id_producto)
                                                       ->where('fk_id_caracteristica', $id_caracteristica)
                                                       ->firstOrFail();
        
        // Actualiza la relación con los nuevos datos
        $productoCaracteristica->update($request->all());
        
        // Devuelve los datos actualizados en formato JSON
        return response()->json($productoCaracteristica);
    }

    // Método para eliminar una relación producto-característica
    public function destroy($id_producto, $id_caracteristica)
    {
        // Encuentra la relación por sus claves foráneas
        $productoCaracteristica = ProductoCaracteristica::where('fk_id_producto', $id_producto)
                                                       ->where('fk_id_caracteristica', $id_caracteristica)
                                                       ->firstOrFail();
        
        // Elimina la relación
        $productoCaracteristica->delete();
        
        // Devuelve una respuesta vacía con un código de estado HTTP 204 (sin contenido)
        return response()->json(null, 204);
    }
}
