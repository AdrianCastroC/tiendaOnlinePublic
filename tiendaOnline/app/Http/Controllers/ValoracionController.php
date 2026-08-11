<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Valoracion;
use App\Models\Producto;
use App\Models\LineaPedido;

class ValoracionController extends Controller
{
    public function store(Request $request)
    {
        $usuarioId = auth()->id();
        $productoId = $request->input('productoId'); // Capturamos el productoId desde el formulario

        // Verificar que el usuario haya comprado el producto
        $haComprado = LineaPedido::where('fk_id_producto', $productoId)
            ->whereHas('pedido', function ($query) use ($usuarioId) {
                $query->where('fk_user_id', $usuarioId);
            })
            ->exists();

        if (!$haComprado) {
            return response()->json(['error' => 'Solo los compradores pueden valorar el producto.'], 403);
        }

        // Validar los datos
        $request->validate([
            'valoracion' => 'required|integer|between:1,5',
            'opinion' => 'nullable|string|max:500',
        ]);

        // Crear la valoración
        Valoracion::create([
            'fk_id_producto' => $productoId,
            'fk_user_id' => $usuarioId,
            'valoracion' => $request->input('valoracion'),
            'opinion' => $request->input('opinion'),
        ]);

        return redirect()->back()->with(['success' => 'Valoración registrada correctamente.']);
    }

    public function update(Request $request, $id)
    {
        // Validar los datos enviados
        $validatedData = $request->validate([
            'valoracion' => 'required|integer|between:1,5',
            'opinion' => 'nullable|string|max:500',
        ]);

        // Buscar la valoración por su ID
        $valoracion = Valoracion::findOrFail($id);

        // Actualizar los datos de la valoración
        $valoracion->valoracion = $validatedData['valoracion'];
        $valoracion->opinion = $validatedData['opinion'];
        $valoracion->save();

        // Redirigir con un mensaje de éxito
        return redirect()->back()->with('success', 'Valoración actualizada correctamente.');
    }

}
