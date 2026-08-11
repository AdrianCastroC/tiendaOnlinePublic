<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Carrito;
use App\Models\LineaCarrito;
use App\Models\Producto;
use App\Models\LineaPedido;

// Controlador de la entidad 'Usuario'
class UserController extends Controller
{
    // Método para obtener todos los usuarios
    public function index()
    {
        // Recupera todos los usuarios
        $usuarios = User::all();
        
        // Devuelve los datos en formato JSON
        return response()->json($usuarios);
    }

    // Método para crear un nuevo usuario en la base de datos
    public function store(Request $request)
    {

        // Valida los datos recibidos del formulario (request)
        $request->validate([
            'nombre' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'dni' => 'required|string|max:20|unique:usuarios',
            'email' => 'required|string|email|max:255|unique:usuarios',
            'telefono' => 'nullable|string|max:20',
            'direccionEnvio' => 'required|string|max:255',
            'direccionFacturacion' => 'nullable|string|max:255',
            'password' => 'required|string|min:8', // Considera encriptar la contraseña
        ]);

        // Crea un nuevo usuario con los datos validados
        $usuario = User::create($request->all());

        // Verificar que el usuario se ha creado correctamente
        \Log::info('Usuario creado con ID: ' . $usuario->id);

        // Crear el carrito asociado al usuario
        $carrito = Carrito::create([
            'fk_user_id' => $usuario->id,
        ]);

        // Verificación
        \Log::info('Carrito creado con ID: ' . $carrito->id);
        
        // Devuelve los datos del nuevo usuario en formato JSON, con un código de estado HTTP 201 (creado)
        return response()->json($usuario, 201);
    }

    // Método para obtener los detalles de un usuario específico
    public function show($id)
    {
        // Busca el usuario por su ID e incluye la información de la persona asociada
        $usuario = User::with('persona')->findOrFail($id);

        // Obtiene el carrito del usuario
        $carrito = $usuario->carrito->lineasCarrito()->with('producto')->get();


        // Obtén los pedidos del usuario con sus líneas y productos
        $pedidos = $usuario->pedidos()->with('lineasPedido.producto')->get();

        // Retorna la vista 'usuarioInfo' y le pasa los datos del usuario
        return view('dashboard.partials.usuarioInfo', compact('usuario', 'carrito', 'pedidos'));
    }

    public function showProfile()
    {
        // Obtén el usuario autenticado y la información asociada
        $usuario = auth()->user()->load('persona');

        // Obtén el carrito del usuario
        $carrito = auth()->user()->carrito->lineasCarrito()->with('producto')->get();

        // Obtén los pedidos del usuario con sus líneas y productos
        $pedidos = auth()->user()->pedidos()->with('lineasPedido.producto')->get();

        // Retorna la vista 'perfil' y le pasa los datos del usuario y carrito
        return view('index.perfil', compact('usuario', 'carrito', 'pedidos'));
    }

    // Método para obtener los detalles de todos los usuarios
    public function showAll()
    {
        try {
            // Recupera todos los usuarios con sus respectivas personas asociadas
            $usuarios = User::with('persona')->get();

            // Devuelve los usuarios con sus personas asociadas en formato JSON
            return response()->json($usuarios);
        } catch (\Exception $e) {
            \Log::error("Error al obtener los usuarios: " . $e->getMessage());
            return response()->json(['error' => 'Hubo un problema al cargar los usuarios'], 500);
        }
    }

    // Método para actualizar un usuario existente en la base de datos
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $id,
            'nombre' => 'required|string|max:255',
            'primer_apellido' => 'required|string|max:255',
            'segundo_apellido' => 'nullable|string|max:255',
            'dni' => 'required|string|max:20',
            'telefono' => 'required|string|max:15',
            'calle_envio' => 'nullable|string|max:255',
            'numero_envio' => 'nullable|string|max:10',
            'piso_envio' => 'nullable|string|max:10',
            'ciudad_envio' => 'nullable|string|max:100',
            'codigo_postal_envio' => 'nullable|string|max:10',
            'estado_envio' => 'nullable|string|max:100',
            'pais_envio' => 'nullable|string|max:100',
            'calle_facturacion' => 'nullable|string|max:255',
            'numero_facturacion' => 'nullable|string|max:10',
            'piso_facturacion' => 'nullable|string|max:10',
            'ciudad_facturacion' => 'nullable|string|max:100',
            'codigo_postal_facturacion' => 'nullable|string|max:10',
            'estado_facturacion' => 'nullable|string|max:100',
            'pais_facturacion' => 'nullable|string|max:100',
        ]);

        $usuario = User::findOrFail($id);
        $usuario->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $persona = $usuario->persona; // Supongo que la relación persona está definida en el modelo User
        $persona->update([
            'nombre' => $request->nombre,
            'primer_apellido' => $request->primer_apellido,
            'segundo_apellido' => $request->segundo_apellido,
            'dni' => $request->dni,
            'telefono' => $request->telefono,
            'calle_envio' => $request->calle_envio,
            'numero_envio' => $request->numero_envio,
            'piso_envio' => $request->piso_envio,
            'ciudad_envio' => $request->ciudad_envio,
            'codigo_postal_envio' => $request->codigo_postal_envio,
            'estado_envio' => $request->estado_envio,
            'pais_envio' => $request->pais_envio,
            'calle_facturacion' => $request->calle_facturacion,
            'numero_facturacion' => $request->numero_facturacion,
            'piso_facturacion' => $request->piso_facturacion,
            'ciudad_facturacion' => $request->ciudad_facturacion,
            'codigo_postal_facturacion' => $request->codigo_postal_facturacion,
            'estado_facturacion' => $request->estado_facturacion,
            'pais_facturacion' => $request->pais_facturacion,
        ]);

        // Redirigir a la vista anterior
        return redirect()->to(url()->previous())->with('success', 'Usuario actualizado con éxito');

    }

    // Método para eliminar un usuario de la base de datos
    public function destroy($id)
    {
        // Encuentra el usuario por su ID, si no existe lanza una excepción
        $usuario = User::findOrFail($id);
        
        // Elimina el usuario
        $usuario->delete();
        
        // Redirige a la lista de usuarios con un mensaje de éxito
        return redirect('dashboard/usuarios')->with('success', 'Usuario eliminado correctamente.');
    }
}
