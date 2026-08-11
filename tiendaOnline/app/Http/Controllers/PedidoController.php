<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\LineaPedido;
use App\Models\Valoracion;
use App\Mail\PedidoEnviado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Barryvdh\DomPDF\Facade\Pdf as PDF;

// Controlador de la entidad 'Pedido'
class PedidoController extends Controller
{
    // Método para obtener todos los pedidos
    public function index()
    {
        $pedidos = Pedido::with('usuario')->get();
        return response()->json($pedidos);
    }

    // Método para crear un nuevo pedido
    public function store(Request $request)
    {
        $pedido = Pedido::create($request->all());
        return response()->json($pedido, 201);
    }

    // Método para obtener un pedido específico
    public function show($id)
    {
        // Obtener el pedido con la relación usuario
        $pedido = Pedido::with('lineasPedido.producto')->findOrFail($id);

        // Obtener el ID del usuario autenticado
        $usuarioId = auth()->id();

        // Obtener las valoraciones de los productos asociados al pedido para el usuario actual
        $valoraciones = [];
        foreach ($pedido->lineasPedido as $linea) {
            $valoracion = Valoracion::where('fk_id_producto', $linea->fk_id_producto)
                ->where('fk_user_id', $usuarioId)
                ->first();

            if ($valoracion) {
                $valoraciones[$linea->fk_id_producto] = $valoracion;
            }
        }

        // Retornar la vista con los detalles del pedido
        return view('index.detallePedido', compact('pedido', 'valoraciones'));
    }

    // Método para actualizar un pedido
    public function update(Request $request, $id)
    {
        $pedido = Pedido::findOrFail($id);
        $pedido->update($request->all());
        return response()->json($pedido);
    }

    // Método para eliminar un pedido
    public function destroy($id)
    {
        $pedido = Pedido::findOrFail($id);
        $pedido->delete();
        return response()->json(null, 204);
    }

    // Método para descargar la factura de un pedido
    public function descargarFactura($id)
    {
        // Obtener el pedido
        $pedido = Pedido::findOrFail($id);
        $usuario = auth()->user();
        $usuario->load('persona');

        // Cargar los datos de la factura
        $data = [
            'pedido' => $pedido,
            'usuario' => $usuario,
            
            // Aquí puedes agregar más datos si los necesitas
        ];

        // Cargar la vista de la factura y pasar los datos
        $pdf = PDF::loadView('index.factura', $data)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true)
            ->setOption('footerHtml', '<div style="text-align: center; font-size: 10px;">Página {PAGE_NUM} de {PAGE_COUNT}</div>');

        // Descargar el archivo PDF generado
        return $pdf->stream('factura_pedido_' . $pedido->id_pedido . '.pdf');
    }

    public function actualizarEstadoPedido(Request $request)
    {
        $lineaPedido = LineaPedido::find($request->linea_id);
        
        if ($lineaPedido) {
            // Cambiar el estado de la línea de pedido a 'Preparado'
            $lineaPedido->estado = 'Preparado';
            $lineaPedido->save();

            // Verificar si todas las líneas del pedido están en estado "Preparado"
            $pedido = $lineaPedido->pedido;
            $todasPreparadas = $pedido->lineasPedido->every(function ($linea) {
                return $linea->estado === 'Preparado';
            });

            // Si todas las líneas están en estado "Preparado", cambiar el estado del pedido a "Listo"
            if ($todasPreparadas) {
                $pedido->estado = 'Listo';
                $pedido->save();
            }

            return redirect()->back()->with('success', 'Estado actualizado a Preparado.');
        }

        return redirect()->back()->with('error', 'No se encontró la línea de pedido.');
    }

    public function enviarPedido($id)
    {
        // Buscar el pedido por su ID
        $pedido = Pedido::findOrFail($id);

        // Cambiar el estado del pedido a 'Enviado'
        $pedido->estado = 'Enviado';
        $pedido->save();

        // Enviar un correo al usuario
        Mail::to($pedido->usuario->email)->send(new PedidoEnviado($pedido));

        // Redirigir de nuevo a la lista de pedidos con un mensaje de éxito
        return redirect()->back()->with('success', 'Pedido enviado con éxito');
    }


}

