<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Persona;

class PersonaController extends Controller
{
    public function updateDirecciones(Request $request, $id)
{
    // Validar los datos
    $request->validate([
        'nombre' => 'required|string|max:255',
        'primer_apellido' => 'required|string|max:255',
        'segundo_apellido' => 'nullable|string|max:255',
        'dni' => 'required|string|max:20',
        'telefono' => 'required|string|max:20',
        'calle_envio' => 'required|string|max:255',
        'numero_envio' => 'nullable|string|max:20',
        'piso_envio' => 'nullable|string|max:20',
        'ciudad_envio' => 'required|string|max:255',
        'codigo_postal_envio' => 'required|string|max:20',
        'estado_envio' => 'required|string|max:255',
        'pais_envio' => 'required|string|max:255',
        'calle_facturacion' => 'required|string|max:255',
        'numero_facturacion' => 'nullable|string|max:20',
        'piso_facturacion' => 'nullable|string|max:20',
        'ciudad_facturacion' => 'required|string|max:255',
        'codigo_postal_facturacion' => 'required|string|max:20',
        'estado_facturacion' => 'required|string|max:255',
        'pais_facturacion' => 'required|string|max:255',
    ]);

    // Buscar y actualizar
    $persona = Persona::findOrFail($id);
    $persona->update($request->all());

    // Redirigir con mensaje de éxito
    return redirect()->back()->with('success', 'Datos actualizados correctamente.');
}

}
