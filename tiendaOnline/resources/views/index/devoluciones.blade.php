@extends('index')

@section('title', 'Devoluciones - Computer Warehouse')

@section('contenido')
    <div class="py-12 px-6 lg:px-16">
        <h1 class="text-3xl font-bold mb-6 text-center">Política de Devoluciones</h1>
        <p class="mb-6">
            En <strong>Computer Warehouse</strong>, queremos garantizar tu satisfacción con cada compra. Por ello, hemos establecido una política de devoluciones flexible y clara que te permite devolver artículos dentro de un plazo de 30 días, sujeto a las siguientes condiciones.
        </p>

        <h2 class="text-2xl font-semibold mb-4">1. Plazo para Devoluciones</h2>
        <p class="mb-4">
            Dispones de un plazo de 30 días naturales a partir de la fecha de recepción del pedido para solicitar la devolución del artículo o artículos adquiridos.
        </p>

        <h2 class="text-2xl font-semibold mb-4">2. Condiciones para la Devolución</h2>
        <p class="mb-4">
            Para que una devolución sea aceptada, deben cumplirse las siguientes condiciones:
        </p>
        <ul class="list-disc list-inside mb-4">
            <li>El artículo debe estar en su estado original, sin usar y con todos los accesorios, manuales y embalajes originales.</li>
            <li>Es necesario incluir la factura o comprobante de compra.</li>
            <li>No se aceptarán devoluciones de productos personalizados o de software que haya sido abierto.</li>
        </ul>

        <h2 class="text-2xl font-semibold mb-4">3. Gastos de Envío</h2>
        <p class="mb-4">
            Los gastos de envío de la devolución correrán a cuenta del comprador, excepto en los siguientes casos:
        </p>
        <ul class="list-disc list-inside mb-4">
            <li>El artículo entregado es defectuoso o presenta fallos de fabricación.</li>
            <li>El artículo entregado no corresponde con el pedido realizado.</li>
        </ul>
        <p class="mb-4">
            En estos casos, <strong>Computer Warehouse</strong> asumirá los gastos de envío de la devolución.
        </p>

        <h2 class="text-2xl font-semibold mb-4">4. Procedimiento para Realizar una Devolución</h2>
        <p class="mb-4">
            Para iniciar el proceso de devolución, sigue estos pasos:
        </p>
        <ol class="list-decimal list-inside mb-4">
            <li>Contacta con nuestro equipo de atención al cliente escribiendo a 
                <a href="mailto:soporte@computerwarehouse.com" class="text-teal-500 underline">soporte@computerwarehouse.com</a> 
                o llamando al <span class="text-teal-500">+34 687 306 475</span>, indicando tu número de pedido y motivo de la devolución.
            </li>
            <li>Recibirás instrucciones detalladas sobre cómo preparar el paquete y a qué dirección enviarlo.</li>
            <li>Una vez recibido y revisado el artículo, te notificaremos la aceptación o rechazo de la devolución.</li>
        </ol>

        <h2 class="text-2xl font-semibold mb-4">5. Reembolsos</h2>
        <p class="mb-4">
            Si la devolución es aceptada, procesaremos el reembolso en un plazo de 7 días hábiles a partir de la recepción del artículo. El reembolso se realizará mediante el mismo método de pago utilizado en la compra original. Ten en cuenta que los gastos de envío originales no serán reembolsados, salvo en devoluciones por artículos defectuosos o erróneos.
        </p>

        <h2 class="text-2xl font-semibold mb-4">6. Excepciones</h2>
        <p class="mb-4">
            No se aceptarán devoluciones de:
        </p>
        <ul class="list-disc list-inside mb-4">
            <li>Productos abiertos que no puedan ser revendidos por razones de higiene o seguridad (como auriculares intrauditivos).</li>
            <li>Software, videojuegos o productos digitales cuyo precinto haya sido retirado.</li>
            <li>Productos personalizados o hechos a medida.</li>
        </ul>

        <p class="mt-6">
            Si tienes preguntas adicionales sobre nuestra política de devoluciones, no dudes en contactarnos en 
            <a href="mailto:soporte@computerwarehouse.com" class="text-teal-500 underline">soporte@computerwarehouse.com</a> 
            o al teléfono <span class="text-teal-500">+34 687 306 475</span>.
        </p>
    </div>

@endsection