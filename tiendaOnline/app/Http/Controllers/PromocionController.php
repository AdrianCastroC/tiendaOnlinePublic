<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promocion;
use App\Models\Producto;

class PromocionController extends Controller
{
    // Método para cargar las promociones
    public function showProductos($nombre)
    {
         // Obtener todas las promociones activas con el nombre solicitado
         $promociones = Promocion::where('nombre', $nombre)
            ->where('activa', 1)
            ->get(); // Recupera todas las promociones activas con el nombre

        if ($promociones->isEmpty()) {
            // Si no hay promociones activas con ese nombre
            return view('index.promocion', ['promociones' => [], 'productos' => []]);
        }

        // Obtener todos los productos relacionados con las promociones encontradas
        $productos = Producto::whereIn('fk_id_promocion', $promociones->pluck('id_promocion'))
            ->with('promocion')
            ->paginate(15);

        // Pasar las promociones y los productos a la vista
        return view('index.promocion', compact('promociones', 'productos'));
    }

    // Método para obtener los detalles de un producto específico, junto con su categoría.
    public function mostrar($id)
    {
        $promocion = Promocion::findOrFail($id);

        // Obtener todos los productos, incluidos los que tienen promoción
        $productos = Producto::all();

        return view('dashboard.partials.promocionInfo', compact('promocion', 'productos'));
    }

    // Método para mostrar el formulario de creación de una nueva promocion.
    public function create()
    {
        return view('dashboard.partials.createPromocion');
    }

    // Método para almacenar una nueva promocion en la base de datos.
    public function store(Request $request)
    {
        // Validar los datos enviados desde el formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,bmp,gif,svg,webp|max:2048',
        ]);

        // Preparar el relative path para la imagen
        $relativePath = null;

        // Si se subió una imagen, manejarla
        if ($request->hasFile('banner')) {
            $originalName = $request->file('banner')->getClientOriginalName(); // Nombre original del archivo
            $destinationPath = public_path('images/Banner'); // Ruta física
            $request->file('banner')->move($destinationPath, $originalName); // Mover el archivo a la carpeta
            $relativePath = 'images/Banner/' . $originalName; // Ruta relativa para guardar en la base de datos
        }

        // Crear la promoción
        Promocion::create([
            'nombre' => $request->input('nombre'),
            'valor' => $request->input('valor'),
            'url_banner' => $relativePath, // Guardar la ruta relativa
        ]);

        // Redirigir con un mensaje de éxito
        return redirect()->route('dashboard.promociones')->with('success', 'Promoción creada exitosamente.');
    }


    // Método para llamar a la vista editar Promocion
    public function edit($id)
    {
        // Buscar la promoción por ID, o lanzar una excepción si no se encuentra
        $promocion = Promocion::findOrFail($id);

        // Retornar la vista de edición con los datos de la promoción
        return view('dashboard.partials.editPromocion', compact('promocion'));
    }

    public function update(Request $request, $id)
    {
        // Validar los datos enviados desde el formulario
        $request->validate([
            'nombre' => 'required|string|max:255',
            'valor' => 'required|numeric|min:0',
            'banner' => 'nullable|image|mimes:jpg,jpeg,png,bmp,gif,svg,webp|max:2048',
        ]);

        // Buscar la promoción por ID
        $promocion = Promocion::findOrFail($id);

        // Si se ha subido una nueva imagen
        if ($request->hasFile('banner')) {
            // Eliminar la imagen anterior si existe
            $previousImagePath = public_path($promocion->url_banner);
            if ($promocion->url_banner && file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }

            // Guardar la nueva imagen
            $originalName = $request->file('banner')->getClientOriginalName();
            $destinationPath = public_path('images/Banner');
            $request->file('banner')->move($destinationPath, $originalName);

            // Guardar el relative path en la base de datos
            $relativePath = 'images/Banner/' . $originalName;
            $promocion->url_banner = $relativePath;
        }

        // Actualizar los demás campos
        $promocion->update([
            'nombre' => $request->input('nombre'),
            'valor' => $request->input('valor'),
        ]);

        // Redirigir con un mensaje de éxito
        return redirect()->back()->with('success', 'Promoción actualizada correctamente.');
    }



    // Método para eliminar una promocion de la base de datos.
    public function destroy($id)
    {
        // Encuentra la promocion por su ID, si no existe lanza una excepción
        $promocion = Promocion::findOrFail($id);
        
        // Elimina el promocion
        $promocion->delete();
        
        // Redirigir con un mensaje de éxito
        return redirect()->back()->with('success', 'Promoción eliminada correctamente.');
    }

    // Método para activar o desactivar una promocion
    public function toggle($id)
    {
        $promocion = Promocion::findOrFail($id);
        $promocion->activa = !$promocion->activa;
        $promocion->save();

        return redirect()->back()->with('success', 'Estado de la promoción actualizado correctamente.');
    }


    // Método para actualizar los productos seleccionados y asignarles la promoción
    public function actualizarProductos(Request $request, $id)
    {
        // Obtener la promoción
        $promocion = Promocion::findOrFail($id);

        // Obtener los productos seleccionados (array de IDs)
        $productosIds = $request->input('productos'); // Productos seleccionados

        // Asignar la nueva promoción a los productos seleccionados
        Producto::whereIn('id_producto', $productosIds)
                ->update(['fk_id_promocion' => $promocion->id_promocion]);

        // Redirigir de vuelta con un mensaje de éxito
        return redirect()->back()->with('success', 'Productos actualizados correctamente');

    }

    // Método para resetear los productos de una promoción
    public function resetearProductos($id)
    {
        // Buscar la promoción
        $promocion = Promocion::findOrFail($id);

        // Eliminar la promoción de los productos relacionados
        Producto::where('fk_id_promocion', $promocion->id_promocion)
                ->update(['fk_id_promocion' => null]);

        // Redirigir con un mensaje de éxito
        return redirect()->back()->with('success', 'Productos reseteados correctamente.');
    }


}
