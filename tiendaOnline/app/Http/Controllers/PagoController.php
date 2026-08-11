<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use PaypalServerSdkLib\PaypalServerSdkClientBuilder;
use PaypalServerSdkLib\Authentication\ClientCredentialsAuthCredentialsBuilder;
use PaypalServerSdkLib\Environment;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Pedido;
use App\Models\LineaPedido;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Mail;
use App\Mail\FacturaCliente;


class PagoController extends Controller
{
    public function procesarPago(Request $request)
    {
        $metodoPago = $request->input('metodo_pago');

        switch ($metodoPago) {
            case 'tarjeta':
                return $this->procesarPagoConTarjeta($request);
                break;
            case 'paypal':
                return $this->procesarPagoConPayPal();
                break;
            case 'stripe':
                return $this->procesarPagoConStripe();
                break;
            case 'cupon':
                return $this->procesarPagoConCupon($request->input('codigo'));
                break;
            default:
                // Error: método de pago no válido
                return redirect()->back()->withErrors('Método de pago no válido');
        }

    }
    
    // Función para procesar el pago con tarjeta
    private function procesarPagoConTarjeta(Request $request)
    {
       // 
    }

    // Función para procesar el pago con PayPal
    private function procesarPagoConPayPal()
    {
        // Obtener las líneas del carrito del usuario
        $carrito = auth()->user()->carrito->lineasCarrito()->with('producto')->get();

        // Almacenar el carrito en la sesión
        session(['carrito' => $carrito]);

        // Inicializar las credenciales de PayPal desde el archivo .env
        $clientId = env('PAYPAL_CLIENT_ID');
        $clientSecret = env('PAYPAL_SECRET');
        $apiUrl = env('PAYPAL_MODE') === 'sandbox' ? env('PAYPAL_SANDBOX_URL') : env('PAYPAL_LIVE_URL');

        // Obtener el token de autenticación
        $authToken = $this->getPayPalAuthToken($clientId, $clientSecret, $apiUrl);

        // Crear los items y calcular el monto total
        $items = [];
        $totalAmount = 0;
        foreach ($carrito as $linea) {
            $producto = $linea->producto;

            $items[] = [
                'name' => $producto->nombre,
                'quantity' => $linea->cantidad,
                'unit_amount' => [
                    'currency_code' => 'EUR',
                    'value' => $producto->precio
                ]
            ];

            $totalAmount += $producto->precio * $linea->cantidad;
        }

        // Crear la orden en PayPal
        $orderData = [
            'intent' => 'CAPTURE',
            'purchase_units' => [[
                'amount' => [
                    'currency_code' => 'EUR',
                    'value' => $totalAmount,
                    'breakdown' => [
                        'item_total' => [
                            'currency_code' => 'EUR',
                            'value' => $totalAmount
                        ]
                    ]
                ],
                'items' => $items
            ]],
            'application_context' => [
                'return_url' => route('compraExitosa'),   // URL para compra exitosa
                'cancel_url' => route('compraCancelada')  // URL para compra cancelada
            ]
        ];

        // Realizar la solicitud para crear la orden en PayPal
        $response = $this->createPayPalOrder($authToken, $apiUrl, $orderData);

        // Manejar la respuesta de PayPal
        if ($response['status'] === 'CREATED') {
            $approvalUrl = collect($response['links'])->firstWhere('rel', 'approve')['href'];

            // Redirigir al usuario a PayPal para completar el pago
            return redirect()->away($approvalUrl);
        }

        // Si falla la creación de la orden, redirigir a la vista de compra cancelada
        return redirect()->route('compraCancelada');
    }

    private function getPayPalAuthToken($clientId, $clientSecret, $apiUrl)
    {
        $response = Http::asForm()
            ->withHeaders([
                'Authorization' => 'Basic ' . base64_encode($clientId . ':' . $clientSecret),
                'Content-Type' => 'application/x-www-form-urlencoded',
            ])
            ->post("{$apiUrl}/v1/oauth2/token", [
                'grant_type' => 'client_credentials'
            ]);

        // Log para obtener más información
        \Log::error('PayPal token request', ['response' => $response->body()]);

        if ($response->failed()) {
            throw new \Exception('Failed to obtain PayPal access token. Response: ' . $response->body());
        }

        return $response->json('access_token');
    }

    private function createPayPalOrder($authToken, $apiUrl, $orderData)
    {
        $response = Http::withToken($authToken)
            ->post("{$apiUrl}/v2/checkout/orders", $orderData);

        if ($response->failed()) {
            throw new \Exception('Failed to create PayPal order');
        }

        return $response->json();
    }

    // Función para procesar el pago con Stripe
    private function procesarPagoConStripe()
    {
        // Configuración de Stripe
        Stripe::setApiKey(env('STRIPE_SECRET'));

        // Obtener las líneas del carrito del usuario, con los productos asociados
        $carrito = auth()->user()->carrito->lineasCarrito()->with('producto')->get();

        // Almacenar el carrito en la sesión
        session(['carrito' => $carrito]);

        // Crear un array para las líneas de productos
        $lineItems = [];
        
        // Recorrer el carrito para crear los line_items
        foreach ($carrito as $linea) {
            $producto = $linea->producto; // El producto asociado a la línea del carrito
            
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'eur', // Moneda
                    'product_data' => [
                        'name' => $producto->nombre, // Nombre del producto
                    ],
                    'unit_amount' => $producto->precio * 100, // Precio en centavos (ej. 10.00 € = 1000 centavos)
                ],
                'quantity' => $linea->cantidad, // Cantidad del producto
            ];
        }

        // Crear una sesión de pago
        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => route('compraExitosa') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('compraCancelada'),
        ]);

        // Redirigir al usuario a Stripe para completar el pago
        return redirect($session->url);
    }

    private function procesarPagoConCupon(String $codigo)
    {
        if($codigo == 'gratis'){
            // Obtener las líneas del carrito del usuario, con los productos asociados
            $carrito = auth()->user()->carrito->lineasCarrito()->with('producto')->get();

            // Almacenar el carrito en la sesión
            session(['carrito' => $carrito]);

            return $this->compraExitosa();
        }
        else{
            return redirect()->back()->withErrors('Cupón no válido');
        }
    }

    public function compraExitosa()
    {
        // Recuperar el carrito desde la sesión
        $carrito = session('carrito');

        if (!$carrito) {
            return redirect()->back()->withErrors('error', 'No se encontró el carrito de compras.');
        }
        
        /// Crear el pedido
        $pedido = new Pedido();
        $pedido->fk_user_id = auth()->id(); // ID del usuario que realiza el pedido
        $pedido->estado = 'Pendiente'; // Estado del pedido, puedes ajustarlo según sea necesario
        $pedido->save(); // Guardar el pedido en la base de datos

        // Transferir los productos del carrito a la tabla de líneas de pedidos
        foreach ($carrito as $linea) {
            $producto = $linea->producto; // Producto de la línea del carrito

            // Verificar si hay suficiente stock
            if ($producto->stock >= $linea->cantidad) {
                // Crear una línea de pedido
                $lineaPedido = new LineaPedido();
                $lineaPedido->fk_id_pedido = $pedido->id_pedido; // Asociar la línea al pedido
                $lineaPedido->fk_id_producto = $producto->id_producto; // Asociar la línea al producto
                $lineaPedido->cantidad = $linea->cantidad; // Cantidad de productos
                $lineaPedido->precioUnitario = $producto->precio; // Precio unitario del producto
                $lineaPedido->save(); // Guardar la línea de pedido en la base de datos

                // Reducir el stock del producto
                $producto->stock -= $linea->cantidad;
                $producto->save(); // Guardar los cambios en el producto
            } else {
                // Si no hay suficiente stock, redirigir con un error
                return redirect()->back()->withErrors('error', 'No hay suficiente stock para el producto: ' . $producto->nombre);
            }
        }

        // Borrar las líneas del carrito del usuario
        auth()->user()->carrito->lineasCarrito()->delete();

        // Limpiar el carrito de la sesión
        session()->forget('carrito');

        // Obtener el pedido completo con las líneas para pasarlo a la vista
        $pedidoConLineas = $pedido->load('lineasPedido.producto');
        $usuario = auth()->user();
        $usuario->load('persona');

        //dd($persona);
        // Cargar los datos de la factura
        $data = [
            'pedido' => $pedidoConLineas,
            'usuario' => $usuario,
            
            // Aquí puedes agregar más datos si los necesitas
        ];

        // Cargar la vista de la factura y pasar los datos
        $pdf = PDF::loadView('index.factura', $data)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', true)
            ->setOption('footerHtml', '<div style="text-align: center; font-size: 10px;">Página {PAGE_NUM} de {PAGE_COUNT}</div>');

        // Enviar el correo con la factura adjunta
        Mail::to(auth()->user()->email)->send(new FacturaCliente($pedidoConLineas, $usuario, $pdf->output()));

        // Mostrar la vista de compra exitosa y pasarle el pedido
        return view('index.compraExitosa', compact('pedidoConLineas'));
    }

    public function compraCancelada()
    {
        return view('index.compraCancelada');
    }

}
