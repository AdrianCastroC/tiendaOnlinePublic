<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pedido Enviado</title>
    </head>
    <body>
        <h1>Hola {{ $pedido->usuario->name }}</h1>
        <p>Tu pedido con el número <strong>#{{ $pedido->id }}</strong> ha sido enviado.</p>
        <p>Gracias por comprar con nosotros. Estaremos encantados de atenderte nuevamente.</p>
    </body>
</html>
