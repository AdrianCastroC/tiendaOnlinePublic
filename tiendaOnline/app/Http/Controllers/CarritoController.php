<?php
namespace App\Http\Controllers;

use App\Models\Carrito;
use App\Models\LineaCarrito;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    // Método para obtener el carrito del usuario autenticado
    public function obtenerCarrito()
    {
        // Verificar si el usuario está autenticado
        if (Auth::check()) {
            $userId = Auth::id();

            // Obtener el carrito del usuario, o crear uno si no existe
            $carrito = Carrito::firstOrCreate(['fk_user_id' => $userId]);

            return response()->json($carrito);
        } else {
            return response()->json(['error' => 'Usuario no autenticado'], 401);
        }
    }

    public function mostrarCesta()
    {
        // Verificar si el usuario está autenticado y tiene un carrito
        if (auth()->check() && auth()->user()->carrito) {
            $lineasCarrito = auth()->user()->carrito->lineasCarrito()->with('producto')->get();

            $total = $lineasCarrito->sum(function ($linea) {
                return $linea->cantidad * $linea->producto->precio;
            });

            return view('index.cesta', compact('lineasCarrito', 'total'));
        }

        // Si no hay carrito, redirigir o mostrar vacío
        return view('index.cesta', [
            'lineasCarrito' => [],
            'total' => 0
        ]);
    }
    
    public function mostrarEnvio()
    {
        $persona = Auth::user()->persona;
        $lineasCarrito = auth()->user()->carrito->lineasCarrito()->with('producto')->get();

            $total = $lineasCarrito->sum(function ($linea) {
                return $linea->cantidad * $linea->producto->precio;
            });

        return view('index.envio', compact('persona', 'lineasCarrito', 'total'));
    }

    public function mostrarPago()
    {
        $persona = Auth::user()->persona;
        $lineasCarrito = auth()->user()->carrito->lineasCarrito()->with('producto')->get();

            $total = $lineasCarrito->sum(function ($linea) {
                return $linea->cantidad * $linea->producto->precio;
            });

        return view('index.pago', compact('persona', 'lineasCarrito', 'total'));
    }

    public function addToCarrito(Request $request)
    {
        $productoId = $request->input('producto_id');

        // Obtener el carrito del usuario autenticado
        $carrito = auth()->user()->carrito;

        // Verificar si ya existe una línea de carrito para este producto
        $linea = LineaCarrito::where('fk_id_carrito', $carrito->id_carrito)
                            ->where('fk_id_producto', $productoId)
                            ->first();

        if ($linea) {
            // Si ya existe, incrementamos la cantidad
            $linea->cantidad += 1;
            $linea->save();
        } else {
            // Si no existe, creamos una nueva línea
            LineaCarrito::create([
                'fk_id_carrito' => $carrito->id_carrito,
                'fk_id_producto' => $productoId,
                'cantidad' => 1,
            ]);
        }

        // Verificar si la solicitud proviene de la vista de búsqueda
        $referer = $request->headers->get('referer');

        if (strpos($referer, '/search') !== false) {
            // Si viene de la vista de búsqueda, redirigir al index
            return redirect()->route('productos.index')->with([
                'success' => "Producto añadido al carrito",
                'producto_id' => $productoId,
            ]);
        }

        // Redirigir con un mensaje de éxito
        return redirect()->back()->with([
            'success' => "Producto añadido al carrito",
            'producto_id' => $productoId,
        ]);
    }

    public function remove(Request $request, $id)
    {
        // Buscar el producto en el carrito
        $linea = LineaCarrito::find($id);
        
        // Si el producto no existe, redirigir
        if (!$linea) {
            return redirect()->route('cesta')->with('error', 'Producto no encontrado.');
        }

        // Reducir la cantidad
        if ($linea->cantidad > 1) {
            $linea->cantidad--;
            $linea->save();
        } else {
            // Eliminar el producto si la cantidad es 1
            $linea->delete();
        }

        // Verificar la vista de origen
        $origen = $request->input('origen');

        if ($origen === 'cesta') {
            // Redirigir a la vista de la cesta
            return redirect()->route('cesta')->with('success', 'Producto eliminado del carrito');
        }
        elseif ($origen === 'datos') {
            // Redirigir a la vista de envío
            return redirect()->route('usuario.show', ['id' => $id])->with('success', 'Producto eliminado del carrito');
        }
        else{
            // Redirigir de nuevo al carrito o página principal
            return redirect()->route('productos.index')->with('success', 'Producto eliminado del carrito');
        }
    }

    public function delete(Request $request, $id)
    {
        // Buscar la línea del carrito usando el ID proporcionado
        $linea = LineaCarrito::find($id);

        // Si no se encuentra la línea, redirigir con un mensaje de error
        if (!$linea) {
            return redirect()->route('cesta')->with('error', 'Producto no encontrado en el carrito.');
        }

        // Eliminar la línea del carrito
        $linea->delete();

        // Verificar la vista de origen
        $origen = $request->input('origen');

        if ($origen === 'cesta') {
            // Redirigir a la vista de la cesta
            return redirect()->route('cesta')->with('success', 'Producto eliminado del carrito');
        }
        elseif ($origen === 'datos') {
            // Redirigir a la vista de envío
            return redirect()->route('usuario.show', ['id' => $id])->with('success', 'Producto eliminado del carrito');
        }
        else{
            // Redirigir de nuevo al carrito o página principal
            return redirect()->route('productos.index')->with('success', 'Producto eliminado del carrito');
        }
    }

}
