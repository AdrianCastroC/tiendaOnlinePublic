<?php

namespace App\Http\Controllers;

use App\Models\Caracteristica;
use App\Models\Categoria;
use Illuminate\Http\Request;

// Controlador de la entidad 'Caracteristica'
class CaracteristicaController extends Controller
{
    // Método para obtener todas las características.
    public function index()
    {
        // Recupera todas las características
        $caracteristicas = Caracteristica::all();
        
        // Devuelve los datos en formato JSON
        return response()->json($caracteristicas);
    }

    // Método para crear una nueva característica en la base de datos.
    public function store(Request $request)
    {
        try {
            // Validar la entrada
            $request->validate([
                'subcategoriaSubmit' => 'required|exists:categorias,id_categoria',
                'nombreCaracteristica' => 'required|string|max:255',
                'descripcionCaracteristica' => 'nullable|string|max:255',
            ]);

            // Crear la nueva característica
            $caracteristica = new Caracteristica();
            $caracteristica->fk_id_categoria = $request->subcategoriaSubmit;
            $caracteristica->nombre = $request->nombreCaracteristica;
            $caracteristica->descripcion = $request->descripcionCaracteristica;
            $caracteristica->save();

            return response()->json(['message' => 'Característica añadida con éxito'], 201);
        } catch (\Exception $e) {
            \Log::error("Error al crear la característica: " . $e->getMessage());
            return response()->json(['error' => 'Hubo un problema al procesar la solicitud'], 500);
        }
    }

    // Método para obtener los detalles de una característica específica.
    public function show($id)
    {
        // Busca la característica por su ID
        $caracteristica = Caracteristica::findOrFail($id);
        
        // Devuelve los datos de la característica en formato JSON
        return response()->json($caracteristica);
    }

    // Método para actualizar una característica existente en la base de datos.
    public function update(Request $request, $id)
    {
        // Valida los datos de entrada
        $request->validate([
            'nombre' => 'required|string|max:255',
            'usuarioModificacion' => 'required|integer',
        ]);

        // Encuentra la característica por su ID, si no existe lanza una excepción
        $caracteristica = Caracteristica::findOrFail($id);
        
        // Actualiza la característica con los nuevos datos recibidos del formulario (request)
        $caracteristica->update([
            'nombre' => $request->nombre,
            'usuarioModificacion' => $request->usuarioModificacion,
        ]);

        // Devuelve los datos actualizados de la característica en formato JSON
        return response()->json($caracteristica);
    }

    // Método para eliminar una característica de la base de datos.
    public function destroy($id)
    {
        // Encuentra la característica por su ID, si no existe lanza una excepción
        $caracteristica = Caracteristica::findOrFail($id);

        // Elimina la característica directamente de la base de datos
        $caracteristica->delete();

        // Devuelve una respuesta vacía con un código de estado HTTP 204 (sin contenido)
        return response()->json(null, 204);
    }

    public function getBySubcategoria($subcategoriaId)
    {
        $caracteristicas = Caracteristica::where('fk_id_categoria', $subcategoriaId)->get();
        return response()->json($caracteristicas);
    }
}
