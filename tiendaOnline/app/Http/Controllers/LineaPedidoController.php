<?php

namespace App\Http\Controllers;

use App\Models\LineaPedido;
use Illuminate\Http\Request;

// Controlador de la entidad 'LineaPedido'
class LineaPedidoController extends Controller
{
    // Método para obtener todas las líneas de pedido
    public function index()
    {
        $lineasPedidos = LineaPedido::with(['pedido', 'producto'])->get();
        return response()->json($lineasPedidos);
    }

    // Método para crear una nueva línea de pedido
    public function store(Request $request)
    {
        $lineaPedido = LineaPedido::create($request->all());
        return response()->json($lineaPedido, 201);
    }

    // Método para mostrar una línea de pedido específica
    public function show($id)
    {
        $lineaPedido = LineaPedido::with(['pedido', 'producto'])->findOrFail($id);
        return response()->json($lineaPedido);
    }

    // Método para actualizar una línea de pedido existente
    public function update(Request $request, $id)
    {
        $lineaPedido = LineaPedido::findOrFail($id);
        $lineaPedido->update($request->all());
        return response()->json($lineaPedido);
    }

    // Método para eliminar una línea de pedido
    public function destroy($id)
    {
        $lineaPedido = LineaPedido::findOrFail($id);
        $lineaPedido->delete();
        return response()->json(null, 204);
    }
}
