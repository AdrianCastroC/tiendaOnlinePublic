<?php
namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\LineaCarrito;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LineaCarritoController extends Controller
{
    // Método para agregar un producto al carrito del usuario
    public function agregarProductoAlCarrito(Request $request)
    {
        // Verificar si el usuario está autenticado
        if (Auth::check()) {
            $userId = Auth::id();

            // Obtener el carrito del usuario, si no existe lo crea
            $carrito = Carrito::firstOrCreate(['fk_user_id' => $userId]);

            // Validar que el producto exista
            $producto = Producto::find($request->producto_id);
            if (!$producto) {
                return response()->json(['error' => 'Producto no encontrado'], 404);
            }

            // Verificar si ya existe este producto en el carrito
            $lineaCarrito = LineaCarrito::where('fk_id_carrito', $carrito->id_carrito)
                                        ->where('fk_id_producto', $producto->id_producto)
                                        ->first();

            // Si ya existe, actualizar la cantidad
            if ($lineaCarrito) {
                $lineaCarrito->cantidad += $request->cantidad;
                $lineaCarrito->save();
            } else {
                // Si no existe, crear una nueva línea en el carrito
                LineaCarrito::create([
                    'fk_id_carrito' => $carrito->id_carrito,
                    'fk_id_producto' => $producto->id_producto,
                    'cantidad' => $request->cantidad,
                ]);
            }

            return response()->json(['success' => 'Producto agregado al carrito correctamente'], 200);
        }

        return response()->json(['error' => 'Usuario no autenticado'], 401);
    }
}
