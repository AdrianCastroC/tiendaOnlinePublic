<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura #{{ $pedido->id_pedido }}</title>
    <style>

    body{
        color: #334155;
    }

    header {
        width: auto;
        border-bottom: 1px solid #14b8a6; /* Línea divisoria opcional */
        padding-bottom: 10px;
        margin-bottom: 10px;
    }

    #logo {
        width: 50%; /* Controla el espacio que ocupa el logo */
    }

    #logo img {
        max-width: 100%; /* Escala el logo al ancho del contenedor */
        height: auto;
    }

    #datosEmpresa {
        text-align: right; /* Alinea el contenido a la derecha */
        vertical-align: top; /* Asegura que quede alineado correctamente */
    }

    #datosEmpresa span {
        display: block; /* Cada línea ocupa todo el ancho */
        margin-bottom: 2px; /* Espaciado entre líneas */
    }

    #title{
        text-align: center; /* Alinea el título al centro */
    }

    #datosCliente{
        width: 40%;
        border: 1px solid #64748b; /* Borde de la tabla */
        padding: 3px 15px; /* Espaciado interno */
    }

    #datosCliente span{
        display: block; /* Cada línea ocupa todo el ancho */
        padding: 2px; /* Espaciado interno */
    }

    #infoFactura table{
        margin: 10px 0; /* Espaciado superior */
        width: 100%;
        border-collapse: collapse; /* Colapsa los bordes */
    }
    #infoFactura td{
        padding: 5px 15px; /* Espaciado interno */
        width: 33.33%; /* Cada celda ocupa un tercio del ancho */
        border: 1px solid #64748b; /* Borde de las celdas */
    }

    #detallePedido table{
        margin: 10px 0; /* Espaciado superior */
        width: 100%;
        border-collapse: collapse; /* Colapsa los bordes */
    }
    #detallePedido thead{
        background-color: #94a3b8; /* Fondo de la cabecera */
        border: 1px solid #64748b; /* Borde de las celdas */
    }
    #detallePedido td{
        padding: 5px 15px; /* Espaciado interno */
        border: 1px solid #64748b; /* Borde de las celdas */
    }

    #resumen table{
        margin: 10px 0; /* Espaciado superior */
        width: 100%;
        border-collapse: collapse; /* Colapsa los bordes */
        text-align: right; /* Alinea el texto a la derecha */
        page-break-inside: avoid; /* Evita saltos de página dentro de la tabla */
    }

    #resumen thead{
        background-color: #94a3b8; /* Fondo de la cabecera */
        border: 1px solid #64748b; /* Borde de las celdas */
    }

    #resumen td{
        padding: 5px 15px; /* Espaciado interno */
        border: 1px solid #64748b; /* Borde de las celdas */
    }

    </style>
</head>
<body>
    <header>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td id="logo">
                    <img src="{{ public_path('images/logoFactura.svg') }}" alt="Logo de Empresa">
                </td>
                <td id="datosEmpresa">
                    <span>Computer Warehouse S.L.U</span>
                    <span>Rúa de Polonia, 37 Polígono Costa Vella</span>
                    <span>15707 Santiago de Compostela</span>
                    <span>CIF: B12345678</span>
                </td>
            </tr>
        </table>
    </header>

    <h1 id="title">Factura</h1>
    <h2>Datos de facturación</h2>
    <div id="datosCliente">
        <span>Nombre: {{ $usuario->persona->primer_apellido }} {{ $usuario->persona->segundo_apellido }}, {{ $usuario->persona->nombre }}</span>
        <span>Dirección: {{ $usuario->persona->calle_facturacion }}, {{ $usuario->persona->numero_facturacion }} 
            @if($usuario->persona->piso_facturacion != null)
                {{ $usuario->persona->piso_facturacion }}
            @endif
        </span>
        <span>Población: {{ $usuario->persona->ciudad_facturacion }} - {{ $usuario->persona->estado_facturacion }}
            @if($usuario->persona->pais_facturacion != 'España')
                ({{ $usuario->persona->pais_facturacion }})
            @endif
        </span>
        <span>CP: {{ $usuario->persona->codigo_postal_facturacion }}</span>
        <span>NIF/CIF: {{ $usuario->persona->dni }}</span>
        <span>Teléfono: {{ $usuario->persona->telefono }}</span>
    </div>

    <div id="infoFactura">
        <table>
            <tr>
                <td><span>Nº de factura: {{ str_pad($pedido->id_pedido, 8, '0', STR_PAD_LEFT) }}</span></td>
                <td><span>Fecha: {{ $pedido->created_at->format('d/m/Y') }}</span></td>
                <td><span>Forma de pago: Strype</span></td>
            </tr>
        </table>
    </div>
    <div id="detallePedido">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Artículo</th>
                    <th>Precio</th>
                    <th>Und</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $totalSinIVA = 0; ?>
                @foreach ($pedido->lineasPedido as $linea)
                    <?php $subtotal = ($linea->precioUnitario / 1.21) * $linea->cantidad; ?>
                    <?php $totalSinIVA += $subtotal; ?>
                    <tr>
                        <td>{{ str_pad($linea->producto->id_producto, 6, '0', STR_PAD_LEFT) }}</td>
                        <td>{{ $linea->producto->nombre }}</td>
                        <td>${{ number_format($linea->precioUnitario / 1.21, 2) }}</td>
                        <td>{{ $linea->cantidad }}</td>
                        <td>${{ number_format(($linea->precioUnitario / 1.21) * $linea->cantidad, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div id="resumen">
        <table>
            <thead>
                <tr>
                    <td>Base imponible</td>
                    <td>IVA</td>
                    <td>Total factura</td>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>${{ number_format($totalSinIVA, 2) }}</td>
                    <td>(21%) ${{ number_format($totalSinIVA * 0.21, 2) }}</td>
                    <td>${{ number_format($totalSinIVA * 1.21, 2) }}</td>
                </tr>
                <tr style="font-weight: bold; font-size: 18px;">
                    <td colspan="2">TOTAL A PAGAR</td>
                    <td>${{ number_format($totalSinIVA * 1.21, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</body>
</html>
